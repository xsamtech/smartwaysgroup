<?php

namespace App\Http\Controllers\Api\AI;

use App\Http\Resources\AI\SettingResource;
use App\Models\AI\Setting;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettingController
{
    public function index(): AnonymousResourceCollection
    {
        return SettingResource::collection(Setting::query()->latest('id')->paginate());
    }

    public function show(Setting $record): SettingResource
    {
        return new SettingResource($record);
    }
}
