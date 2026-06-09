<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->integer('min_stock')->default(0)->after('stock');
            $table->integer('purchase_price')->default(0)->after('price');
            $table->string('weight')->nullable()->after('purchase_price');
            $table->string('storage_location')->nullable()->after('weight');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['min_stock', 'purchase_price', 'weight', 'storage_location']);
        });
    }
};