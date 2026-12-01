<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Translatable('role_name', 'role_description')]
class Role extends Model
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    use HasTranslations;
    use SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'role_name',
        'role_description',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user')->withPivot('is_selected')->withTimestamps();
    }
}
