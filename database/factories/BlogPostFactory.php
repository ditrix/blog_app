<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);
        $published = fake()->boolean(70);

        return [
            'title' => $title,
            'slug' => fake()->unique()->slug(),
            'excerpt' => fake()->paragraph(),
            'body' => fake()->paragraphs(4, true),
            'image_path' => 'blog/' . fake()->uuid() . '.jpg',
            'is_published' => $published,
            'published_at' => $published ? fake()->dateTimeBetween('-30 days', 'now') : null,
        ];
    }
}
