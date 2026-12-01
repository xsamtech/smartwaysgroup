<?php

namespace App\Models;

use Database\Factories\PricingDescriptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('description_title', 'description_content')]
class PricingDescription extends Model
{
    /** @use HasFactory<PricingDescriptionFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'pricing_descriptions';

    protected $fillable = [
        'description_title',
        'description_content',
        'pricing_id',
    ];

    public function pricing(): BelongsTo
    {
        return $this->belongsTo(Pricing::class, 'pricing_id');
    }
}
