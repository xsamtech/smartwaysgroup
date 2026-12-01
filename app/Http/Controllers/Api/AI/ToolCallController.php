<?php

namespace App\Http\Controllers\Api\AI;

use App\Http\Resources\AI\ToolCallResource;
use App\Models\AI\ToolCall;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ToolCallController
{
    public function index(): AnonymousResourceCollection
    {
        return ToolCallResource::collection(ToolCall::query()->latest('id')->paginate());
    }

    public function show(ToolCall $record): ToolCallResource
    {
        return new ToolCallResource($record);
    }
}
