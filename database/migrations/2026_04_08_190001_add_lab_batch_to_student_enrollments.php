<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_enrollments', function (Blueprint $table) {
            // Lab batch — null means student attends only lectures (no lab group yet)
            $table->unsignedBigInteger('lab_batch_id')
                  ->nullable()
                  ->after('class_id');

            $table->foreign('lab_batch_id')
                  ->references('id')
                  ->on('lab_batches')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('student_enrollments', function (Blueprint $table) {
            $table->dropForeign(['lab_batch_id']);
            $table->dropColumn('lab_batch_id');
        });
    }
};
