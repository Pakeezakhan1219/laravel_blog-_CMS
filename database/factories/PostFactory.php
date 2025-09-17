<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    // create fake image in public/images
    $fileName = fake()->image(
        public_path('images'), // save location
        640,                   // width
        480,                   // height
        'nature',              // category
        false                  // return filename only
    );

    return [
        'user_id'    => User::factory(),
        'title'      => fake()->sentence(),
        'post_image' => 'images/' . $fileName, // store relative path
        'body'       => fake()->paragraphs(3, true),
    ];
}

}
