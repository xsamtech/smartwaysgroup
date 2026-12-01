<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController
{
    public function index(): AnonymousResourceCollection
    {
        return PostResource::collection(Post::query()->latest('id')->paginate());
    }

    public function show(Post $record): PostResource
    {
        return new PostResource($record);
    }
}
