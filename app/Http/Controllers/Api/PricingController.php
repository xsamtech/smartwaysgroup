<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PricingResource;
use App\Models\Pricing;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PricingController
{
    public function index(): AnonymousResourceCollection
    {
        return PricingResource::collection(Pricing::query()->latest('id')->paginate());
    }

    public function show(Pricing $record): PricingResource
    {
        return new PricingResource($record);
    }
}
