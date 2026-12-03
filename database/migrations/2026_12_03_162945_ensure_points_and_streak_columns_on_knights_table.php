<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
public function up(): void
    {
        Schema::table('knights', function (Blueprint $table) {
            if (! Schema::hasColumn('knights', 'mosque_id')) {
                $table->foreignId('mosque_id')
                    ->nullable()
                    ->constrained('mosques')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('knights', 'full_name')) {
                $table->string('full_name')->nullable();
            }

            if (! Schema::hasColumn('knights', 'age')) {
                $table->unsignedTinyInteger('age')->nullable();
            }

            if (! Schema::hasColumn('knights', 'guardian_phone')) {
                $table->string('guardian_phone')->nullable();
            }

            if (! Schema::hasColumn('knights', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique();
            }

            if (! Schema::hasColumn('knights', 'total_points')) {
                $table->unsignedInteger('total_points')->default(0);
            }

            if (! Schema::hasColumn('knights', 'current_streak')) {
                $table->unsignedInteger('current_streak')->default(0);
            }

            if (! Schema::hasColumn('knights', 'max_streak')) {
                $table->unsignedInteger('max_streak')->default(0);
            }

            if (! Schema::hasColumn('knights', 'last_attended_date')) {
                $table->date('last_attended_date')->nullable();
            }

            if (! Schema::hasColumn('knights', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }


    public function down(): void
    {
        Schema::table('knights', function (Blueprint $table) {
            foreach (['total_points', 'current_streak', 'max_streak', 'last_attended_date', 'is_active'] as $column) {
                if (Schema::hasColumn('knights', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};