<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    protected const array NAMES = [
        'loafers',
        'sneakers',
        'boots',
        'ankle boots',
        'sandals',
        'handbags',
        'small leather goods',
        'belts',
        'outerwear',
        'knitwear',
        'scarves',
        'gloves',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert(array_map(
            static fn (string $name): array => ['name' => $name],
            self::NAMES
        ));
    }
}
