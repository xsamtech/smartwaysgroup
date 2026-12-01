<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\SpecificationResource;
use App\Models\Specification;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SpecificationController
{
    public function index(): AnonymousResourceCollection
    {
        return SpecificationResource::collection(Specification::query()->latest('id')->paginate());
    }

    public function show(Specification $record): SpecificationResource
    {
        return new SpecificationResource($record);
    }
}
