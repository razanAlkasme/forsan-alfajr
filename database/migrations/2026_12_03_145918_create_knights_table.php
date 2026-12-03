<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')
                ->constrained('mosques')
                ->cascadeOnDelete();

            $table->string('full_name');
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('guardian_phone')->nullable();
            $table->string('qr_token', 64)->unique();

            $table->unsignedInteger('total_points')->default(0);
            $table->unsignedInteger('current_streak')->default(0);
            $table->unsignedInteger('max_streak')->default(0);
            $table->date('last_attended_date')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['mosque_id', 'is_active']);
            $table->index(['mosque_id', 'total_points']);
            $table->index('qr_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knights');
    }
};
