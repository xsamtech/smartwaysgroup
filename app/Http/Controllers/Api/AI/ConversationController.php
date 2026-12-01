<?php

namespace App\Http\Controllers\Api\AI;

use App\Http\Resources\AI\ConversationResource;
use App\Models\AI\Conversation;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ConversationController
{
    public function index(): AnonymousResourceCollection
    {
        return ConversationResource::collection(Conversation::query()->latest('id')->paginate());
    }

    public function show(Conversation $record): ConversationResource
    {
        return new ConversationResource($record);
    }
}
