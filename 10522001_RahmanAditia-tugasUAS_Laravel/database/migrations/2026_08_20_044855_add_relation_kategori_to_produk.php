<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kategori_produk')
                ->nullable()
                ->after('nama_produk');
            $table->foreign('id_kategori_produk')
                ->references('id')
                ->on('kategori')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_produk']);
            $table->dropColumn('id_kategori_produk');
        });
    }
};