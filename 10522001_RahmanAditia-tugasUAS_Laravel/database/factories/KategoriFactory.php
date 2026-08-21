<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kategori' => fake()->randomElement([
                'Sepatu', 'Baju', 'Celana', 'Tas',
                'Elektronik', 'Aksesoris', 'Jam Tangan',
                'Kosmetik', 'Olahraga', 'Buku'
            ]),
            'nama_produk'   => fake()->word(),
            'stok'          => fake()->randomNumber(2),
            'harga_produk'  => fake()->numberBetween(10000, 100000),
        ];
    }
}