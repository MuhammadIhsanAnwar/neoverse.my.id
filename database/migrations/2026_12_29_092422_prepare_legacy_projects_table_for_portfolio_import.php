<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('projects') && ! Schema::hasTable('legacy_projects')) {
            Schema::rename('projects', 'legacy_projects');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('legacy_projects') && ! Schema::hasTable('projects')) {
            Schema::rename('legacy_projects', 'projects');
        }
    }
};
