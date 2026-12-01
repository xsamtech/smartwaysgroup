<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

abstract class TranslatedResource extends JsonResource
{
    /**
     * @return array{fr: string|null, en: string|null}
     */
    protected function translatedText(string $attribute): array
    {
        $translations = $this->resource->getTranslations($attribute);

        return [
            'fr' => is_string($translations['fr'] ?? null) ? (string) $translations['fr'] : null,
            'en' => is_string($translations['en'] ?? null) ? (string) $translations['en'] : null,
        ];
    }
}
