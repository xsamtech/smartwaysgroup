<?php

namespace App\Http\Resources\AI;

use App\Models\AI\ToolCall;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ToolCall */
class ToolCallResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tool_name' => $this->tool_name,
            'arguments' => [
                'fr' => $this->getTranslations('arguments')['fr'] ?? null,
                'en' => $this->getTranslations('arguments')['en'] ?? null,
            ],
            'response' => [
                'fr' => $this->getTranslations('response')['fr'] ?? null,
                'en' => $this->getTranslations('response')['en'] ?? null,
            ],
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'ai_message_id' => $this->ai_message_id,
        ];
    }
}
