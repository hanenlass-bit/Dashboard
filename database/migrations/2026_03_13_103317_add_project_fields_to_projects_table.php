<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('projects', 'customer')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('customer')->nullable();
            });
        }

        if (! Schema::hasColumn('projects', 'hosting_provider')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('hosting_provider')->nullable();
            });
        }

        if (! Schema::hasColumn('projects', 'hosting_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('hosting_access')->nullable();
            });
        }

        if (! Schema::hasColumn('projects', 'domain_management_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('domain_management_access')->default(false);
            });
        }

        if (! Schema::hasColumn('projects', 'hosting_management_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('hosting_management_access')->default(false);
            });
        }

        if (! Schema::hasColumn('projects', 'ftp_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('ftp_access')->default(false);
            });
        }

        if (! Schema::hasColumn('projects', 'ssh_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('ssh_access')->default(false);
            });
        }

        if (! Schema::hasColumn('projects', 'staging')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('staging')->default(false);
            });
        }

        if (! Schema::hasColumn('projects', 'analytics')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('analytics')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('projects', 'customer')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('customer');
            });
        }

        if (Schema::hasColumn('projects', 'hosting_provider')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('hosting_provider');
            });
        }

        if (Schema::hasColumn('projects', 'hosting_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('hosting_access');
            });
        }

        if (Schema::hasColumn('projects', 'domain_management_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('domain_management_access');
            });
        }

        if (Schema::hasColumn('projects', 'hosting_management_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('hosting_management_access');
            });
        }

        if (Schema::hasColumn('projects', 'ftp_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('ftp_access');
            });
        }

        if (Schema::hasColumn('projects', 'ssh_access')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('ssh_access');
            });
        }

        if (Schema::hasColumn('projects', 'staging')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('staging');
            });
        }

        if (Schema::hasColumn('projects', 'analytics')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('analytics');
            });
        }
    }
};