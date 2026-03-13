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
        Schema::table('popup_banners', function (Blueprint $table) {
            if (!Schema::hasColumn('popup_banners', 'display_frequency')) {
                $table->string('display_frequency')->default('once_per_session')->comment('always, once_per_session, timed');
            }
            if (!Schema::hasColumn('popup_banners', 'display_interval_minutes')) {
                $table->integer('display_interval_minutes')->nullable()->default(10);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('popup_banners', function (Blueprint $table) {
            $table->dropColumn(['display_frequency', 'display_interval_minutes']);
        });
    }
};
