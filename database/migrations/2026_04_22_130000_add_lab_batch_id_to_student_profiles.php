<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('lab_batch_id')->nullable()->after('class_id');
            $table->foreign('lab_batch_id')->references('id')->on('lab_batches')->nullOnDelete();
            $table->index('lab_batch_id');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropForeign(['lab_batch_id']);
            $table->dropIndex(['lab_batch_id']);
            $table->dropColumn('lab_batch_id');
        });
    }
};
