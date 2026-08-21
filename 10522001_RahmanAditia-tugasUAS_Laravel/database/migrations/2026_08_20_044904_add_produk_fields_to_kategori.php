<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kategori', function (Blueprint $table) {
            $table->string('nama_produk', 150)->nullable()->after('nama_kategori');
            $table->integer('stok')->nullable()->after('nama_produk');
            $table->integer('harga_produk')->nullable()->after('stok');
        });
    }

    public function down()
    {
        Schema::table('kategori', function (Blueprint $table) {
            $table->dropColumn(['nama_produk', 'stok', 'harga_produk']);
        });
    }
};