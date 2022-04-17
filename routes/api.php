<?php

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


Route::get('/styleDataTransfer', 'Merch\Merch_api\merchmodule@styleInfo');
Route::get('/orderDataTransfer', 'Merch\Merch_api\merchmodule@order');
Route::get('/poDataTransfer', 'Merch\Merch_api\merchmodule@po');
Route::get('/colorDataTransfer', 'Merch\Merch_api\merchmodule@color');
Route::get('/styleOpDataTransfer', 'Merch\Merch_api\merchmodule@styleOperationInfo');



Route::get('/buyerDataTransfer', 'Merch\Merch_api\merchmodule@buyer');
Route::get('/operationDataTransfer', 'Merch\Merch_api\merchmodule@operation');
Route::get('/reservationDataTransfer', 'Merch\Merch_api\merchmodule@reservation');



Route::get('/LaravelApiTest', 'Merch\Merch_api\laravelapitest@buyerinfo');
Route::get('get-employees', [TestXYZController::class, 'getEmployee']);
Route::get('get-in-attendance', [TestXYZController::class, 'getAttendance']);

