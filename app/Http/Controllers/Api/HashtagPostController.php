<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\HashtagPostResource;
use App\Models\HashtagPost;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HashtagPostController
{
    public function index(): AnonymousResourceCollection
    {
        return HashtagPostResource::collection(HashtagPost::query()->latest('id')->paginate());
    }

    public function show(HashtagPost $record): HashtagPostResource
    {
        return new HashtagPostResource($record);
    }
}
