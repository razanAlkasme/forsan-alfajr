<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')
                ->constrained('mosques')
                ->cascadeOnDelete();

            $table->foreignId('season_id')
                ->constrained('seasons')
                ->cascadeOnDelete();

            $table->foreignId('knight_id')
                ->constrained('knights')
                ->cascadeOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('attended_date');
            $table->time('attended_time')->nullable();
            $table->enum('method', ['qr', 'manual'])->default('qr');

            $table->unsignedInteger('base_points')->default(0);
            $table->unsignedInteger('bonus_points')->default(0);
            $table->unsignedInteger('total_awarded_points')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['knight_id', 'attended_date']);
            $table->index(['mosque_id', 'season_id', 'attended_date']);
            $table->index(['knight_id', 'season_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
