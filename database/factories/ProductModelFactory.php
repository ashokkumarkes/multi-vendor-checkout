<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductModel;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductModel>
 */
class ProductModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = ProductModel::class;
    public function definition(): array
    {
       return [
            'name'      => $this->faker->word(),
            'price'     => $this->faker->randomFloat(2, 100, 1000),
            'stock'     => $this->faker->numberBetween(5, 50),
            // 'vendor_id' => 2, // seller user id
        ];
    }
}
