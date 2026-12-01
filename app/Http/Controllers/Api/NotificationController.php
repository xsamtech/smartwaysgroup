<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController
{
    public function index(): AnonymousResourceCollection
    {
        return NotificationResource::collection(Notification::query()->latest('id')->paginate());
    }

    public function show(Notification $record): NotificationResource
    {
        return new NotificationResource($record);
    }
}
