<?php

namespace App\Models\AI;

use Database\Factories\AI\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $table = 'ai_settings';

    protected $fillable = [
        'provider',
        'model',
        'temperature',
        'max_tokens',
        'stream',
        'enabled',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'decimal:2',
            'stream' => 'boolean',
            'enabled' => 'boolean',
        ];
    }
}
