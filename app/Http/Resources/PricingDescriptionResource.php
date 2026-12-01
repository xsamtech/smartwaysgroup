<?php

namespace App\Http\Resources;

use App\Models\PricingDescription;
use Illuminate\Http\Request;

/** @mixin PricingDescription */
class PricingDescriptionResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'description_title' => $this->translatedText('description_title'),
            'description_content' => $this->translatedText('description_content'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'pricing_id' => $this->pricing_id,
        ];
    }
}
