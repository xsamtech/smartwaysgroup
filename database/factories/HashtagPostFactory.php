<?php

namespace Database\Factories;

use App\Models\Hashtag;
use App\Models\HashtagPost;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HashtagPost> */
class HashtagPostFactory extends Factory
{
    protected $model = HashtagPost::class;

    public function definition(): array
    {
        return [
            'hashtag_id' => Hashtag::factory(),
            'post_id' => Post::factory(),
        ];
    }
}
