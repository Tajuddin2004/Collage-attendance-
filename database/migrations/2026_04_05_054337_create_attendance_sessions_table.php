<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faculty_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('classroom_id');
            $table->date('session_date');
            $table->enum('session_type', ['lecture', 'practical', 'tutorial'])->default('lecture');
            $table->text('qr_code_data')->nullable();
            $table->string('qr_image_path')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->boolean('is_active')->default(false);
            $table->dateTime('closed_at')->nullable();
            $table->unsignedInteger('total_students')->default(0);
            $table->unsignedInteger('present_count')->default(0);
            $table->timestamps();
            
            $table->index('faculty_id');
            $table->index('class_id');
            $table->index('subject_id');
            $table->index('session_date');
            $table->index('is_active');
            $table->index(['faculty_id', 'session_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
