<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('unit')->default('pcs')->after('stock'); // Kolom Satuan
            $table->integer('price')->default(0)->after('unit');    // Kolom Harga Jual
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['unit', 'price']);
        });
    }
};