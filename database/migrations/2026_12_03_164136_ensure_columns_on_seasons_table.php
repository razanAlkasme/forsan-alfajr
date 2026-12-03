<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seasons', function (Blueprint $table) {
            if (! Schema::hasColumn('seasons', 'mosque_id')) {
                $table->foreignId('mosque_id')
                    ->nullable()
                    ->constrained('mosques')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('seasons', 'title')) {
                $table->string('title')->nullable();
            }

            if (! Schema::hasColumn('seasons', 'start_date')) {
                $table->date('start_date')->nullable();
            }

            if (! Schema::hasColumn('seasons', 'end_date')) {
                $table->date('end_date')->nullable();
            }

            if (! Schema::hasColumn('seasons', 'points_per_attendance')) {
                $table->unsignedInteger('points_per_attendance')->default(10);
            }

            if (! Schema::hasColumn('seasons', 'streak_bonus_every_days')) {
                $table->unsignedInteger('streak_bonus_every_days')->default(7);
            }

            if (! Schema::hasColumn('seasons', 'streak_bonus_points')) {
                $table->unsignedInteger('streak_bonus_points')->default(25);
            }

            if (! Schema::hasColumn('seasons', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('seasons', function (Blueprint $table) {
            if (Schema::hasColumn('seasons', 'mosque_id')) {
                $table->dropConstrainedForeignId('mosque_id');
            }

            foreach (['title', 'start_date', 'end_date', 'attendance_points', 'streak_days', 'streak_bonus_points', 'is_active'] as $column) {
                if (Schema::hasColumn('seasons', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};