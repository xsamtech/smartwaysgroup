<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\HashtagResource;
use App\Models\Hashtag;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HashtagController
{
    public function index(): AnonymousResourceCollection
    {
        return HashtagResource::collection(Hashtag::query()->latest('id')->paginate());
    }

    public function show(Hashtag $record): HashtagResource
    {
        return new HashtagResource($record);
    }
}
