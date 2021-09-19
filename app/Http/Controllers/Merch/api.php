<?php
<<<<<<< HEAD
=======

>>>>>>> 65d55433a4cdb4e62338386feb6aa5a0954edae5
use App\Http\Controllers\TestXYZController;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

<<<<<<< HEAD
Route::get('get-employees', [TestXYZController::class, 'getEmployee']);
=======

Route::get('/styleDataTransfer', 'Merch\Merch_api\merchmodule@styleInfo');
Route::get('/orderDataTransfer', 'Merch\Merch_api\merchmodule@order');
Route::get('/poDataTransfer', 'Merch\Merch_api\merchmodule@po');


Route::get('get-employees', [TestXYZController::class, 'getEmployee']);

>>>>>>> 65d55433a4cdb4e62338386feb6aa5a0954edae5
