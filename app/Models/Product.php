<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('product_name', 'product_description')]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'product_name',
        'product_description',
        'type',
        'quantity',
        'price',
        'currency',
        'is_shared',
        'price_reduction_start',
        'price_reduction_end',
        'reduction_rate',
        'category_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_shared' => 'boolean',
            'price_reduction_start' => 'datetime',
            'price_reduction_end' => 'datetime',
            'reduction_rate' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
