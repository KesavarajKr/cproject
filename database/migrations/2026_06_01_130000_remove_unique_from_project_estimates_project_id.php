<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = collect(DB::select("SHOW INDEX FROM project_estimates WHERE Non_unique = 0"))
            ->pluck('Key_name');

        if ($indexes->contains('project_estimates_project_id_unique')) {
            Schema::table('project_estimates', function (Blueprint $table) {
                $table->dropUnique('project_estimates_project_id_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('project_estimates', function (Blueprint $table) {
            $table->unique('project_id');
        });
    }
};
