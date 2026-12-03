<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')
                ->constrained('mosques')
                ->cascadeOnDelete();

            $table->string('name');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedInteger('points_per_attendance')->default(10);
            $table->unsignedInteger('streak_bonus_points')->default(5);
            $table->unsignedTinyInteger('streak_bonus_every_days')->default(7);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['mosque_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};
