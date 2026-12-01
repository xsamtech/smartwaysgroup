<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CustomerOrderResource;
use App\Models\CustomerOrder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerOrderController
{
    public function index(): AnonymousResourceCollection
    {
        return CustomerOrderResource::collection(CustomerOrder::query()->latest('id')->paginate());
    }

    public function show(CustomerOrder $record): CustomerOrderResource
    {
        return new CustomerOrderResource($record);
    }
}
