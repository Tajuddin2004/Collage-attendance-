<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Department;
use App\Models\ClassModel;
use App\Models\LabBatch;
use App\Models\Subject;
use App\Models\ClassSubjectFaculty;
use App\Models\StudentEnrollment;
use App\Models\Classroom;
use App\Models\Router;
use App\Models\ClassroomRouter;
use App\Models\AttendanceSession;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\StudentProfile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /** GET /api/settings — readable by all authenticated users */
    public function getSettings()
    {
        $rows = DB::table('settings')->get()->keyBy('key');
        return response()->json([
            'success' => true,
            'data'    => [
                'academic_year' => $rows->get('academic_year')?->value ?? '2025-26',
                'semester_type' => $rows->get('semester_type')?->value ?? 'Even',
            ],
        ]);
    }

    /** PUT /api/admin/settings — admin only */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'academic_year' => 'required|string|max:20',
            'semester_type' => 'required|in:Odd,Even',
        ]);

        $user = auth()->user();
        if ($user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        DB::table('settings')->upsert([
            ['key' => 'academic_year', 'value' => $request->academic_year, 'updated_at' => now()],
            ['key' => 'semester_type', 'value' => $request->semester_type, 'updated_at' => now()],
        ], ['key'], ['value', 'updated_at']);

        return response()->json([
            'success' => true,
            'message' => 'Academic year updated successfully.',
            'data'    => ['academic_year' => $request->academic_year, 'semester_type' => $request->semester_type],
        ]);
    }

    /**
     * Admin dashboard - college-wide statistics
     */
    public function dashboard()
    {
        $totalStudents = User::where('role', 'student')->where('is_active', true)->count();
        $totalFaculty = User::where('role', 'faculty')->where('is_active', true)->count();
        $totalDepartments = Department::count();
        $totalClasses = ClassModel::count();

        // Today's attendance
        $todaySessions = AttendanceSession::whereDate('session_date', today())->count();
        $todayPresent = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
            ->whereDate('attendance_sessions.session_date', today())
            ->where('attendance_records.status', 'present')
            ->count();

        // Active sessions right now
        $activeSessions = AttendanceSession::where('is_active', true)->count();

        // Recent audit logs
        $recentLogs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(fn($l) => [
                'id' => $l->id,
                'user' => $l->user->full_name ?? 'Unknown',
                'action' => $l->action,
                'table' => $l->table_name,
                'ip' => $l->ip_address,
                'at' => $l->created_at,
            ]);

        // Department-wise breakdown
        $deptBreakdown = Department::withCount([
            'users as student_count' => fn($q) => $q->where('role', 'student'),
            'users as faculty_count' => fn($q) => $q->where('role', 'faculty'),
        ])->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_students' => $totalStudents,
                    'total_faculty' => $totalFaculty,
                    'total_departments' => $totalDepartments,
                    'total_classes' => $totalClasses,
                    'today_sessions' => $todaySessions,
                    'today_present' => $todayPresent,
                    'active_sessions' => $activeSessions,
                ],
                'department_breakdown' => $deptBreakdown,
                'recent_logs' => $recentLogs,
            ]
        ]);
    }

    // ========================
    // USER MANAGEMENT
    // ========================

    public function listUsers(Request $request)
    {
        $query = User::with('department');

        if ($request->role) $query->where('role', $request->role);
        if ($request->department_id) $query->where('department_id', $request->department_id);
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->orderBy('first_name')->paginate(20);

        return response()->json(['success' => true, 'data' => $users]);
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:student,faculty,admin',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'department_id' => $request->department_id,
            'is_active' => true,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_created',
            'table_name' => 'users',
            'record_id' => $user->id,
            'new_values' => json_encode(['email' => $user->email, 'role' => $user->role]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'message' => 'User created successfully', 'data' => $user], 201);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'first_name' => 'sometimes|required|string|max:100',
            'last_name' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|min:6',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $oldValues = $user->toArray();
        $updateData = $request->only(['first_name', 'last_name', 'email', 'phone', 'department_id', 'is_active']);

        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_updated',
            'table_name' => 'users',
            'record_id' => $user->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($updateData),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'message' => 'User updated', 'data' => $user->fresh()]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Cannot delete yourself'], 400);
        }

        $user->update(['is_active' => false]);

        return response()->json(['success' => true, 'message' => 'User deactivated']);
    }

    // ========================
    // DEPARTMENT MANAGEMENT
    // ========================

    public function listDepartments()
    {
        $departments = Department::with('hod')->withCount('users')->get();

        return response()->json(['success' => true, 'data' => $departments]);
    }

    public function createDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:10|unique:departments',
            'hod_id' => 'nullable|exists:users,id',
        ]);

        $dept = Department::create($request->only(['name', 'code', 'hod_id']));

        return response()->json(['success' => true, 'data' => $dept], 201);
    }

    public function updateDepartment(Request $request, $id)
    {
        $dept = Department::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'code' => 'sometimes|required|string|max:10|unique:departments,code,' . $id,
            'hod_id' => 'nullable|exists:users,id',
        ]);

        $dept->update($request->only(['name', 'code', 'hod_id']));

        return response()->json(['success' => true, 'data' => $dept->fresh('hod')]);
    }

    // ========================
    // CLASS MANAGEMENT
    // ========================

    public function listClasses()
    {
        $classes = ClassModel::with(['department', 'labBatches'])
            ->withCount([
                'studentEnrollments as active_students' => fn($q) => $q->where('status', 'active'),
                'labBatches as batch_count',
            ])
            ->orderBy('department_id')
            ->orderBy('semester')
            ->orderBy('division')
            ->get()
            ->map(fn($c) => [
                'id'             => $c->id,
                'class_name'     => $c->class_name,
                'semester'       => $c->semester,
                'year'           => $c->year,
                'division'       => $c->division,
                'academic_year'  => $c->academic_year,
                'department_id'  => $c->department_id,
                'department'     => $c->department?->name,
                'active_students'=> $c->active_students,
                'batch_count'    => $c->batch_count,
                'lab_batches'    => $c->labBatches->map(fn($b) => [
                    'id'           => $b->id,
                    'batch_name'   => $b->batch_name,
                    'max_students' => $b->max_students,
                    'is_active'    => $b->is_active,
                ]),
            ]);

        return response()->json(['success' => true, 'data' => $classes]);
    }

    public function createClass(Request $request)
    {
        $request->validate([
            'semester'      => 'required|integer|between:1,8',
            'year'          => 'required|integer|min:2020',
            'department_id' => 'required|exists:departments,id',
            'division'      => 'required|string|max:5',     // A, B, C, D
            'academic_year' => 'required|string|max:20',   // e.g. 2025-26
        ]);

        $dept = Department::findOrFail($request->department_id);

        // Auto-generate class name: "CE Sem3-C" or you can pass your own
        $className = $request->class_name
            ?? ($dept->code . ' Sem' . $request->semester . '-' . strtoupper($request->division));

        // Prevent duplicate class in same dept + sem + division + academic year
        $exists = ClassModel::where('department_id', $request->department_id)
            ->where('semester', $request->semester)
            ->where('division', strtoupper($request->division))
            ->where('academic_year', $request->academic_year)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => "Class {$className} already exists for {$request->academic_year}.",
            ], 409);
        }

        $class = ClassModel::create([
            'class_name'    => $className,
            'semester'      => $request->semester,
            'year'          => $request->year,
            'department_id' => $request->department_id,
            'division'      => strtoupper($request->division),
            'academic_year' => $request->academic_year,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'class_created',
            'table_name' => 'classes',
            'record_id'  => $class->id,
            'new_values' => json_encode($class->toArray()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'data' => $class->load('department', 'labBatches')], 201);
    }

    public function deleteClass($id)
    {
        $class = ClassModel::findOrFail($id);

        if ($class->studentEnrollments()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete class with enrolled students.',
            ], 422);
        }

        $class->delete();
        return response()->json(['success' => true, 'message' => 'Class deleted.']);
    }

    /** DELETE /admin/semesters/{sem}/reset — password-protected full semester wipe */
    public function resetSemester($sem, Request $request)
    {
        $request->validate(['password' => 'required|string']);

        $admin = auth()->user();
        if (!\Hash::check($request->password, $admin->password)) {
            return response()->json(['success' => false, 'message' => 'Incorrect password.'], 403);
        }

        $sem = (int) $sem;
        if ($sem < 1 || $sem > 8) {
            return response()->json(['success' => false, 'message' => 'Invalid semester.'], 422);
        }

        // Get all class IDs for this semester
        $classIds = ClassModel::where('semester', $sem)->pluck('id');

        if ($classIds->isEmpty()) {
            return response()->json(['success' => true, 'message' => "Semester {$sem} was already empty."]);
        }

        // Cascading delete: records → sessions → enrollments → assignments → batches → classes
        \DB::table('attendance_records')
            ->whereIn('session_id', function ($q) use ($classIds) {
                $q->select('id')->from('attendance_sessions')->whereIn('class_id', $classIds);
            })->delete();

        \DB::table('attendance_sessions')->whereIn('class_id', $classIds)->delete();

        // student_enrollments holds class_id directly
        \DB::table('student_enrollments')->whereIn('class_id', $classIds)->delete();

        \DB::table('class_subject_faculty')->whereIn('class_id', $classIds)->delete();

        \DB::table('lab_batches')->whereIn('class_id', $classIds)->delete();

        ClassModel::whereIn('id', $classIds)->delete();

        \Log::info("Admin {$admin->email} reset Semester {$sem} — {$classIds->count()} classes deleted.");

        return response()->json([
            'success' => true,
            'message' => "Semester {$sem} reset. {$classIds->count()} classes and all related data deleted.",
        ]);
    }

    // ========================
    // LAB BATCH MANAGEMENT
    // ========================

    /** GET /admin/classes/{classId}/batches */
    public function listBatches($classId)
    {
        $class = ClassModel::with('labBatches.enrollments')->findOrFail($classId);

        $batches = $class->labBatches->map(fn($b) => [
            'id'               => $b->id,
            'batch_name'       => $b->batch_name,
            'max_students'     => $b->max_students,
            'current_strength' => $b->enrollments->count(),
            'is_active'        => $b->is_active,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'class'   => $class->only('id', 'class_name', 'semester', 'division'),
                'batches' => $batches,
            ],
        ]);
    }

    /** POST /admin/classes/{classId}/batches */
    public function createBatch(Request $request, $classId)
    {
        $class = ClassModel::findOrFail($classId);

        $request->validate([
            'batch_name'   => 'required|string|max:10',
            'max_students' => 'required|integer|min:1|max:100',
        ]);

        $batchName = strtoupper(trim($request->batch_name));

        // Check for duplicate
        if ($class->labBatches()->where('batch_name', $batchName)->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Batch {$batchName} already exists in {$class->class_name}.",
            ], 409);
        }

        $batch = LabBatch::create([
            'class_id'     => $classId,
            'batch_name'   => $batchName,
            'max_students' => $request->max_students,
            'is_active'    => true,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'batch_created',
            'table_name' => 'lab_batches',
            'record_id'  => $batch->id,
            'new_values' => json_encode($batch->toArray()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'data' => $batch], 201);
    }

    /** DELETE /admin/batches/{id} */
    public function deleteBatch($id)
    {
        $batch = LabBatch::findOrFail($id);

        if ($batch->enrollments()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete batch with assigned students.',
            ], 422);
        }

        $batch->delete();
        return response()->json(['success' => true, 'message' => 'Batch deleted.']);
    }

    // ========================
    // FACULTY ASSIGNMENT
    // ========================

    public function assignFaculty(Request $request)
    {
        $request->validate([
            'session_type'  => 'required|in:lecture,lab',
            'class_id'      => 'required|exists:classes,id',
            'lab_batch_id'  => 'required_if:session_type,lab|nullable|exists:lab_batches,id',
            'subject_id'    => 'required|exists:subjects,id',
            'faculty_id'    => 'required|exists:users,id',
            'academic_year' => 'required|string',
        ]);

        // Validate: lab_batch must belong to the chosen class
        if ($request->session_type === 'lab' && $request->lab_batch_id) {
            $batch = LabBatch::find($request->lab_batch_id);
            if (!$batch || $batch->class_id != $request->class_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected batch does not belong to the chosen class.',
                ], 422);
            }
        }

        $matchKeys = [
            'class_id'      => $request->class_id,
            'subject_id'    => $request->subject_id,
            'academic_year' => $request->academic_year,
            'session_type'  => $request->session_type,
            'lab_batch_id'  => $request->session_type === 'lab' ? $request->lab_batch_id : null,
        ];

        $assignment = ClassSubjectFaculty::firstOrCreate(
            $matchKeys,
            ['faculty_id' => $request->faculty_id]
        );

        // Update faculty if record already existed
        if (!$assignment->wasRecentlyCreated) {
            $assignment->update(['faculty_id' => $request->faculty_id]);
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'faculty_assigned',
            'table_name' => 'class_subject_faculty',
            'record_id'  => $assignment->id,
            'new_values' => json_encode($request->all()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Faculty assigned successfully.',
            'data'    => $assignment->load('classModel', 'labBatch', 'subject', 'faculty'),
        ]);
    }

    public function listAssignments(Request $request)
    {
        $query = ClassSubjectFaculty::with(['classModel', 'labBatch', 'subject', 'faculty']);

        if ($request->class_id)    $query->where('class_id', $request->class_id);
        if ($request->faculty_id)  $query->where('faculty_id', $request->faculty_id);
        if ($request->session_type) $query->where('session_type', $request->session_type);

        $rows = $query->get()->map(fn($a) => [
            'id'           => $a->id,
            'session_type' => $a->session_type,
            'class'        => $a->classModel?->class_name,
            'batch'        => $a->labBatch?->batch_name,
            'subject'      => $a->subject?->subject_name,
            'subject_code' => $a->subject?->subject_code,
            'faculty'      => $a->faculty ? $a->faculty->first_name . ' ' . $a->faculty->last_name : null,
            'academic_year'=> $a->academic_year,
        ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    /** GET /admin/classes/{classId}/batches-list — lightweight for dropdowns */
    public function getBatchesByClass($classId)
    {
        $batches = LabBatch::where('class_id', $classId)
            ->where('is_active', true)
            ->orderBy('batch_name')
            ->get(['id', 'batch_name', 'max_students']);

        return response()->json(['success' => true, 'data' => $batches]);
    }

    // ========================
    // STUDENT ENROLLMENT
    // ========================

    public function enrollStudent(Request $request)
    {
        $request->validate([
            'student_id'        => 'required|exists:users,id',
            'class_id'          => 'required|exists:classes,id',
            'lab_batch_id'      => 'nullable|exists:lab_batches,id',
            'enrollment_number' => 'required|string',
            'roll_number'       => 'nullable|string',
            'academic_year'     => 'required|string',
            'semester'          => 'required|integer',
        ]);

        // Validate lab_batch belongs to the same class
        if ($request->lab_batch_id) {
            $batchClass = LabBatch::find($request->lab_batch_id)?->class_id;
            if ($batchClass != $request->class_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lab batch does not belong to the selected class.',
                ], 422);
            }
        }

        // Prevent duplicate enrollment
        $existing = StudentEnrollment::where('student_id', $request->student_id)
            ->where('academic_year', $request->academic_year)
            ->first();

        if ($existing) {
            // Update existing record instead
            $existing->update([
                'class_id'     => $request->class_id,
                'lab_batch_id' => $request->lab_batch_id,
                'roll_number'  => $request->roll_number ?? $existing->roll_number,
                'semester'     => $request->semester,
                'status'       => 'active',
            ]);
            $enrollment = $existing->fresh();
        } else {
            $enrollment = StudentEnrollment::create([
                'student_id'        => $request->student_id,
                'class_id'          => $request->class_id,
                'lab_batch_id'      => $request->lab_batch_id,
                'enrollment_number' => strtoupper($request->enrollment_number),
                'roll_number'       => strtoupper($request->roll_number ?? $request->enrollment_number),
                'academic_year'     => $request->academic_year,
                'semester'          => $request->semester,
                'status'            => 'active',
                'enrolled_at'       => now(),
            ]);
        }

        // Sync student's department from the class
        $class = ClassModel::find($request->class_id);
        User::where('id', $request->student_id)
            ->update(['department_id' => $class?->department_id]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'student_enrolled',
            'table_name' => 'student_enrollments',
            'record_id'  => $enrollment->id,
            'new_values' => json_encode($enrollment->toArray()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'data' => $enrollment->load('classModel', 'labBatch')], 201);
    }

    // ========================
    // CLASSROOM MANAGEMENT
    // ========================

    public function listClassrooms()
    {
        $classrooms = Classroom::with('routers')->get();

        return response()->json(['success' => true, 'data' => $classrooms]);
    }

    public function createClassroom(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|unique:classrooms',
            'building' => 'required|string',
            'floor' => 'required|integer',
            'capacity' => 'required|integer',
        ]);

        $classroom = Classroom::create($request->all());

        return response()->json(['success' => true, 'data' => $classroom], 201);
    }

    // ========================
    // ROUTER MANAGEMENT
    // ========================

    public function listRouters()
    {
        $routers = Router::with('classrooms')->get();

        return response()->json(['success' => true, 'data' => $routers]);
    }

    public function createRouter(Request $request)
    {
        $request->validate([
            'mac_address' => 'required|string|unique:routers',
            'router_name' => 'required|string',
            'location_description' => 'nullable|string',
        ]);

        $router = Router::create([
            ...$request->all(),
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'data' => $router], 201);
    }

    public function updateRouter(Request $request, $id)
    {
        $router = Router::findOrFail($id);

        $request->validate([
            'router_name' => 'sometimes|required|string',
            'location_description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $router->update($request->only(['router_name', 'location_description', 'is_active']));

        return response()->json(['success' => true, 'data' => $router->fresh()]);
    }

    public function assignRouterToClassroom(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'router_id' => 'required|exists:routers,id',
        ]);

        $assignment = ClassroomRouter::firstOrCreate(
            ['classroom_id' => $request->classroom_id, 'router_id' => $request->router_id]
        );

        return response()->json(['success' => true, 'message' => 'Router assigned to classroom', 'data' => $assignment]);
    }

    public function removeRouterFromClassroom(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required',
            'router_id' => 'required',
        ]);

        ClassroomRouter::where('classroom_id', $request->classroom_id)
            ->where('router_id', $request->router_id)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Router removed from classroom']);
    }

    // ========================
    // ANALYTICS
    // ========================

    public function collegeWideAnalytics()
    {
        // Overall attendance by department
        $deptAnalytics = Department::withCount(['users as student_count' => fn($q) => $q->where('role', 'student')])
            ->get()
            ->map(function ($dept) {
                $sessionsInDept = AttendanceSession::join('classes', 'attendance_sessions.class_id', '=', 'classes.id')
                    ->where('classes.department_id', $dept->id)
                    ->count();

                $presentInDept = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                    ->join('classes', 'attendance_sessions.class_id', '=', 'classes.id')
                    ->where('classes.department_id', $dept->id)
                    ->where('attendance_records.status', 'present')
                    ->count();

                return [
                    'department' => $dept->name,
                    'code' => $dept->code,
                    'student_count' => $dept->student_count,
                    'total_records' => $sessionsInDept + $presentInDept,
                    'present_count' => $presentInDept,
                    'percentage' => $sessionsInDept > 0 ? round(($presentInDept / ($sessionsInDept * max($dept->student_count, 1))) * 100, 1) : 0,
                ];
            });

        // Monthly trend (last 6 months)
        $monthlyTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $sessions = AttendanceSession::whereYear('session_date', $month->year)
                ->whereMonth('session_date', $month->month)
                ->count();
            $present = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                ->whereYear('attendance_sessions.session_date', $month->year)
                ->whereMonth('attendance_sessions.session_date', $month->month)
                ->where('attendance_records.status', 'present')
                ->count();
            $total = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                ->whereYear('attendance_sessions.session_date', $month->year)
                ->whereMonth('attendance_sessions.session_date', $month->month)
                ->count();

            $monthlyTrend->push([
                'month' => $month->format('M Y'),
                'sessions' => $sessions,
                'present' => $present,
                'total_records' => $total,
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ]);
        }

        // Low attendance students
        $defaulters = StudentEnrollment::with(['student', 'classModel'])
            ->where('status', 'active')
            ->get()
            ->filter(function ($enrollment) {
                // Quick check - in real app this would be cached
                $total = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                    ->where('attendance_sessions.class_id', $enrollment->class_id)
                    ->where('attendance_records.student_id', $enrollment->student_id)
                    ->count();

                if ($total === 0) return false;

                $present = AttendanceRecord::join('attendance_sessions', 'attendance_records.session_id', '=', 'attendance_sessions.id')
                    ->where('attendance_sessions.class_id', $enrollment->class_id)
                    ->where('attendance_records.student_id', $enrollment->student_id)
                    ->where('attendance_records.status', 'present')
                    ->count();

                return ($present / $total) * 100 < 75;
            })
            ->take(20)
            ->map(fn($e) => [
                'student' => $e->student->full_name ?? '',
                'class' => $e->classModel->class_name ?? '',
                'roll_number' => $e->roll_number,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'department_analytics' => $deptAnalytics,
                'monthly_trend' => $monthlyTrend,
                'defaulter_count' => $defaulters->count(),
                'sample_defaulters' => $defaulters->values(),
                'total_students' => User::where('role', 'student')->count(),
                'total_faculty' => User::where('role', 'faculty')->count(),
                'total_sessions_ever' => AttendanceSession::count(),
            ]
        ]);
    }

    // ========================
    // AUDIT LOGS
    // ========================

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user')->orderBy('created_at', 'desc');

        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->action) $query->where('action', 'like', "%{$request->action}%");
        if ($request->date_from) $query->where('created_at', '>=', $request->date_from);
        if ($request->date_to) $query->where('created_at', '<=', $request->date_to . ' 23:59:59');

        $logs = $query->paginate(25);

        return response()->json(['success' => true, 'data' => $logs]);
    }

    // ========================
    // SUBJECTS
    // ========================

    public function listSubjects()
    {
        $subjects = Subject::with('department')->orderBy('subject_name')->get();

        return response()->json(['success' => true, 'data' => $subjects]);
    }

    public function createSubject(Request $request)
    {
        $request->validate([
            'subject_name'  => 'required|string|max:100',
            'subject_code'  => 'required|string|unique:subjects',
            'department_id' => 'required|exists:departments,id',
            'semester'      => 'required|integer|between:1,8',
            'credits'       => 'required|integer',
        ]);

        $subject = Subject::create($request->all());

        return response()->json(['success' => true, 'data' => $subject], 201);
    }

    // ========================
    // STUDENT PROFILES (Excel Import)
    // ========================

    /** GET /api/admin/student-profiles?class_id=&academic_year= */
    public function listStudentProfiles(Request $request)
    {
        $query = StudentProfile::with([
            'department:id,name,code',
            'class:id,class_name,semester',
            'labBatch:id,batch_name',
            'user:id,email,enrollment_number',
        ]);

        if ($request->class_id)      $query->where('class_id', $request->class_id);
        if ($request->department_id) $query->where('department_id', $request->department_id);
        if ($request->academic_year) $query->where('academic_year', $request->academic_year);
        if ($request->semester)      $query->where('semester', $request->semester);
        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) => $q
                ->where('first_name', 'like', "%{$s}%")
                ->orWhere('last_name', 'like', "%{$s}%")
                ->orWhere('enrollment_number', 'like', "%{$s}%")
            );
        }

        $perPage  = min((int)($request->per_page ?? 50), 100);
        $profiles = $query->orderBy('roll_number')->paginate($perPage);

        // Append signup status + nested objects for frontend
        $profiles->getCollection()->transform(fn($p) => [
            'id'                => $p->id,
            'enrollment_number' => $p->enrollment_number,
            'first_name'        => $p->first_name,
            'last_name'         => $p->last_name,
            'full_name'         => $p->full_name,
            'roll_number'       => $p->roll_number,
            'phone'             => $p->phone,
            'dob'               => $p->dob?->format('Y-m-d'),
            'department'        => $p->department ? ['id' => $p->department->id, 'name' => $p->department->name] : null,
            'class'             => $p->class     ? ['id' => $p->class->id,     'class_name' => $p->class->class_name]  : null,
            'lab_batch'         => $p->labBatch  ? ['id' => $p->labBatch->id,  'batch_name' => $p->labBatch->batch_name] : null,
            'class_id'          => $p->class_id,
            'lab_batch_id'      => $p->lab_batch_id,
            'semester'          => $p->semester,
            'academic_year'     => $p->academic_year,
            'status'            => $p->status,
            'has_account'       => !is_null($p->user_id),
            'email'             => $p->user?->email,
        ]);

        return response()->json(['success' => true, 'data' => $profiles]);
    }

    /** POST /api/admin/student-profiles/import */
    public function importStudentProfiles(Request $request)
    {
        $request->validate([
            'file'          => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'class_id'      => 'required|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'lab_batch_id'  => 'nullable|exists:lab_batches,id',
        ]);

        $class = ClassModel::with('department')->findOrFail($request->class_id);

        // Validate batch belongs to the selected class
        $labBatchId = $request->lab_batch_id ?: null;
        if ($labBatchId) {
            $batch = LabBatch::find($labBatchId);
            if (!$batch || $batch->class_id != $class->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected batch does not belong to the chosen class.',
                ], 422);
            }
        }

        $file  = $request->file('file');
        $ext   = strtolower($file->getClientOriginalExtension());

        // ── Parse file ────────────────────────────────────────────────────
        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Could not read file: ' . $e->getMessage()], 422);
        }

        $sheet = $spreadsheet->getActiveSheet();
        $rows  = $sheet->toArray(null, true, true, true); // keyed by column letter

        // Skip header row (row 1)
        $dataRows = array_slice($rows, 1, null, true);

        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;
        $errors   = [];

        foreach ($dataRows as $rowNum => $row) {
            // Columns: A=EnrollmentNo (also used as roll_number)  B=FirstName  C=LastName  D=Phone  E=DOB
            $enroll    = strtoupper(trim($row['A'] ?? ''));
            $firstName = ucwords(strtolower(trim($row['B'] ?? '')));
            $lastName  = ucwords(strtolower(trim($row['C'] ?? '')));
            $phone     = trim($row['D'] ?? '') ?: null;
            $dob       = trim($row['E'] ?? '') ?: null;

            // Skip empty rows
            if (!$enroll && !$firstName) continue;

            // Validate required fields
            if (!$enroll)    { $errors[] = "Row {$rowNum}: Enrollment number is required."; $skipped++; continue; }
            if (!$firstName) { $errors[] = "Row {$rowNum}: First name is required.";         $skipped++; continue; }

            // Upsert by enrollment_number
            $existing = StudentProfile::where('enrollment_number', $enroll)->first();

            if ($existing) {
                // Update but preserve user_id linkage
                $existing->update([
                    'first_name'    => $firstName,
                    'last_name'     => $lastName,
                    'roll_number'   => $enroll,   // enrollment IS the roll number
                    'phone'         => $phone,
                    'dob'           => $dob,
                    'department_id' => $class->department_id,
                    'class_id'      => $class->id,
                    'lab_batch_id'  => $labBatchId,
                    'semester'      => $class->semester,
                    'academic_year' => $request->academic_year,
                    'status'        => 'active',
                ]);
                // Sync user name if linked
                if ($existing->user_id) {
                    User::where('id', $existing->user_id)->update([
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                    ]);
                }
                $updated++;
            } else {
                StudentProfile::create([
                    'enrollment_number' => $enroll,
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'roll_number'       => $enroll,   // enrollment IS the roll number
                    'phone'             => $phone,
                    'dob'               => $dob,
                    'department_id'     => $class->department_id,
                    'class_id'          => $class->id,
                    'lab_batch_id'      => $labBatchId,
                    'semester'          => $class->semester,
                    'academic_year'     => $request->academic_year,
                    'status'            => 'active',
                    'user_id'           => null,
                ]);
                $inserted++;
            }
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'student_profiles_imported',
            'table_name' => 'student_profiles',
            'record_id'  => $class->id,
            'new_values' => json_encode(['inserted' => $inserted, 'updated' => $updated, 'class' => $class->class_name]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => "{$inserted} students added, {$updated} updated, {$skipped} skipped.",
            'data'     => ['inserted' => $inserted, 'updated' => $updated, 'skipped' => $skipped, 'errors' => $errors],
        ]);
    }

    /** GET /api/admin/student-profiles/template — download blank Excel template */
    public function downloadProfileTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Students');

        // Headers (5 columns — enrollment doubles as roll number)
        $headers = [
            'A1' => 'Enrollment Number *',
            'B1' => 'First Name *',
            'C1' => 'Last Name',
            'D1' => 'Phone',
            'E1' => 'Date of Birth (YYYY-MM-DD)',
        ];
        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        // Header styling
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF6366F1']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Sample row
        $sheet->setCellValue('A2', '22BECE001');
        $sheet->setCellValue('B2', 'Amit');
        $sheet->setCellValue('C2', 'Patel');
        $sheet->setCellValue('D2', '9876543210');
        $sheet->setCellValue('E2', '2002-05-15');

        // Column widths
        foreach (['A' => 22, 'B' => 18, 'C' => 18, 'D' => 15, 'E' => 24] as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        $note = $sheet->getComment('A1');
        $note->getText()->createTextRun('* Required fields. Do not change column order.');

        $writer = new Xlsx($spreadsheet);
        $filename = 'student_import_template.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** PUT /api/admin/student-profiles/{id} */
    public function updateStudentProfile(Request $request, $id)
    {
        $profile = StudentProfile::findOrFail($id);

        $request->validate([
            'class_id'      => 'required|exists:classes,id',
            'lab_batch_id'  => 'nullable|exists:lab_batches,id',
            'semester'      => 'required|integer|between:1,8',
            'academic_year' => 'nullable|string|max:20',
        ]);

        $class = ClassModel::with('department')->findOrFail($request->class_id);

        // Validate batch belongs to chosen class
        if ($request->lab_batch_id) {
            $batch = LabBatch::find($request->lab_batch_id);
            if (!$batch || $batch->class_id != $class->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected batch does not belong to the chosen class.',
                ], 422);
            }
        }

        $profile->update([
            'class_id'      => $class->id,
            'lab_batch_id'  => $request->lab_batch_id ?: null,
            'semester'      => $request->semester,
            'department_id' => $class->department_id,
            'academic_year' => $request->academic_year ?? $profile->academic_year,
        ]);

        // If student already has an account, update their department too
        if ($profile->user_id) {
            User::where('id', $profile->user_id)
                ->update(['department_id' => $class->department_id]);
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'student_profile_updated',
            'table_name' => 'student_profiles',
            'record_id'  => $profile->id,
            'new_values' => json_encode(['class_id' => $class->id, 'lab_batch_id' => $request->lab_batch_id, 'semester' => $request->semester]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Student profile updated.',
            'data'    => $profile->fresh(['department', 'class', 'labBatch']),
        ]);
    }

    /** DELETE /api/admin/student-profiles/{id} */
    public function deleteStudentProfile($id)
    {
        $profile = StudentProfile::findOrFail($id);

        if ($profile->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete — student has already signed up. Deactivate their account instead.',
            ], 422);
        }

        $profile->delete();
        return response()->json(['success' => true, 'message' => 'Student profile deleted.']);
    }

    /** DELETE /api/admin/student-profiles/class/{classId}/clear */
    public function clearClassProfiles($classId)
    {
        $count = StudentProfile::where('class_id', $classId)->where('user_id', null)->count();
        StudentProfile::where('class_id', $classId)->where('user_id', null)->delete();

        return response()->json([
            'success' => true,
            'message' => "{$count} unlinked student profiles removed from class.",
        ]);
    }
}
