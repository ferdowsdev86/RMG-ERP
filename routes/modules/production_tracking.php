<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('production-tracking', 'ProductionTracking\ProductionTrackingDashboardController@dashboard')
    ->name('production-tracking.dashboard');

Route::prefix('production-tracking')->namespace('ProductionTracking')->group(function (Router $router){

    $router->resource('daily-line-target-setup', 'DailyLineTargetSetupController');
    $router->get('floors', 'DailyLineTargetSetupController@floors');
    $router->get('floor-lines', 'DailyLineTargetSetupController@floorLines');
    $router->get('orders', 'DailyLineTargetSetupController@styleOrders');
    $router->get('po', 'DailyLineTargetSetupController@orderPo');
    $router->get('colors', 'DailyLineTargetSetupController@poColors');
    $router->get('daily-line-target-list', 'DailyLineTargetSetupController@dailyLineTargetSetupList');
    $router->put('daily-line-target-setup/{id}/achieve', 'DailyLineTargetSetupController@achievement');
    $router->get('daily-line-target-achieve-history/{id}', 'DailyLineTargetSetupController@getAchieveHistory');

});
