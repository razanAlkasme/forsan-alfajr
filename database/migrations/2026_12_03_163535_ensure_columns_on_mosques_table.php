<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::table('mosques', function (Blueprint $table) {
            if (! Schema::hasColumn('mosques', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('mosques', 'city')) {
                $table->string('city')->nullable();
            }

            if (! Schema::hasColumn('mosques', 'neighborhood')) {
                $table->string('neighborhood')->nullable();
            }

            if (! Schema::hasColumn('mosques', 'address')) {
                $table->string('address')->nullable();
            }

            if (! Schema::hasColumn('mosques', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('mosques', function (Blueprint $table) {
            foreach (['is_active', 'address', 'name'] as $column) {
                if (Schema::hasColumn('mosques', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};