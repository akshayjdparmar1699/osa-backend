<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = \App\Models\Customer::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->numerify('##########'), // 10 digit number
            'village' => $this->faker->city(), // random village/city
            'note' => $this->faker->optional()->sentence(), // nullable
            'is_active' => $this->faker->randomElement([0, 1]), // 1 = active, 0 = inactive
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => now(),
        ];
    }
}
