<?php

namespace App\Http\Controllers\Api\AI;

use App\Http\Resources\AI\MessageResource;
use App\Models\AI\Message;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MessageController
{
    public function index(): AnonymousResourceCollection
    {
        return MessageResource::collection(Message::query()->latest('id')->paginate());
    }

    public function show(Message $record): MessageResource
    {
        return new MessageResource($record);
    }
}
