<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('projects', 'project_manager')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('project_manager')->nullable()->after('developer');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('projects', 'project_manager')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('project_manager');
            });
        }
    }
};