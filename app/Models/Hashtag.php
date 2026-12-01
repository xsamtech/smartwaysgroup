<?php

namespace App\Models;

use Database\Factories\HashtagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hashtag extends Model
{
    /** @use HasFactory<HashtagFactory> */
    use HasFactory;

    protected $table = 'hashtags';

    protected $fillable = [
        'keyword',
    ];
}
