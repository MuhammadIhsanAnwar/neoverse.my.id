<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->replaceMediaPrefix('images/CV/', 'storage/portfolio/');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->replaceMediaPrefix('storage/portfolio/', 'images/CV/');
    }

    private function replaceMediaPrefix(string $from, string $to): void
    {
        foreach ([
            'profiles' => ['avatar', 'photo'],
            'profile_photos' => ['path'],
            'projects' => ['image'],
        ] as $table => $columns) {
            foreach ($columns as $column) {
                DB::table($table)
                    ->where($column, 'like', $from.'%')
                    ->update([$column => DB::raw("REPLACE({$column}, '{$from}', '{$to}')")]);
            }
        }
    }
};
