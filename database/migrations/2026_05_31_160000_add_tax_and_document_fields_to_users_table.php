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
            $table->string('aadhaar_card_number', 20)->nullable()->after('mobile_number');
            $table->string('pan_number', 20)->nullable()->after('aadhaar_card_number');
            $table->string('gst_number', 30)->nullable()->after('pan_number');
            $table->string('aadhaar_attachment')->nullable()->after('gst_number');
            $table->string('gst_attachment')->nullable()->after('aadhaar_attachment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'aadhaar_card_number',
                'pan_number',
                'gst_number',
                'aadhaar_attachment',
                'gst_attachment',
            ]);
        });
    }
};
