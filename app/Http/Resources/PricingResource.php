<?php

namespace App\Http\Resources;

use App\Models\Pricing;
use Illuminate\Http\Request;

/** @mixin Pricing */
class PricingResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pricing_name' => $this->translatedText('pricing_name'),
            'pricing_cost' => $this->pricing_cost,
            'currency' => $this->currency,
            'image_url' => $this->image_url,
            'icon' => $this->icon,
            'color' => $this->color,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
