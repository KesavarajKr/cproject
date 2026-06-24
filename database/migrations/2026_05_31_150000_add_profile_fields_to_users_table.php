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
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('mobile_number');
            $table->string('company_email')->nullable()->after('company_name');
            $table->string('company_phone', 20)->nullable()->after('company_email');
            $table->string('company_address', 500)->nullable()->after('company_phone');
            $table->string('company_city')->nullable()->after('company_address');
            $table->string('company_state')->nullable()->after('company_city');
            $table->string('company_pincode', 20)->nullable()->after('company_state');
            $table->string('designation')->nullable()->after('company_pincode');
            $table->string('alternate_mobile_number', 20)->nullable()->after('designation');
            $table->unsignedTinyInteger('experience_years')->nullable()->after('alternate_mobile_number');
            $table->date('date_of_birth')->nullable()->after('experience_years');
            $table->string('personal_address', 500)->nullable()->after('date_of_birth');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_name',
                'company_email',
                'company_phone',
                'company_address',
                'company_city',
                'company_state',
                'company_pincode',
                'designation',
                'alternate_mobile_number',
                'experience_years',
                'date_of_birth',
                'personal_address',
            ]);
        });
    }
};
