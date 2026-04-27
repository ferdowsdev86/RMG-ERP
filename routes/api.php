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
Route::get('get-users', [TestXYZController::class, 'getUser']);
Route::get('get-in-attendance', [TestXYZController::class, 'getAttendance']);

// permission user
Route::get('get-user-permission/{associate_id}', 'Api\AuthController@permission');
Route::get('login', 'Api\AuthController@login');
// Api Route for Mobile App
Route::post('login', 'Api\AuthController@login');
Route::middleware(['auth:api'])->group(function () {
Route::get('users', 'Api\AuthController@index');
    Route::post('password-reset', 'Api\AuthController@passwordReset');
    Route::get('profile', 'Api\AuthController@profile');
    Route::get('notification', 'Api\AppNotificationController@index');
    Route::post('notification-read', 'Api\AppNotificationController@read');
    Route::get('approvals/{user_agent}', 'Merch\ApprovalSectionController@index');
    Route::get('approvals/{user_agent}/{approval_name}', 'Merch\ApprovalSectionController@index');
    Route::get('order_costing_approval/{approval_id}', 'Api\ApprovalController@orderCosting');
    Route::get('pi_tt_payment_approval/{approval_id}', 'Api\ApprovalController@pittPayment');
    Route::get('tt_rtgs_bill_approval/{approval_id}', 'Api\ApprovalController@ttrtgsBill');
    Route::get('leave_approval/{approval_id}', 'Api\ApprovalController@leave');
    Route::post('update_approval_status', 'Api\ApprovalController@updateStatus');
    Route::patch('update_approval_status/{id}', 'BillTracking\BillApprovalController@billRecieve');
    Route::get('internal-job-order', 'Api\PMSController@internalJobOrder');
    Route::get('internal-job-order/{id}', 'Api\PMSController@IJOEdit');
    Route::post('internal-job-order-update', 'Api\PMSController@IJOUpdate');
    Route::get('line-change', 'Api\HRController@lineChange');
    Route::get('line-change-data', 'Api\HRController@lineChangeData');
    Route::post('line-change-update', 'Api\HRController@lineChangeUpdate');
    Route::get('floor-attendance', 'Api\HRController@floorAttendance');
    Route::get('complain', 'Api\HRController@complain');
    Route::get('announcements', 'Api\HRController@announcements');
    Route::get('menus', 'Api\HRController@menus');
    Route::post('complain', 'Api\HRController@complainSubmit');
    Route::post('complain-satisfied', 'Hr\Operation\ComplainController@complainSatisfied');
    Route::get('comments/{complainId}', 'Api\HRController@commentList');
    Route::post('comments', 'Api\HRController@comments');
    Route::post('attendance', 'Api\HRController@attendance');
    Route::get('complain-list', 'Api\HRController@complainList');
    Route::get('update-complain-status/{complainId}/{status}', 'Api\HRController@updateComplainStatus');
    Route::get('fetchUser/{deptId}', 'Api\HRController@fetchUser');
    Route::get('floor-attendance-data', 'ProductionTracking\DailyProductionStatusController@floorAttReport');
    Route::get('floorByUnit/{id}', 'Api\HRController@floorByUnit');
    Route::get('leave-application', 'Api\HRController@leaveApplication');
    Route::post('leave-application', 'Api\HRController@leaveApplicationSave');
    Route::get('leave-check/{leaveType}', 'Api\HRController@leaveCheck');
    Route::post('leave-length-check', 'Api\HRController@leaveLengthCheck');
    Route::get('production-dashboard', 'Api\ProductionDashboardController@index');
    Route::get('production-dashboard-weekly-data', 'Production\DashboardController@weeklyTargetDataApp');
    Route::get('production-dashboard-buyer-wise-data', 'Production\DashboardController@index');
    Route::get('production-dashboard-buyer-wise-monthly-data', 'Production\DashboardController@productionMonthWiseBuyerProductionData');
    Route::get('shipment-date-wise-buyer-production-data', 'Production\DashboardController@shipmentDateWiseBuyerProductionData');
    Route::get('production-month-wise-weekly-data', 'Production\DashboardController@productionMonthWiseWeeklyData');
    Route::post('hourly-production-status', 'ProductionTracking\HourlyProductionStatusController@getHourlyProductionData');
    Route::get('date-wise-floors', 'Api\ProductionDashboardController@dateWiseFloors');
    Route::get('line-by-unit', 'Api\ProductionDashboardController@lineByUnit');
    Route::get('line-by-floor', 'Api\ProductionDashboardController@lineByFloor');
    Route::get('hourly-production-report', 'Api\ProductionDashboardController@reportUnit');
    Route::get('store-requisition-approval-data', 'StoreInventory\RequisitionController@approvalListData');
    Route::get('store-requisition-review', 'StoreInventory\RequisitionController@requisitionReview');
    Route::post('store-requisition-review', 'StoreInventory\RequisitionController@requisitionUpdate');
});

Route::get('todolist', 'Api\TodolistController@index');
Route::post('todolist', 'Api\TodolistController@store');
Route::put('/todolist/{id}', 'Api\TodolistController@update');
Route::delete('/todolist/{id}', 'Api\TodolistController@destroy');


Route::middleware(['auth:api'])->group(function () {
    Route::get('/pendingleaves', 'Api\LeaveController@getPendingLeaves');
    Route::post('/leavesapprove/{id}', 'Api\LeaveController@leavesapprove');
    Route::post('/leavereject/{id}', 'Api\LeaveController@leavereject');
});



Route::middleware(['auth:api'])->group(function () {
    Route::get('/ttrtgsbillapprovebyapp', 'Api\TtRtgsBillApproveController@showawatingttrtgsbillapprove');
    Route::post('/ttrtgsbillapprovebyappupdate', 'Merch\PITTPaymentApprovalController@changeApproveStatus');
    // Route::post('/ttrtgsbillapprovebyappupdate/{id}', 'Api\TtRtgsBillApproveController@updateawatingttrtgsbillapprove');
    // Route::post('/ttrtgsbillapprovebyappreject/{id}', 'Api\TtRtgsBillApproveController@rejectawatingttrtgsbillapprove');
});

 
// use App\Http\Controllers\Api\AuthController;

// Route::post('/login', [AuthController::class, 'login']);

// use App\Http\Controllers\Api\TodolistController;

// Route::post('/login', [TodolistController::class, 'login']);


