<?php

namespace App\Packages\ActivityLog;

use Illuminate\Support\Facades\Facade;

class ActivityLoggerFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'activitylog';
    }
}