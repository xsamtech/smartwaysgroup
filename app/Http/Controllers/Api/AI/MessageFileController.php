<?php

namespace App\Http\Controllers\Api\AI;

use App\Http\Resources\AI\MessageFileResource;
use App\Models\AI\MessageFile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MessageFileController
{
    public function index(): AnonymousResourceCollection
    {
        return MessageFileResource::collection(MessageFile::query()->latest('id')->paginate());
    }

    public function show(MessageFile $record): MessageFileResource
    {
        return new MessageFileResource($record);
    }
}
