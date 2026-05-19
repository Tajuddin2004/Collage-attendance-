<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();

            // Link to users table (auth) — null until student signs up
            $table->unsignedBigInteger('user_id')->nullable();

            // Primary link key used before signup
            $table->string('enrollment_number', 50)->unique();

            // Personal info (admin-injected)
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('roll_number', 30);
            $table->string('phone', 15)->nullable();
            $table->date('dob')->nullable();
            $table->text('address')->nullable();
            $table->string('profile_photo')->nullable();

            // Academic info (admin sets at semester start)
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedInteger('semester');
            $table->string('academic_year', 20); // e.g. 2025-26

            // Status
            $table->enum('status', ['active', 'completed', 'dropped'])->default('active');

            $table->timestamps();

            // Indexes & FK
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
            $table->foreign('class_id')->references('id')->on('classes')->cascadeOnDelete();

            $table->index('enrollment_number');
            $table->index('user_id');
            $table->index(['class_id', 'semester', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
