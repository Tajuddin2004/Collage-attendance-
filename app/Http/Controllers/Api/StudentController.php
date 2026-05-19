<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\StudentEnrollment;
use App\Models\AttendanceAlert;
use App\Models\Notification;
use App\Models\AuditLog;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Student dashboard - attendance summary across all subjects
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get current enrollment
        $enrollment = StudentEnrollment::with(['classModel', 'classModel.department'])
            ->where('student_id', $user->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => true,
                'data' => [
                    'student' => [
                        'id' => $user->id,
                        'name' => $user->full_name,
                        'email' => $user->email,
                        'enrollment_number' => null,
                        'roll_number' => null,
                        'class' => null,
                        'department' => null,
                    ],
                    'subjects' => [],
                    'overall_percentage' => 0,
                    'recent_sessions' => [],
                    'unread_notifications' => 0,
                ]
            ]);
        }

        // Get all subjects for the class
        $classSubjects = DB::table('class_subject_faculty')
            ->join('subjects', 'class_subject_faculty.subject_id', '=', 'subjects.id')
            ->join('users as faculty', 'class_subject_faculty.faculty_id', '=', 'faculty.id')
            ->where('class_subject_faculty.class_id', $enrollment->class_id)
            ->select(
                'subjects.id as subject_id',
                'subjects.subject_name',
                'subjects.subject_code',
                'subjects.credits',
                'faculty.first_name as faculty_first_name',
                'faculty.last_name as faculty_last_name'
            )
            ->get();

        $subjectsData = [];
        $totalAttended = 0;
        $totalSessions = 0;

        foreach ($classSubjects as $cs) {
            // Total sessions for this subject
            $total = AttendanceSession::where('class_id', $enrollment->class_id)
                ->where('subject_id', $cs->subject_id)
                ->where('is_active', false)
                ->count();

            // Sessions attended
            $attended = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                ->where('attendance_sessions.class_id', $enrollment->class_id)
                ->where('attendance_sessions.subject_id', $cs->subject_id)
                ->where('attendance_records.student_id', $user->id)
                ->where('attendance_records.status', 'present')
                ->count();

            $percentage = $total > 0 ? round(($attended / $total) * 100, 2) : 0;

            // Sessions needed to reach 75%
            $needed = 0;
            if ($total > 0 && $percentage < 75) {
                $needed = (int) ceil((0.75 * $total - $attended) / 0.25);
            }

            $subjectsData[] = [
                'subject_id' => $cs->subject_id,
                'subject_name' => $cs->subject_name,
                'subject_code' => $cs->subject_code,
                'credits' => $cs->credits,
                'faculty_name' => $cs->faculty_first_name . ' ' . $cs->faculty_last_name,
                'total_sessions' => $total,
                'attended' => $attended,
                'absent' => $total - $attended,
                'percentage' => $percentage,
                'status' => $percentage >= 75 ? 'good' : ($percentage >= 65 ? 'warning' : 'critical'),
                'sessions_needed' => $needed,
            ];

            $totalAttended += $attended;
            $totalSessions += $total;
        }

        $overallPercentage = $totalSessions > 0 ? round(($totalAttended / $totalSessions) * 100, 2) : 0;

        // Recent attendance sessions (last 10)
        $recentSessions = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
            ->join('subjects', 'attendance_sessions.subject_id', '=', 'subjects.id')
            ->where('attendance_records.student_id', $user->id)
            ->orderBy('attendance_records.marked_at', 'desc')
            ->take(10)
            ->select(
                'attendance_sessions.session_date',
                'attendance_sessions.session_type',
                'subjects.subject_name',
                'subjects.subject_code',
                'attendance_records.status',
                'attendance_records.marked_at'
            )
            ->get();

        // Unread notifications count
        $unreadNotifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'student' => [
                    'id' => $user->id,
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'enrollment_number' => $enrollment->enrollment_number,
                    'roll_number' => $enrollment->roll_number,
                    'class' => $enrollment->classModel->class_name ?? null,
                    'semester' => $enrollment->semester,
                    'department' => $enrollment->classModel->department->name ?? null,
                ],
                'subjects' => $subjectsData,
                'overall_percentage' => $overallPercentage,
                'total_attended' => $totalAttended,
                'total_sessions' => $totalSessions,
                'recent_sessions' => $recentSessions,
                'unread_notifications' => $unreadNotifications,
            ]
        ]);
    }

    /**
     * Get detailed attendance for a specific subject
     */
    public function subjectAttendance($subjectId)
    {
        $user = Auth::user();

        $enrollment = StudentEnrollment::where('student_id', $user->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$enrollment) {
            return response()->json(['success' => false, 'message' => 'No active enrollment found'], 404);
        }

        $sessions = AttendanceSession::where('class_id', $enrollment->class_id)
            ->where('subject_id', $subjectId)
            ->where('is_active', false)
            ->with(['classroom'])
            ->orderBy('session_date', 'desc')
            ->get()
            ->map(function ($session) use ($user) {
                $record = AttendanceRecord::where('session_id', $session->id)
                    ->where('student_id', $user->id)
                    ->first();

                return [
                    'session_id' => $session->id,
                    'date' => $session->session_date,
                    'type' => $session->session_type,
                    'classroom' => $session->classroom->room_number ?? null,
                    'start_time' => $session->start_time,
                    'end_time' => $session->end_time,
                    'status' => $record ? $record->status : 'absent',
                    'marked_at' => $record?->marked_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $sessions
        ]);
    }

    /**
     * Mark attendance via QR code scan
     */
    public function markAttendance(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'router_mac' => 'nullable|string',
        ]);

        $user = Auth::user();

        if ($user->role !== 'student') {
            return response()->json(['success' => false, 'message' => 'Only students can mark attendance'], 403);
        }

        try {
            // Decrypt QR data
            $qrData = json_decode(Crypt::decryptString($request->qr_data), true);

            if (!$qrData || !isset($qrData['session_id'], $qrData['timestamp'])) {
                return response()->json(['success' => false, 'message' => 'Invalid QR code format'], 400);
            }

            // Check timestamp (QR valid for 10 minutes max, but session controls it)
            if (time() - $qrData['timestamp'] > 600) {
                return response()->json(['success' => false, 'message' => 'QR code has expired'], 400);
            }

            // Get session
            $session = AttendanceSession::find($qrData['session_id']);

            if (!$session) {
                return response()->json(['success' => false, 'message' => 'Session not found'], 404);
            }

            if (!$session->is_active) {
                return response()->json(['success' => false, 'message' => 'Attendance window is closed'], 400);
            }

            // Check student enrollment
            $enrollment = StudentEnrollment::where('student_id', $user->id)
                ->where('class_id', $session->class_id)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return response()->json(['success' => false, 'message' => 'You are not enrolled in this class'], 403);
            }

            // Check for duplicate attendance
            $existing = AttendanceRecord::where('session_id', $session->id)
                ->where('student_id', $user->id)
                ->first();

            if ($existing) {
                return response()->json(['success' => false, 'message' => 'Attendance already marked for this session'], 409);
            }

            // Router MAC verification
            if ($session->classroom_id && $request->router_mac) {
                $allowedMacs = DB::table('classroom_routers')
                    ->join('routers', 'classroom_routers.router_id', '=', 'routers.id')
                    ->where('classroom_routers.classroom_id', $session->classroom_id)
                    ->where('routers.is_active', true)
                    ->pluck('routers.mac_address')
                    ->toArray();

                if (!empty($allowedMacs)) {
                    $studentMac = strtoupper(trim($request->router_mac));
                    $allowed = array_map('strtoupper', $allowedMacs);

                    if (!in_array($studentMac, $allowed)) {
                        // Log failed attempt
                        AuditLog::create([
                            'user_id' => $user->id,
                            'action' => 'attendance_failed_mac',
                            'table_name' => 'attendance_records',
                            'record_id' => $session->id,
                            'new_values' => json_encode([
                                'provided_mac' => $request->router_mac,
                                'allowed_macs' => $allowedMacs
                            ]),
                            'ip_address' => $request->ip(),
                            'user_agent' => $request->userAgent(),
                        ]);

                        return response()->json([
                            'success' => false,
                            'message' => 'You must be physically present in the classroom to mark attendance'
                        ], 403);
                    }
                }
            }

            // Mark attendance
            $record = AttendanceRecord::create([
                'session_id' => $session->id,
                'student_id' => $user->id,
                'marked_at' => now(),
                'router_mac_address' => $request->router_mac,
                'device_info' => json_encode([
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]),
                'status' => 'present',
                'is_valid' => true,
            ]);

            // Update session present count
            $session->increment('present_count');

            // Log action
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'attendance_marked',
                'table_name' => 'attendance_records',
                'record_id' => $record->id,
                'new_values' => json_encode(['session_id' => $session->id, 'status' => 'present']),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Attendance marked successfully!',
                'data' => [
                    'marked_at' => $record->marked_at,
                    'session_date' => $session->session_date,
                    'session_type' => $session->session_type,
                ]
            ], 201);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['success' => false, 'message' => 'Invalid QR code'], 400);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to mark attendance: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get student notifications
     */
    public function notifications()
    {
        $user = Auth::user();

        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        // Mark all as read
        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    /**
     * Get attendance alerts
     */
    public function alerts()
    {
        $user = Auth::user();

        $alerts = AttendanceAlert::with('subject')
            ->where('student_id', $user->id)
            ->where('acknowledged', false)
            ->orderBy('triggered_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $alerts
        ]);
    }
}
