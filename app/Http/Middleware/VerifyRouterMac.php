<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class VerifyRouterMac
{
    /**
     * Verify that the student's router MAC address matches the classroom
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only verify for attendance marking requests
        if (!$request->is('api/student/attendance/mark')) {
            return $next($request);
        }

        $routerMac = $request->input('router_mac_address');
        $classroomId = $request->input('classroom_id');

        if (!$routerMac) {
            return response()->json([
                'success' => false,
                'message' => 'Router MAC address is required'
            ], 400);
        }

        if (!$classroomId) {
            return response()->json([
                'success' => false,
                'message' => 'Classroom ID is required'
            ], 400);
        }

        // Verify MAC address exists and is active
        $router = DB::table('routers')
            ->where('mac_address', $routerMac)
            ->where('is_active', true)
            ->first();

        if (!$router) {
            // Log failed attempt
            DB::table('audit_logs')->insert([
                'user_id' => auth()->id(),
                'action' => 'attendance_mark_failed',
                'table_name' => 'attendance_records',
                'old_values' => json_encode(['reason' => 'Invalid or inactive router MAC']),
                'new_values' => json_encode([
                    'router_mac' => $routerMac,
                    'classroom_id' => $classroomId
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid router. You must be in the classroom to mark attendance.'
            ], 403);
        }

        // Verify router is assigned to the classroom
        $isAssigned = DB::table('classroom_routers')
            ->where('classroom_id', $classroomId)
            ->where('router_id', $router->id)
            ->exists();

        if (!$isAssigned) {
            // Log failed attempt
            DB::table('audit_logs')->insert([
                'user_id' => auth()->id(),
                'action' => 'attendance_mark_failed',
                'table_name' => 'attendance_records',
                'old_values' => json_encode(['reason' => 'Router not assigned to classroom']),
                'new_values' => json_encode([
                    'router_mac' => $routerMac,
                    'router_id' => $router->id,
                    'classroom_id' => $classroomId
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'You are not in the correct classroom. Please ensure you are connected to the classroom WiFi.'
            ], 403);
        }

        // Verification passed, attach router info to request
        $request->merge(['verified_router' => $router]);

        return $next($request);
    }
}

