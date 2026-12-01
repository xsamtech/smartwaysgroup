<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController
{
    public function index(): AnonymousResourceCollection
    {
        return ProductResource::collection(Product::query()->latest('id')->paginate());
    }

    public function show(Product $record): ProductResource
    {
        return new ProductResource($record);
    }
}
