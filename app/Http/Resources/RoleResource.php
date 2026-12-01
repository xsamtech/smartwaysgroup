<?php

namespace App\Http\Resources;

use App\Models\Role;
use Illuminate\Http\Request;

/** @mixin Role */
class RoleResource extends TranslatedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'role_name' => $this->translatedText('role_name'),
            'role_description' => $this->translatedText('role_description'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
