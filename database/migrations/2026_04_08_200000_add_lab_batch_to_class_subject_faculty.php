<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add lab_batch_id to class_subject_faculty.
     * - NULL  → lecture assignment (faculty for the whole class)
     * - SET   → lab assignment (faculty specific to a batch)
     * Also add session_type for clarity.
     */
    public function up(): void
    {
        Schema::table('class_subject_faculty', function (Blueprint $table) {
            $table->unsignedBigInteger('lab_batch_id')
                  ->nullable()
                  ->after('class_id');

            // 'lecture' | 'lab'
            $table->enum('session_type', ['lecture', 'lab'])
                  ->default('lecture')
                  ->after('lab_batch_id');

            $table->foreign('lab_batch_id')
                  ->references('id')
                  ->on('lab_batches')
                  ->onDelete('cascade');

            // Unique per class + batch + subject + year combination
            // Drop old unique if exists and add new one
        });
    }

    public function down(): void
    {
        Schema::table('class_subject_faculty', function (Blueprint $table) {
            $table->dropForeign(['lab_batch_id']);
            $table->dropColumn(['lab_batch_id', 'session_type']);
        });
    }
};
