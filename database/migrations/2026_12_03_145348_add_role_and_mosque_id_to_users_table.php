<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'mosque_admin', 'volunteer'])
                ->default('volunteer')
                ->after('password');

            $table->foreignId('mosque_id')
                ->nullable()
                ->after('role')
                ->constrained('mosques')
                ->nullOnDelete();

            $table->index(['mosque_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mosque_id']);
            $table->dropIndex(['mosque_id', 'role']);
            $table->dropColumn(['role', 'mosque_id']);
        });
    }
};
