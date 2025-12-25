<?php

namespace App\Packages\ActivityLog;

use Illuminate\Support\Facades\Facade;

class RollTrackerFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'rolltracker';
    }
}