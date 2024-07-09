<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class RoleComposer
{
    public function compose(View $view): void
    {
        $view->with('roles', Cache::remember('my-roles'.auth()->user()->id, config('cache.ttl.day'), function () {
            return auth()->user()->getRoleNames();
        }));
    } 
}