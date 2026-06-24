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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('state')->nullable()->after('location');
            $table->string('city')->nullable()->after('state');
            $table->decimal('area_sqft', 12, 2)->nullable()->after('city');
            $table->decimal('construction_sqft', 12, 2)->nullable()->after('area_sqft');
            $table->string('project_type')->nullable()->after('construction_sqft');
            $table->string('construction_stage')->nullable()->after('project_type');
            $table->unsignedSmallInteger('floors')->nullable()->after('construction_stage');
            $table->string('soil_type')->nullable()->after('floors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'state',
                'city',
                'area_sqft',
                'construction_sqft',
                'project_type',
                'construction_stage',
                'floors',
                'soil_type',
            ]);
        });
    }
};
