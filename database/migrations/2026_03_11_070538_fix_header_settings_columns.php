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
        Schema::table('header_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('header_settings', 'address')) {
                $table->string('address')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'working_hours')) {
                $table->string('working_hours')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'quote_link')) {
                $table->string('quote_link')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'app_name')) {
                $table->string('app_name')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'logo')) {
                $table->string('logo')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'favicon')) {
                $table->string('favicon')->nullable();
            }
            if (!Schema::hasColumn('header_settings', 'instagram_url')) {
                $table->string('instagram_url')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('header_settings', function (Blueprint $table) {
            $table->dropColumn([
                'address', 
                'working_hours', 
                'quote_link', 
                'app_name', 
                'logo', 
                'favicon', 
                'instagram_url'
            ]);
        });
    }
};
