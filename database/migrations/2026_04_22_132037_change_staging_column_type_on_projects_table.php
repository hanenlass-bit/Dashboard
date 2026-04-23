<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE projects MODIFY staging VARCHAR(20) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE projects MODIFY staging TINYINT(1) NULL");
    }
};