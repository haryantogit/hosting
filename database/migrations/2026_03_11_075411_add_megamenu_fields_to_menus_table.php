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
        Schema::table('menus', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('url');
            $table->string('description')->nullable()->after('icon');
            $table->boolean('is_megamenu')->default(false)->after('description');
            $table->string('megamenu_image')->nullable()->after('is_megamenu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['icon', 'description', 'is_megamenu', 'megamenu_image']);
        });
    }
};
