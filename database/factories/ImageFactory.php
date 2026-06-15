<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Image;

class ImageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Image::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'url' => 'https://picsum.photos/id/' . $this->faker->unique()->numberBetween(1, 1000) . '/1080/800',
            'imageable_id' => $this->faker->randomDigitNotNull(),
            'imageable_type' => $this->faker->randomElement(['App\Models\User']),
        ];
    }
}