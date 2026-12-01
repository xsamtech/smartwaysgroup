<?php

namespace App\Models\AI;

use App\Models\File;
use Database\Factories\AI\MessageFileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageFile extends Model
{
    /** @use HasFactory<MessageFileFactory> */
    use HasFactory;

    protected $table = 'ai_message_files';

    protected $fillable = [
        'ai_message_id',
        'file_id',
    ];

    public function aiMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'ai_message_id');
    }

    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class, 'file_id');
    }
}
