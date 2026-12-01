<?php

namespace App\Models;

use Database\Factories\SpecificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('spec_content')]
class Specification extends Model
{
    /** @use HasFactory<SpecificationFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'specifications';

    protected $fillable = [
        'spec_content',
        'product_id',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
