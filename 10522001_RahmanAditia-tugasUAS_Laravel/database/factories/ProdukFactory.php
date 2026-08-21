<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_produk'        => fake()->firstName(),
            'id_kategori_produk' => Kategori::all()->random()->id,
            'stok'               => fake()->randomNumber(2),
            'harga_produk'       => fake()->numberBetween(10000, 100000),
        ];
    }
}