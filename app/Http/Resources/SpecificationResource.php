<?php

namespace App\Http\Resources;

use App\Models\Specification;
use Illuminate\Http\Request;

/** @mixin Specification */
class SpecificationResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'spec_content' => $this->translatedText('spec_content'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'product_id' => $this->product_id,
        ];
    }
}
