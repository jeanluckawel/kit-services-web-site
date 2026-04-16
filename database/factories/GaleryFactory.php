<?php

namespace Database\Factories;

use App\Models\Galery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class GaleryFactory extends Factory
{
    protected $model = Galery::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'picture' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
