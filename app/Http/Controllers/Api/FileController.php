<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\FileResource;
use App\Models\File;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FileController
{
    public function index(): AnonymousResourceCollection
    {
        return FileResource::collection(File::query()->latest('id')->paginate());
    }

    public function show(File $record): FileResource
    {
        return new FileResource($record);
    }
}
