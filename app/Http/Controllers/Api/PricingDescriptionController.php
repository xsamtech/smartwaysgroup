<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PricingDescriptionResource;
use App\Models\PricingDescription;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PricingDescriptionController
{
    public function index(): AnonymousResourceCollection
    {
        return PricingDescriptionResource::collection(PricingDescription::query()->latest('id')->paginate());
    }

    public function show(PricingDescription $record): PricingDescriptionResource
    {
        return new PricingDescriptionResource($record);
    }
}
