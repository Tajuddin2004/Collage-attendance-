<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_enrollments', function (Blueprint $table) {
            // Make roll_number nullable — assigned by admin later
            $table->string('roll_number', 20)->nullable()->change();

            // Make class_id nullable — student may register before being assigned to a class
            $table->unsignedBigInteger('class_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('student_enrollments', function (Blueprint $table) {
            $table->string('roll_number', 20)->nullable(false)->change();
            $table->unsignedBigInteger('class_id')->nullable(false)->change();
        });
    }
};
