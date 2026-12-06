<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition(): array
    {
        return [
            'isbn' => $this->faker->unique()->isbn13(),
            'nama_penulis' => $this->faker->name(),
            'title' => $this->faker->sentence(3),
            'jumlah_eksamplar' => $this->faker->numberBetween(1, 20),
        ];
    }
}   