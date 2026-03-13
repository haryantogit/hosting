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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('original_price_monthly', 12, 2)->nullable()->after('price_yearly');
            $table->decimal('original_price_yearly', 12, 2)->nullable()->after('original_price_monthly');
            $table->string('discount_badge')->nullable()->after('original_price_yearly');
            $table->string('promo_text')->nullable()->after('discount_badge');
            $table->string('button_text')->default('Pilih paket')->after('promo_text');
            $table->string('terms_monthly')->nullable()->after('button_text');
            $table->string('terms_yearly')->nullable()->after('terms_monthly');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'original_price_monthly',
                'original_price_yearly',
                'discount_badge',
                'promo_text',
                'button_text',
                'terms_monthly',
                'terms_yearly'
            ]);
        });
    }
};
