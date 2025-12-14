<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Konfigurasi nominal iuran yang berlaku per periode
        Schema::create('membership_fees', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('amount');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['effective_from', 'effective_to']);
        });

        // Tagihan bulanan per atlet
        Schema::create('athlete_dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_id')->constrained('athletes')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->unsignedInteger('amount');
            $table->enum('status', ['lunas', 'belum_lunas'])->default('belum_lunas')->index();
            $table->timestamps();
            $table->unique(['athlete_id', 'year', 'month']);
            $table->index(['year', 'month']);
        });

        // Pembayaran terhadap tagihan
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('athlete_due_id')->constrained('athlete_dues')->cascadeOnDelete();
            $table->unsignedInteger('paid_amount');
            $table->dateTime('paid_at');
            $table->string('method')->nullable();
            $table->string('reference')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('athlete_dues');
        Schema::dropIfExists('membership_fees');
    }
};
