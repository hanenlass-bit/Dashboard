<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn('projects', 'name') &&
            ! Schema::hasColumn('projects', 'customer')
        ) {
            Schema::table('projects', function (Blueprint $table) {
                $table->renameColumn('name', 'customer');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasColumn('projects', 'customer') &&
            ! Schema::hasColumn('projects', 'name')
        ) {
            Schema::table('projects', function (Blueprint $table) {
                $table->renameColumn('customer', 'name');
            });
        }
    }
};