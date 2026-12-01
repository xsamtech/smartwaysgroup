<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\RoleResource;
use App\Models\Role;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleController
{
    public function index(): AnonymousResourceCollection
    {
        return RoleResource::collection(Role::query()->latest('id')->paginate());
    }

    public function show(Role $record): RoleResource
    {
        return new RoleResource($record);
    }
}
