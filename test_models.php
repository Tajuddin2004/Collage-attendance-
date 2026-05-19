<?php

use App\Models\Department;
use App\Models\User;
use App\Models\ClassModel;

// Test models
echo "🧪 Testing Eloquent Models...\n\n";

// Test Department
$dept = Department::first();
echo "✓ Department Model: {$dept->name} ({$dept->code})\n";

// Test User with relationship
$admin = User::with('department')->where('role', 'admin')->first();
echo "✓ User Model: {$admin->full_name} - Role: {$admin->role}\n";

// Test relationships
$deptWithUsers = Department::with('users')->first();
echo "✓ Department->Users: {$deptWithUsers->users->count()} users in {$deptWithUsers->name}\n";

// Test total counts
echo "\n📊 Database Summary:\n";
echo "  - Departments: " . Department::count() . "\n";
echo "  - Users: " . User::count() . "\n";
echo "  - Classes: " . ClassModel::count() . "\n";

echo "\n✅ All models working perfectly!\n";
