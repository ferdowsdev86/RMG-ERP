<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class PermissionComposer
{
    public function compose(View $view): void
    {
        $view->with('permissions', Cache::remember('my-permissions.'.auth()->user()->id, config('cache.ttl.day'), function() {
            return auth()->user()->getAllPermissions()->map(function ($permission) {
                return $permission->name;
            });
        }));
    }
}