<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['profile_id', 'name']);
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('profile_id');
        });

        $organizations = DB::table('experiences')
            ->select('profile_id', 'organization')
            ->selectRaw('MIN(sort_order) as sort_order')
            ->selectRaw('MIN(created_at) as created_at')
            ->selectRaw('MAX(updated_at) as updated_at')
            ->groupBy('profile_id', 'organization')
            ->orderBy('profile_id')
            ->orderBy('sort_order')
            ->get();

        foreach ($organizations as $organization) {
            $organizationId = DB::table('organizations')->insertGetId([
                'profile_id' => $organization->profile_id,
                'name' => $organization->organization,
                'sort_order' => $organization->sort_order,
                'created_at' => $organization->created_at,
                'updated_at' => $organization->updated_at,
            ]);

            DB::table('experiences')
                ->where('profile_id', $organization->profile_id)
                ->where('organization', $organization->organization)
                ->update(['organization_id' => $organizationId]);
        }

        Schema::table('experiences', function (Blueprint $table) {
            $table->unsignedBigInteger('organization_id')->nullable(false)->change();
            $table->dropForeign(['profile_id']);
            $table->dropColumn(['profile_id', 'organization']);
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->unsignedBigInteger('profile_id')->nullable()->after('id');
            $table->string('organization')->nullable();
        });

        $experiences = DB::table('experiences')
            ->join('organizations', 'experiences.organization_id', '=', 'organizations.id')
            ->select('experiences.id', 'organizations.profile_id', 'organizations.name')
            ->get();

        foreach ($experiences as $experience) {
            DB::table('experiences')
                ->where('id', $experience->id)
                ->update([
                    'profile_id' => $experience->profile_id,
                    'organization' => $experience->name,
                ]);
        }

        Schema::table('experiences', function (Blueprint $table) {
            $table->unsignedBigInteger('profile_id')->nullable(false)->change();
            $table->string('organization')->nullable(false)->change();
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->foreign('profile_id')->references('id')->on('profiles')->cascadeOnDelete();
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->dropForeign(['organization_id']);
            $table->dropColumn('organization_id');
        });

        Schema::dropIfExists('organizations');
    }
};
