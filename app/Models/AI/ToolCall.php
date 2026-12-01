<?php

namespace App\Models\AI;

use Database\Factories\AI\ToolCallFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('arguments', 'response')]
class ToolCall extends Model
{
    /** @use HasFactory<ToolCallFactory> */
    use HasFactory;

    use HasTranslations;

    protected $table = 'ai_tool_calls';

    protected $fillable = [
        'tool_name',
        'arguments',
        'response',
        'status',
        'ai_message_id',
    ];

    public function aiMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'ai_message_id');
    }
}
