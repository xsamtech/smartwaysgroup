<?php

namespace App\Http\Resources\AI;

use App\Models\AI\MessageFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin MessageFile */
class MessageFileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'ai_message_id' => $this->ai_message_id,
            'file_id' => $this->file_id,
        ];
    }
}
