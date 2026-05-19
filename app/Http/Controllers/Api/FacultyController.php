<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\AttendanceSession;
use App\Models\AttendanceRecord;
use App\Models\StudentEnrollment;
use App\Models\ClassSubjectFaculty;
use App\Models\AuditLog;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class FacultyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Faculty dashboard - today's sessions, recent activity, stats
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Assigned classes
        $assignments = ClassSubjectFaculty::with(['classModel', 'subject'])
            ->where('faculty_id', $user->id)
            ->get();

        // Today's sessions
        $todaySessions = AttendanceSession::with(['classModel', 'subject', 'classroom'])
            ->where('faculty_id', $user->id)
            ->whereDate('session_date', today())
            ->orderBy('start_time')
            ->get();

        // Recent sessions (last 7 days)
        $recentSessions = AttendanceSession::with(['classModel', 'subject'])
            ->where('faculty_id', $user->id)
            ->where('session_date', '>=', now()->subDays(7))
            ->orderBy('session_date', 'desc')
            ->take(10)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'date' => $s->session_date,
                    'class' => $s->classModel->class_name ?? '',
                    'subject' => $s->subject->subject_name ?? '',
                    'type' => $s->session_type,
                    'is_active' => $s->is_active,
                    'present_count' => $s->present_count,
                    'total_students' => $s->total_students,
                    'percentage' => $s->total_students > 0
                        ? round(($s->present_count / $s->total_students) * 100, 1)
                        : 0,
                ];
            });

        // Stats
        $totalSessions = AttendanceSession::where('faculty_id', $user->id)->count();
        $activeSessions = AttendanceSession::where('faculty_id', $user->id)->where('is_active', true)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'faculty' => [
                    'id' => $user->id,
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'department_id' => $user->department_id,
                ],
                'assignments' => $assignments->map(fn($a) => [
                    'class_id' => $a->class_id,
                    'class_name' => $a->classModel->class_name ?? '',
                    'subject_id' => $a->subject_id,
                    'subject_name' => $a->subject->subject_name ?? '',
                    'subject_code' => $a->subject->subject_code ?? '',
                ]),
                'today_sessions' => $todaySessions,
                'recent_sessions' => $recentSessions,
                'stats' => [
                    'total_sessions' => $totalSessions,
                    'active_sessions' => $activeSessions,
                    'total_assignments' => $assignments->count(),
                ],
            ]
        ]);
    }

    /**
     * Create a new attendance session + generate QR
     */
    public function createSession(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'session_type' => 'required|in:lecture,practical,tutorial',
            'session_date' => 'required|date',
        ]);

        $user = Auth::user();

        // Verify faculty is assigned to this class-subject
        $assigned = ClassSubjectFaculty::where('faculty_id', $user->id)
            ->where('class_id', $request->class_id)
            ->where('subject_id', $request->subject_id)
            ->exists();

        if (!$assigned) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this class and subject'
            ], 403);
        }

        // Count total students in class
        $totalStudents = StudentEnrollment::where('class_id', $request->class_id)
            ->where('status', 'active')
            ->count();

        // Create session
        $session = AttendanceSession::create([
            'faculty_id' => $user->id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'classroom_id' => $request->classroom_id,
            'session_date' => $request->session_date,
            'session_type' => $request->session_type,
            'start_time' => now(),
            'is_active' => false,
            'total_students' => $totalStudents,
            'present_count' => 0,
        ]);

        // Generate QR data
        $qrPayload = [
            'session_id' => $session->id,
            'timestamp' => time(),
            'nonce' => Str::random(32),
        ];

        $encryptedData = Crypt::encryptString(json_encode($qrPayload));

        // Store QR data
        $session->update(['qr_code_data' => $encryptedData]);

        return response()->json([
            'success' => true,
            'message' => 'Session created successfully',
            'data' => [
                'session_id' => $session->id,
                'qr_data' => $encryptedData,
                'total_students' => $totalStudents,
                'session_date' => $session->session_date,
                'session_type' => $session->session_type,
                'is_active' => false,
            ]
        ], 201);
    }

    /**
     * Get session details
     */
    public function getSession($id)
    {
        $user = Auth::user();

        $session = AttendanceSession::with(['classModel', 'subject', 'classroom', 'faculty'])
            ->where('faculty_id', $user->id)
            ->findOrFail($id);

        // Get students marked present
        $presentRecords = AttendanceRecord::with(['student'])
            ->where('session_id', $id)
            ->where('status', 'present')
            ->orderBy('marked_at')
            ->get()
            ->map(function ($r) {
                $enrollment = StudentEnrollment::where('student_id', $r->student_id)
                    ->where('class_id', session('class_id'))
                    ->first();
                return [
                    'student_id' => $r->student_id,
                    'name' => $r->student->full_name,
                    'roll_number' => $enrollment->roll_number ?? '',
                    'marked_at' => $r->marked_at,
                    'status' => $r->status,
                ];
            });

        // Get absent students
        $enrolledStudentIds = StudentEnrollment::where('class_id', $session->class_id)
            ->where('status', 'active')
            ->pluck('student_id')
            ->toArray();

        $presentStudentIds = AttendanceRecord::where('session_id', $id)
            ->where('status', 'present')
            ->pluck('student_id')
            ->toArray();

        $absentStudentIds = array_diff($enrolledStudentIds, $presentStudentIds);
        $absentStudents = DB::table('users')
            ->join('student_enrollments', 'users.id', '=', 'student_enrollments.student_id')
            ->whereIn('users.id', $absentStudentIds)
            ->where('student_enrollments.class_id', $session->class_id)
            ->where('student_enrollments.status', 'active')
            ->select('users.id', 'users.first_name', 'users.last_name', 'student_enrollments.roll_number')
            ->get()
            ->map(fn($s) => [
                'student_id' => $s->id,
                'name' => $s->first_name . ' ' . $s->last_name,
                'roll_number' => $s->roll_number,
                'status' => 'absent',
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'session' => [
                    'id' => $session->id,
                    'date' => $session->session_date,
                    'type' => $session->session_type,
                    'class' => $session->classModel->class_name ?? '',
                    'subject' => $session->subject->subject_name ?? '',
                    'subject_code' => $session->subject->subject_code ?? '',
                    'classroom' => $session->classroom->room_number ?? 'N/A',
                    'is_active' => $session->is_active,
                    'start_time' => $session->start_time,
                    'end_time' => $session->end_time,
                    'closed_at' => $session->closed_at,
                    'total_students' => $session->total_students,
                    'present_count' => $session->present_count,
                    'absent_count' => $session->total_students - $session->present_count,
                    'qr_data' => $session->qr_code_data,
                    'percentage' => $session->total_students > 0
                        ? round(($session->present_count / $session->total_students) * 100, 1)
                        : 0,
                ],
                'present_students' => $presentRecords,
                'absent_students' => $absentStudents,
            ]
        ]);
    }

    /**
     * Open attendance window
     */
    public function openSession($id)
    {
        $user = Auth::user();
        $session = AttendanceSession::where('faculty_id', $user->id)->findOrFail($id);

        if ($session->is_active) {
            return response()->json(['success' => false, 'message' => 'Session is already open'], 400);
        }

        $session->update([
            'is_active' => true,
            'start_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance window opened',
            'data' => ['is_active' => true]
        ]);
    }

    /**
     * Close attendance window
     */
    public function closeSession($id)
    {
        $user = Auth::user();
        $session = AttendanceSession::where('faculty_id', $user->id)->findOrFail($id);

        $session->update([
            'is_active' => false,
            'end_time' => now(),
            'closed_at' => now(),
        ]);

        // Mark absent for all enrolled students who didn't mark
        $enrolledStudents = StudentEnrollment::where('class_id', $session->class_id)
            ->where('status', 'active')
            ->pluck('student_id');

        $markedStudents = AttendanceRecord::where('session_id', $id)
            ->pluck('student_id');

        $absentStudents = $enrolledStudents->diff($markedStudents);

        foreach ($absentStudents as $studentId) {
            AttendanceRecord::firstOrCreate(
                ['session_id' => $id, 'student_id' => $studentId],
                [
                    'marked_at' => now(),
                    'status' => 'absent',
                    'is_valid' => true,
                    'marked_by' => $user->id,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Attendance window closed',
            'data' => [
                'present_count' => $session->fresh()->present_count,
                'absent_count' => $session->total_students - $session->fresh()->present_count,
            ]
        ]);
    }

    /**
     * Delete a session (only if no attendance marked)
     */
    public function deleteSession($id)
    {
        $user = Auth::user();
        $session = AttendanceSession::where('faculty_id', $user->id)->findOrFail($id);

        if ($session->present_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete session with marked attendance records'
            ], 400);
        }

        AttendanceRecord::where('session_id', $id)->delete();
        $session->delete();

        return response()->json(['success' => true, 'message' => 'Session deleted']);
    }

    /**
     * Get real-time attendance list for a session
     */
    public function realTimeAttendance($id)
    {
        $user = Auth::user();
        $session = AttendanceSession::where('faculty_id', $user->id)->findOrFail($id);

        $records = AttendanceRecord::with(['student'])
            ->where('session_id', $id)
            ->orderBy('marked_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'student_id' => $r->student_id,
                    'name' => $r->student->full_name ?? '',
                    'status' => $r->status,
                    'marked_at' => $r->marked_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'is_active' => $session->is_active,
                'present_count' => $session->present_count,
                'total_students' => $session->total_students,
                'records' => $records,
            ]
        ]);
    }

    /**
     * Manually mark attendance for a student
     */
    public function manualMark(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:attendance_sessions,id',
            'student_id' => 'required|exists:users,id',
            'status' => 'required|in:present,absent',
        ]);

        $user = Auth::user();
        $session = AttendanceSession::where('faculty_id', $user->id)->findOrFail($request->session_id);

        $existing = AttendanceRecord::where('session_id', $request->session_id)
            ->where('student_id', $request->student_id)
            ->first();

        if ($existing) {
            $oldStatus = $existing->status;
            $existing->update([
                'status' => $request->status,
                'marked_by' => $user->id,
            ]);

            if ($request->status === 'present' && $oldStatus !== 'present') {
                $session->increment('present_count');
            } elseif ($request->status !== 'present' && $oldStatus === 'present') {
                $session->decrement('present_count');
            }

            return response()->json(['success' => true, 'message' => 'Attendance updated']);
        }

        $record = AttendanceRecord::create([
            'session_id' => $request->session_id,
            'student_id' => $request->student_id,
            'marked_at' => now(),
            'status' => $request->status,
            'marked_by' => $user->id,
            'is_valid' => true,
        ]);

        if ($request->status === 'present') {
            $session->increment('present_count');
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'manual_attendance_mark',
            'table_name' => 'attendance_records',
            'record_id' => $record->id,
            'new_values' => json_encode($request->all()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'message' => 'Attendance marked manually']);
    }

    /**
     * Get all sessions for a class/subject
     */
    public function sessions(Request $request)
    {
        $user = Auth::user();

        $query = AttendanceSession::with(['classModel', 'subject', 'classroom'])
            ->where('faculty_id', $user->id);

        if ($request->class_id) $query->where('class_id', $request->class_id);
        if ($request->subject_id) $query->where('subject_id', $request->subject_id);
        if ($request->date_from) $query->where('session_date', '>=', $request->date_from);
        if ($request->date_to) $query->where('session_date', '<=', $request->date_to);

        $sessions = $query->orderBy('session_date', 'desc')->paginate(20);

        return response()->json(['success' => true, 'data' => $sessions]);
    }

    /**
     * Get assigned classes
     */
    public function myClasses()
    {
        $user = Auth::user();

        $classes = ClassSubjectFaculty::with(['classModel', 'subject', 'classModel.department'])
            ->where('faculty_id', $user->id)
            ->get()
            ->groupBy('class_id')
            ->map(function ($assignments, $classId) {
                $classModel = $assignments->first()->classModel;
                return [
                    'class_id' => $classId,
                    'class_name' => $classModel->class_name ?? '',
                    'department' => $classModel->department->name ?? '',
                    'semester' => $classModel->semester ?? '',
                    'subjects' => $assignments->map(fn($a) => [
                        'subject_id' => $a->subject_id,
                        'subject_name' => $a->subject->subject_name ?? '',
                        'subject_code' => $a->subject->subject_code ?? '',
                    ]),
                ];
            })->values();

        return response()->json(['success' => true, 'data' => $classes]);
    }

    /**
     * Get student list for a class
     */
    public function classStudents($classId)
    {
        $user = Auth::user();

        // Verify assignment
        $assigned = ClassSubjectFaculty::where('faculty_id', $user->id)
            ->where('class_id', $classId)
            ->exists();

        if (!$assigned) {
            return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
        }

        $students = DB::table('student_enrollments')
            ->join('users', 'student_enrollments.student_id', '=', 'users.id')
            ->where('student_enrollments.class_id', $classId)
            ->where('student_enrollments.status', 'active')
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.email',
                'student_enrollments.roll_number',
                'student_enrollments.enrollment_number'
            )
            ->orderBy('student_enrollments.roll_number')
            ->get();

        return response()->json(['success' => true, 'data' => $students]);
    }

    /**
     * Generate PDF report for a session
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:attendance_sessions,id',
        ]);

        $user = Auth::user();
        $session = AttendanceSession::with(['classModel', 'subject', 'classroom', 'faculty'])
            ->where('faculty_id', $user->id)
            ->findOrFail($request->session_id);

        $records = AttendanceRecord::with(['student'])
            ->where('session_id', $session->id)
            ->get();

        $enrollments = StudentEnrollment::where('class_id', $session->class_id)
            ->where('status', 'active')
            ->get()
            ->keyBy('student_id');

        $pdf = Pdf::loadView('reports.session', compact('session', 'records', 'enrollments'));

        return $pdf->download("attendance_{$session->subject->subject_code}_{$session->session_date}.pdf");
    }

    /**
     * Get attendance summary for a subject (for defaulter list)
     */
    public function subjectSummary(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        $user = Auth::user();

        // All sessions for this subject-class
        $sessions = AttendanceSession::where('class_id', $request->class_id)
            ->where('subject_id', $request->subject_id)
            ->where('faculty_id', $user->id)
            ->where('is_active', false)
            ->orderBy('session_date')
            ->get();

        $totalSessions = $sessions->count();

        // All students
        $students = StudentEnrollment::with('student')
            ->where('class_id', $request->class_id)
            ->where('status', 'active')
            ->get();

        $summary = $students->map(function ($enrollment) use ($sessions, $totalSessions) {
            $attended = AttendanceRecord::whereIn('session_id', $sessions->pluck('id'))
                ->where('student_id', $enrollment->student_id)
                ->where('status', 'present')
                ->count();

            $percentage = $totalSessions > 0 ? round(($attended / $totalSessions) * 100, 2) : 0;

            return [
                'student_id' => $enrollment->student_id,
                'name' => $enrollment->student->full_name ?? '',
                'roll_number' => $enrollment->roll_number,
                'total_sessions' => $totalSessions,
                'attended' => $attended,
                'absent' => $totalSessions - $attended,
                'percentage' => $percentage,
                'status' => $percentage >= 75 ? 'good' : ($percentage >= 65 ? 'warning' : 'critical'),
                'sessions_needed' => $percentage < 75 && $totalSessions > 0
                    ? max(0, (int) ceil((0.75 * $totalSessions - $attended) / 0.25))
                    : 0,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'total_sessions' => $totalSessions,
                'students' => $summary->sortBy('roll_number')->values(),
                'defaulters' => $summary->where('percentage', '<', 75)->count(),
            ]
        ]);
    }
}
