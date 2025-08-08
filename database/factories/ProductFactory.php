<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\=Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>fake()->text(30),
            'description'=>fake()->text(),
            'price'=>fake()->numberBetween(500,1000),
            'code'=>str_replace(" ","",strtolower(fake()->unique()->text(10))),
            'image'=>'https://placehold.co/600x400',
        ];
    }
}
