<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('belt_progressions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_id')->constrained('athletes')->cascadeOnDelete();
            $table->foreignId('from_belt_id')->nullable()->constrained('belts')->nullOnDelete();
            $table->foreignId('to_belt_id')->constrained('belts')->restrictOnDelete();
            $table->date('exam_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('coaches')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_id')->constrained('athletes')->cascadeOnDelete();
            $table->string('event_name');
            $table->date('event_date');
            $table->enum('medal', ['emas', 'perak', 'perunggu', 'partisipasi'])->nullable();
            $table->string('category')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['athlete_id', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('belt_progressions');
    }
};
