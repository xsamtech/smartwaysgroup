<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CartResource;
use App\Models\Cart;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartController
{
    public function index(): AnonymousResourceCollection
    {
        return CartResource::collection(Cart::query()->latest('id')->paginate());
    }

    public function show(Cart $record): CartResource
    {
        return new CartResource($record);
    }
}
