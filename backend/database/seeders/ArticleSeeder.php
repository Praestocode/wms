<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    protected const int TOTAL = 60000;

    protected const int BATCH = 10000;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        for ($created = 0; $created < self::TOTAL; $created += self::BATCH) {

            $size = min(self::BATCH, self::TOTAL - $created);

            $rows = Article::factory()
                ->count($size)
                ->recycle($categories)
                ->make()
                ->map(static fn (Article $article): array => $article->getAttributes())
                ->all();

            Article::insert($rows);
        }
    }
}
