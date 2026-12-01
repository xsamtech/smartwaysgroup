<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;

/** @mixin Category */
class CategoryResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_name' => $this->translatedText('category_name'),
            'category_description' => $this->translatedText('category_description'),
            'icon' => $this->icon,
            'color' => $this->color,
            'for_type' => $this->for_type,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
