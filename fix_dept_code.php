<?php
// Quick script to rename COMP -> CE in departments and classes
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Fix departments
$d = DB::table('departments')->where('code','COMP')->update(['code'=>'CE']);
echo "Departments updated: $d\n";

// Fix classes
$c = DB::statement("UPDATE classes SET class_name = REPLACE(class_name, 'COMP', 'CE') WHERE class_name LIKE '%COMP%'");
echo "Classes updated\n";

// Show current state
$classes = DB::table('classes')->pluck('class_name')->toArray();
echo "Current classes: " . implode(', ', $classes) . "\n";

$depts = DB::table('departments')->pluck('code','name')->toArray();
echo "Departments:\n";
foreach($depts as $name => $code) echo "  $name -> $code\n";
