<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'mosque_id')) {
                $table->foreignId('mosque_id')
                    ->nullable()
                    ->constrained('mosques')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('attendances', 'season_id')) {
                $table->foreignId('season_id')
                    ->nullable()
                    ->constrained('seasons')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('attendances', 'knight_id')) {
                $table->foreignId('knight_id')
                    ->nullable()
                    ->constrained('knights')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('attendances', 'recorded_by')) {
                $table->foreignId('recorded_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('attendances', 'attended_date')) {
                $table->date('attended_date')->nullable();
            }

            if (! Schema::hasColumn('attendances', 'attended_time')) {
                $table->time('attended_time')->nullable();
            }

            if (! Schema::hasColumn('attendances', 'method')) {
                $table->string('method', 32)->nullable();
            }

            if (! Schema::hasColumn('attendances', 'base_points')) {
                $table->integer('base_points')->default(0);
            }

            if (! Schema::hasColumn('attendances', 'bonus_points')) {
                $table->integer('bonus_points')->default(0);
            }

            if (! Schema::hasColumn('attendances', 'total_awarded_points')) {
                $table->integer('total_awarded_points')->default(0);
            }

            if (! Schema::hasColumn('attendances', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            foreach (['knight_id', 'season_id', 'mosque_id'] as $fk) {
                if (Schema::hasColumn('attendances', $fk)) {
                    $table->dropConstrainedForeignId($fk);
                }
            }

            foreach (['attended_date', 'points_earned', 'bonus_earned'] as $column) {
                if (Schema::hasColumn('attendances', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};