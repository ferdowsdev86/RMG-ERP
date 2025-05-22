<?php

namespace App\Packages\PoClosing;

use Illuminate\Support\Facades\Facade;

class PoClosingFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'poclosing';
    }
}