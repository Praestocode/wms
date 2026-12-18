<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'sku' => fake()->unique()->regexify('[A-Z]{3}[0-9]{6}'),
            'barcode' => fake()->boolean(80) ? fake()->unique()->ean13() : null,
            'name' => fake()->words(2, true),
            'description' => fake()->boolean(40) ? fake()->words(15, true) : null,
            'active' => fake()->boolean(90),
        ];
    }
}
