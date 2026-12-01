<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\RoleUserResource;
use App\Models\RoleUser;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleUserController
{
    public function index(): AnonymousResourceCollection
    {
        return RoleUserResource::collection(RoleUser::query()->latest('id')->paginate());
    }

    public function show(RoleUser $record): RoleUserResource
    {
        return new RoleUserResource($record);
    }
}
