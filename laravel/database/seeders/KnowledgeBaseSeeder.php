<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des catégories prédéfinies
        $categories = [
            [
                'name' => 'Getting Started',
                'slug' => 'getting-started',
                'description' => 'Commencez votre aventure avec notre app',
                'icon' => 'rocket',
            ],
            [
                'name' => 'Features',
                'slug' => 'features',
                'description' => 'Découvrez toutes les fonctionnalités',
                'icon' => 'star',
            ],
            [
                'name' => 'Troubleshooting',
                'slug' => 'troubleshooting',
                'description' => 'Résolvez les problèmes courants',
                'icon' => 'bug',
            ],
            [
                'name' => 'FAQs',
                'slug' => 'faqs',
                'description' => 'Questions fréquemment posées',
                'icon' => 'question',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Créer des tags
        $tags = Tag::factory(10)->create();

        // Créer des articles pour chaque catégorie
        foreach (Category::all() as $category) {
            Article::factory(5)
                ->for($category)
                ->create()
                ->each(function ($article) use ($tags) {
                    // Attacher 2-4 tags aléatoires à chaque article
                    $article->tags()->attach(
                        $tags->random(rand(2, 4))->pluck('id')->toArray()
                    );
                });
        }
    }
}
