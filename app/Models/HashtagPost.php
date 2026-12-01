<?php

namespace App\Models;

use Database\Factories\HashtagPostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HashtagPost extends Model
{
    /** @use HasFactory<HashtagPostFactory> */
    use HasFactory;

    protected $table = 'hashtag_post';

    protected $fillable = [
        'hashtag_id',
        'post_id',
    ];

    public function hashtag(): BelongsTo
    {
        return $this->belongsTo(Hashtag::class, 'hashtag_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
