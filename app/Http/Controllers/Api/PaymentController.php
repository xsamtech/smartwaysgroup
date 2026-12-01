<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController
{
    public function index(): AnonymousResourceCollection
    {
        return PaymentResource::collection(Payment::query()->latest('id')->paginate());
    }

    public function show(Payment $record): PaymentResource
    {
        return new PaymentResource($record);
    }
}
