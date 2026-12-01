<?php

namespace App\Models;

use App\CategoryType;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('category_name', 'category_description')]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'category_name',
        'category_description',
        'icon',
        'color',
        'for_type',
    ];

    protected function casts(): array
    {
        return ['for_type' => CategoryType::class];
    }
}
