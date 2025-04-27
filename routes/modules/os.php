<?php

/*
|--------------------------------------------------------------------------
| OUTSIDE(OS)
|--------------------------------------------------------------------------
*/

Route::get('os', function () {
    return view('os.index');
});

Route::get('/os/{any}', function () {
    return view('os.index');
})->where('any', '.*');