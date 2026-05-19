<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lab batches are subdivisions of a lecture class.
     * A student in "CE Sem3 C2" has:
     *   - class_id   → Sem3 CE-C  (for all lectures)
     *   - lab_batch_id → C2       (for lab sessions only)
     */
    public function up(): void
    {
        Schema::create('lab_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');   // Parent lecture class
            $table->string('batch_name', 10);         // e.g. A1, A2, C1, C2, C3
            $table->unsignedInteger('max_students')->default(20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->unique(['class_id', 'batch_name']);         // No duplicate batch per class
            $table->index('class_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_batches');
    }
};
