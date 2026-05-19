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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_name', 50);
            $table->unsignedInteger('semester');
            $table->unsignedInteger('year');
            $table->unsignedBigInteger('department_id');
            $table->string('division', 5);
            $table->string('academic_year', 10);
            $table->timestamps();
            
            $table->index('department_id');
            $table->index('semester');
            $table->index(['academic_year', 'department_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
