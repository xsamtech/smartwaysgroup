<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UserFormCatalog
{
    public function countries(): array
    {
        return $this->reference('countries', 'phone_code');
    }

    public function currencies(): array
    {
        return $this->reference('currencies', 'name');
    }

    public static function compactPhone(string $value): string
    {
        return preg_replace('/[\s().-]+/u', '', $value) ?? $value;
    }

    private function reference(string $name, string $field): array
    {
        return Cache::remember('user-form-catalog:'.$name, now()->addDay(), function () use ($name, $field): array {
            try {
                $response = Http::acceptJson()->connectTimeout(1)->timeout(2)
                    ->get('https://xsamtech.com/open-resources/json/'.$name.'.json');
                $data = $response->successful() ? $response->json() : null;

                if (is_array($data) && $data !== [] && ! array_is_list($data)
                    && collect($data)->every(fn ($entry): bool => is_array($entry) && isset($entry['code']) && array_key_exists($field, $entry))) {
                    return $data;
                }
            } catch (ConnectionException) {
                // Fall back to the bundled reference.
            }

            return json_decode(file_get_contents(public_path('assets/'.$name.'.json')), true, flags: JSON_THROW_ON_ERROR);
        });
    }
}
