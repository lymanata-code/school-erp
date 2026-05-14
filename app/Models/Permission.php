<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = ['module', 'name', 'action', 'guard_name', 'description'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'permission_role')->withTimestamps();
    }

    /**
     * Permission title used by the manual PermissionMiddleware /
     * Gate::define() bridge. Composed of "{module}.{action}".
     */
    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->module.'.'.$this->action,
        );
    }
}
