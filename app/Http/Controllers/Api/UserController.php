<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController
{
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::query()->latest('id')->paginate());
    }

    public function show(User $record): UserResource
    {
        return new UserResource($record);
    }
}
