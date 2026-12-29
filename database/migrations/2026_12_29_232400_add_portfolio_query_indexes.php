<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('education', function (Blueprint $table) {
            $table->index(['profile_id', 'sort_order'], 'education_profile_sort_order_index');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->index(['profile_id', 'sort_order'], 'skills_profile_sort_order_index');
        });

        Schema::table('achievements', function (Blueprint $table) {
            $table->index(['profile_id', 'sort_order'], 'achievements_profile_sort_order_index');
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->index(['profile_id', 'sort_order'], 'organizations_profile_sort_order_index');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->index(['organization_id', 'sort_order'], 'experiences_organization_sort_order_index');
        });

        Schema::table('profile_photos', function (Blueprint $table) {
            $table->index(['profile_id', 'sort_order'], 'profile_photos_profile_sort_order_index');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index('sort_order', 'projects_sort_order_index');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_sort_order_index');
        });

        Schema::table('profile_photos', function (Blueprint $table) {
            $table->dropIndex('profile_photos_profile_sort_order_index');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->dropIndex('experiences_organization_sort_order_index');
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->dropIndex('organizations_profile_sort_order_index');
        });

        Schema::table('achievements', function (Blueprint $table) {
            $table->dropIndex('achievements_profile_sort_order_index');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex('skills_profile_sort_order_index');
        });

        Schema::table('education', function (Blueprint $table) {
            $table->dropIndex('education_profile_sort_order_index');
        });
    }
};
