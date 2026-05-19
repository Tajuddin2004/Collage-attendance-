<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\FacultyController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\StudentRegisterController;

// Authentication Routes (public)
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');

    // ── Student Registration (OTP flow) — all public ──
    Route::prefix('register')->group(function () {
        Route::post('send-otp', [StudentRegisterController::class, 'sendOtp']);
        Route::post('verify-otp', [StudentRegisterController::class, 'verifyOtp']);
        Route::post('complete', [StudentRegisterController::class, 'complete']);
    });
});

// Protected API Routes
Route::middleware('auth:api')->group(function () {

    // ========================
    // STUDENT ROUTES
    // ========================
    Route::prefix('student')->group(function () {
        Route::get('dashboard', [StudentController::class, 'dashboard']);
        Route::get('attendance/summary', [StudentController::class, 'dashboard']); // alias
        Route::get('attendance/subject/{subjectId}', [StudentController::class, 'subjectAttendance']);
        Route::post('attendance/mark', [StudentController::class, 'markAttendance']);
        Route::get('notifications', [StudentController::class, 'notifications']);
        Route::get('alerts', [StudentController::class, 'alerts']);
    });

    // ========================
    // FACULTY ROUTES
    // ========================
    Route::prefix('faculty')->group(function () {
        Route::get('dashboard', [FacultyController::class, 'dashboard']);
        Route::get('classes', [FacultyController::class, 'myClasses']);
        Route::get('classes/{classId}/students', [FacultyController::class, 'classStudents']);

        Route::get('sessions', [FacultyController::class, 'sessions']);
        Route::post('sessions', [FacultyController::class, 'createSession']);
        Route::get('sessions/{id}', [FacultyController::class, 'getSession']);
        Route::put('sessions/{id}/open', [FacultyController::class, 'openSession']);
        Route::put('sessions/{id}/close', [FacultyController::class, 'closeSession']);
        Route::delete('sessions/{id}', [FacultyController::class, 'deleteSession']);
        Route::get('sessions/{id}/realtime', [FacultyController::class, 'realTimeAttendance']);

        Route::post('attendance/manual-mark', [FacultyController::class, 'manualMark']);
        Route::get('reports/subject-summary', [FacultyController::class, 'subjectSummary']);
        Route::get('reports/generate', [FacultyController::class, 'generateReport']);
    });
    // Settings — readable by ALL authenticated users
    Route::get('settings', [AdminController::class, 'getSettings']);

    // ========================
    // ADMIN ROUTES
    // ========================
    Route::prefix('admin')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard']);
        Route::put('settings', [AdminController::class, 'updateSettings']);

        // Users
        Route::get('users', [AdminController::class, 'listUsers']);
        Route::post('users', [AdminController::class, 'createUser']);
        Route::put('users/{id}', [AdminController::class, 'updateUser']);
        Route::delete('users/{id}', [AdminController::class, 'deleteUser']);

        // Departments
        Route::get('departments', [AdminController::class, 'listDepartments']);
        Route::post('departments', [AdminController::class, 'createDepartment']);
        Route::put('departments/{id}', [AdminController::class, 'updateDepartment']);

        // Classes
        Route::get('classes', [AdminController::class, 'listClasses']);
        Route::post('classes', [AdminController::class, 'createClass']);
        Route::delete('classes/{id}', [AdminController::class, 'deleteClass']);
        Route::delete('semesters/{sem}/reset', [AdminController::class, 'resetSemester']);

        // Lab Batches (nested under class)
        Route::get('classes/{classId}/batches', [AdminController::class, 'listBatches']);
        Route::post('classes/{classId}/batches', [AdminController::class, 'createBatch']);
        Route::get('classes/{classId}/batches-list', [AdminController::class, 'getBatchesByClass']);
        Route::delete('batches/{id}', [AdminController::class, 'deleteBatch']);

        // Student Enrollment
        Route::post('enroll-student', [AdminController::class, 'enrollStudent']);
        // Subjects
        Route::get('subjects', [AdminController::class, 'listSubjects']);
        Route::post('subjects', [AdminController::class, 'createSubject']);

        // Faculty Assignment
        Route::get('assignments', [AdminController::class, 'listAssignments']);
        Route::post('assign-faculty', [AdminController::class, 'assignFaculty']);

        // Classrooms
        Route::get('classrooms', [AdminController::class, 'listClassrooms']);
        Route::post('classrooms', [AdminController::class, 'createClassroom']);

        // Routers
        Route::get('routers', [AdminController::class, 'listRouters']);
        Route::post('routers', [AdminController::class, 'createRouter']);
        Route::put('routers/{id}', [AdminController::class, 'updateRouter']);
        Route::post('routers/assign-classroom', [AdminController::class, 'assignRouterToClassroom']);
        Route::delete('routers/remove-classroom', [AdminController::class, 'removeRouterFromClassroom']);

        // Analytics
        Route::get('analytics/college-wide', [AdminController::class, 'collegeWideAnalytics']);

        // Audit logs
        Route::get('audit-logs', [AdminController::class, 'auditLogs']);

        // Student Profiles (admin-injected at semester start)
        Route::get('student-profiles',                          [AdminController::class, 'listStudentProfiles']);
        Route::post('student-profiles/import',                  [AdminController::class, 'importStudentProfiles']);
        Route::get('student-profiles/template',                 [AdminController::class, 'downloadProfileTemplate']);
        Route::put('student-profiles/{id}',                     [AdminController::class, 'updateStudentProfile']);
        Route::delete('student-profiles/{id}',                  [AdminController::class, 'deleteStudentProfile']);
        Route::delete('student-profiles/class/{classId}/clear', [AdminController::class, 'clearClassProfiles']);
    });
});
