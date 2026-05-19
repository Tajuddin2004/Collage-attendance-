<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Department;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\ClassSubjectFaculty;
use App\Models\StudentEnrollment;
use App\Models\Classroom;
use App\Models\Router;
use App\Models\ClassroomRouter;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Faculty Members ──────────────────────────────────────────
        $dept = Department::where('code', 'COMP')->first();
        $itDept = Department::where('code', 'IT')->first();

        $faculty1 = User::firstOrCreate(['email' => 'faculty@college.edu'], [
            'first_name' => 'Dr. Rajesh',
            'last_name'  => 'Sharma',
            'password'   => Hash::make('faculty123'),
            'role'       => 'faculty',
            'phone'      => '9876543210',
            'department_id' => $dept?->id,
            'is_active'  => true,
        ]);

        $faculty2 = User::firstOrCreate(['email' => 'faculty2@college.edu'], [
            'first_name' => 'Prof. Priya',
            'last_name'  => 'Mehta',
            'password'   => Hash::make('faculty123'),
            'role'       => 'faculty',
            'phone'      => '9876543211',
            'department_id' => $dept?->id,
            'is_active'  => true,
        ]);

        $faculty3 = User::firstOrCreate(['email' => 'faculty3@college.edu'], [
            'first_name' => 'Dr. Ankit',
            'last_name'  => 'Patel',
            'password'   => Hash::make('faculty123'),
            'role'       => 'faculty',
            'phone'      => '9876543212',
            'department_id' => $itDept?->id,
            'is_active'  => true,
        ]);

        // ── Students ─────────────────────────────────────────────────
        $student1 = User::firstOrCreate(['email' => 'student@college.edu'], [
            'first_name' => 'Amit',
            'last_name'  => 'Patel',
            'password'   => Hash::make('student123'),
            'role'       => 'student',
            'phone'      => '9123456780',
            'department_id' => $dept?->id,
            'is_active'  => true,
        ]);

        $studentNames = [
            ['Priya', 'Shah', 'priya.shah@college.edu'],
            ['Rahul', 'Kumar', 'rahul.kumar@college.edu'],
            ['Sneha', 'Desai', 'sneha.desai@college.edu'],
            ['Vikram', 'Singh', 'vikram.singh@college.edu'],
            ['Neha', 'Gupta', 'neha.gupta@college.edu'],
            ['Arjun', 'Mehta', 'arjun.mehta@college.edu'],
            ['Kavya', 'Iyer', 'kavya.iyer@college.edu'],
            ['Rohan', 'Joshi', 'rohan.joshi@college.edu'],
            ['Anjali', 'Rao', 'anjali.rao@college.edu'],
        ];

        $students = [$student1->id];
        foreach ($studentNames as $sn) {
            $s = User::firstOrCreate(['email' => $sn[2]], [
                'first_name' => $sn[0],
                'last_name'  => $sn[1],
                'password'   => Hash::make('student123'),
                'role'       => 'student',
                'department_id' => $dept?->id,
                'is_active'  => true,
            ]);
            $students[] = $s->id;
        }

        // ── Classes ──────────────────────────────────────────────────
        $class4CE = ClassModel::firstOrCreate(
            ['class_name' => '4CE-A', 'academic_year' => '2025-26'],
            [
                'semester'      => 8,
                'year'          => 2026,
                'department_id' => $dept?->id,
                'division'      => 'A',
            ]
        );

        $class3IT = ClassModel::firstOrCreate(
            ['class_name' => '3IT-B', 'academic_year' => '2025-26'],
            [
                'semester'      => 6,
                'year'          => 2026,
                'department_id' => $itDept?->id,
                'division'      => 'B',
            ]
        );

        // ── Subjects ─────────────────────────────────────────────────
        $subjectData = [
            ['Machine Learning', 'CS801', 8, 4],
            ['Cloud Computing', 'CS802', 8, 4],
            ['Blockchain Technology', 'CS803', 8, 3],
            ['Big Data Analytics', 'CS804', 8, 4],
            ['Cyber Security', 'CS805', 8, 3],
        ];

        $subjects = [];
        foreach ($subjectData as $sd) {
            $sub = Subject::firstOrCreate(['subject_code' => $sd[1]], [
                'subject_name'  => $sd[0],
                'department_id' => $dept?->id,
                'semester'      => $sd[2],
                'credits'       => $sd[3],
            ]);
            $subjects[] = $sub;
        }

        // ── Faculty-Class-Subject Assignments ────────────────────────
        $assignData = [
            [$class4CE->id, $subjects[0]->id, $faculty1->id],
            [$class4CE->id, $subjects[1]->id, $faculty1->id],
            [$class4CE->id, $subjects[2]->id, $faculty2->id],
            [$class4CE->id, $subjects[3]->id, $faculty2->id],
            [$class4CE->id, $subjects[4]->id, $faculty1->id],
        ];

        foreach ($assignData as $ad) {
            ClassSubjectFaculty::firstOrCreate(
                ['class_id' => $ad[0], 'subject_id' => $ad[1], 'academic_year' => '2025-26'],
                ['faculty_id' => $ad[2]]
            );
        }

        // ── Student Enrollments ──────────────────────────────────────
        foreach ($students as $idx => $studentId) {
            StudentEnrollment::firstOrCreate(
                ['student_id' => $studentId, 'class_id' => $class4CE->id, 'academic_year' => '2025-26'],
                [
                    'enrollment_number' => 'EN2025' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT),
                    'roll_number'       => '4CE0' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                    'semester'          => 8,
                    'status'            => 'active',
                    'enrolled_at'       => now()->subMonths(3),
                ]
            );
        }

        // ── Classrooms ───────────────────────────────────────────────
        $classroomData = [
            ['301', 'Main Block', 3, 60],
            ['302', 'Main Block', 3, 60],
            ['Lab-1', 'Tech Block', 1, 30],
            ['Lab-2', 'Tech Block', 1, 30],
        ];

        $classrooms = [];
        foreach ($classroomData as $cd) {
            $classrooms[] = Classroom::firstOrCreate(
                ['room_number' => $cd[0]],
                ['building' => $cd[1], 'floor' => $cd[2], 'capacity' => $cd[3]]
            );
        }

        // ── Routers ──────────────────────────────────────────────────
        $routerData = [
            ['Room 301 Router', 'AA:BB:CC:DD:EE:01', 'Near whiteboard, Room 301'],
            ['Room 302 Router', 'AA:BB:CC:DD:EE:02', 'Near entrance, Room 302'],
            ['Lab-1 Router', 'AA:BB:CC:DD:EE:11', 'Lab-1 ceiling mounted'],
            ['Lab-2 Router', 'AA:BB:CC:DD:EE:12', 'Lab-2 ceiling mounted'],
        ];

        $routers = [];
        foreach ($routerData as $rd) {
            $routers[] = Router::firstOrCreate(
                ['mac_address' => $rd[1]],
                ['router_name' => $rd[0], 'location_description' => $rd[2], 'is_active' => true]
            );
        }

        // ── Assign Routers to Classrooms ─────────────────────────────
        ClassroomRouter::firstOrCreate(['classroom_id' => $classrooms[0]->id, 'router_id' => $routers[0]->id]);
        ClassroomRouter::firstOrCreate(['classroom_id' => $classrooms[1]->id, 'router_id' => $routers[1]->id]);
        ClassroomRouter::firstOrCreate(['classroom_id' => $classrooms[2]->id, 'router_id' => $routers[2]->id]);
        ClassroomRouter::firstOrCreate(['classroom_id' => $classrooms[3]->id, 'router_id' => $routers[3]->id]);

        $this->command->info('✅ Sample data seeded successfully!');
        $this->command->info('   Faculty:  faculty@college.edu / faculty123');
        $this->command->info('   Student:  student@college.edu / student123');
        $this->command->info('   Admin:    admin@college.edu / admin123');
    }
}
