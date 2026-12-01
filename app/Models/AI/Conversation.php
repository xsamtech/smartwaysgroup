<?php

namespace App\Models\AI;

use App\Models\User;
use Database\Factories\AI\ConversationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    /** @use HasFactory<ConversationFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'ai_conversations';

    protected $fillable = [
        'title',
        'assistant',
        'system_prompt',
        'last_message_at',
        'archived_at',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
