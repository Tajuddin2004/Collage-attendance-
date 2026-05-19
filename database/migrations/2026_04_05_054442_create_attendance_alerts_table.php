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
        Schema::create('attendance_alerts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subject_id');
            $table->decimal('attendance_percentage', 5, 2);
            $table->enum('alert_type', ['below_75', 'critical_below_65']);
            $table->dateTime('triggered_at')->useCurrent();
            $table->boolean('acknowledged')->default(false);
            $table->timestamps();
            
            $table->index('student_id');
            $table->index('subject_id');
            $table->index('acknowledged');
            $table->index(['student_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_alerts');
    }
};
