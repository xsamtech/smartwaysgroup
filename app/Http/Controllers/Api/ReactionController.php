<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ReactionResource;
use App\Models\Reaction;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReactionController
{
    public function index(): AnonymousResourceCollection
    {
        return ReactionResource::collection(Reaction::query()->latest('id')->paginate());
    }

    public function show(Reaction $record): ReactionResource
    {
        return new ReactionResource($record);
    }
}
