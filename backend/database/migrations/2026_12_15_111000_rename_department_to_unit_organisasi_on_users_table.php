<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')
            && Schema::hasColumn('users', 'department')
            && ! Schema::hasColumn('users', 'unit_organisasi')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('department', 'unit_organisasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')
            && Schema::hasColumn('users', 'unit_organisasi')
            && ! Schema::hasColumn('users', 'department')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('unit_organisasi', 'department');
            });
        }
    }
};
