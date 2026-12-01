<?php

namespace App\Models;

use Database\Factories\PricingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('pricing_name')]
class Pricing extends Model
{
    /** @use HasFactory<PricingFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'pricings';

    protected $fillable = [
        'pricing_name',
        'pricing_cost',
        'currency',
        'image_url',
        'icon',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'pricing_cost' => 'decimal:2',
        ];
    }

    public function descriptions(): HasMany
    {
        return $this->hasMany(PricingDescription::class);
    }
}
