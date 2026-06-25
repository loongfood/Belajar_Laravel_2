<?php
namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $rating = $this->faker->randomElement([
            5, 5, 5, 5,  // 40% bintang 5
            4, 4, 4,     // 30% bintang 4
            3, 3,        // 20% bintang 3
            1, 2,        // 10% bintang 1-2
        ]);

        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->faker->paragraph(),
        ];
    }
}
