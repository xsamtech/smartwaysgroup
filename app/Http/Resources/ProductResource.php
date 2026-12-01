<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;

/** @mixin Product */
class ProductResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_name' => $this->translatedText('product_name'),
            'product_description' => $this->translatedText('product_description'),
            'type' => $this->type,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'currency' => $this->currency,
            'is_shared' => $this->is_shared,
            'price_reduction_start' => $this->price_reduction_start,
            'price_reduction_end' => $this->price_reduction_end,
            'reduction_rate' => $this->reduction_rate,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'category_id' => $this->category_id,
            'user_id' => $this->user_id,
        ];
    }
}
