<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['middleware' => 'guest'], function(){
	Route::get('/', 'HomeController@login');
});

Auth::routes();

// need to modify this routes
// Route::get('hr/payroll/promotion-jobs', 'Hr\Recruitment\BenefitController@promotionJobs');
// Route::get('hr/payroll/increment-jobs', 'Hr\Recruitment\BenefitController@incrementJobs');
Route::get('hr/payroll/earn-leave-job', 'Hr\Payroll\BenefitsCalculationController@leaveJobs');

Route::group(['middleware' => 'auth'], function(){

	Route::get('/clear-cache', 'HomeController@clear');
	Route::get('/mmr-report', 'Hr\ReportController@mmr');
	Route::get('/profile', 'Hr\Recruitment\EmployeeController@show');
	// Route::get('/profile', 'Hr\ProfileController@showProfile');

	Route::get('hr/timeattendance/shift-jobs', 'Hr\TimeAttendance\ShiftRoasterController@shiftJobs');
	Route::get('hr/leave/leave_status_jobs', 'Hr\TimeAttendance\LeaveWorkerController@maternityLeaveCheck');
	Route::get('hr/leave/leave_status_update_jobs', 'Hr\TimeAttendance\LeaveWorkerController@LeaveStatusCheckAndUpdate');
	Route::get('/search-employee-result', 'SearchController@searchEmp');
	Route::get('dashboard', 'DashboardController@index');

	Route::get('user-dashboard/conversations', 'UserDashboardController@conversations');
	Route::get('user-dashboard/send-message', 'UserDashboardController@sendMessage');
	Route::get('user-dashboard/delete-message', 'UserDashboardController@deleteMessage');

  	//user dashboard
	Route::get('dashboard', 'UserDashboardController@index')->name('user-dashboard');
	Route::post('user-dashboard/events', 'UserDashboardController@eventSettings');
	Route::get('user-dashboard/conversations', 'UserDashboardController@conversations');
	Route::get('user-dashboard/send-message', 'UserDashboardController@sendMessage');
	Route::get('user-dashboard/delete-message', 'UserDashboardController@deleteMessage');

	Route::get('/user-search', 'UserDashboardController@userSearch');
	// employee search
	Route::get('/search', 'SearchController@search');
	Route::post('/search/suggestion', 'SearchController@suggestion');
	Route::get('/employee-basic-info', 'UserDashboardController@getEmployee');

	//merchandising serarch
	Route::get('/search-merchandisisng', 'MerchandisingSearchController@search');
	Route::post('/search-merchandisisng/suggestion','MerchandisingSearchController@suggestion');

});

Route::group(['middleware' => 'auth'], function(){
	Route::get('/', 'HomeController@index');

	Route::get('user/change-password', 'Hr\Adminstrator\UserController@password');
	Route::post('user/change-password', 'Hr\Adminstrator\UserController@changePassword');

	include('modules/hr.php');
	include('modules/merchandising.php');
	include('modules/commercial.php');
	include('modules/store.php');

});

Route::get('test-check', 'TestXYZController@rfidUpdate');
Route::get('test-php-info', 'TestXYZController@phpInfoCheck');

Route::get('test-mail', 'TestController@testMail');

Route::resource('compliance-category', 'Compliance\CategoryController');
Route::resource('compliance-subCategory', 'Compliance\SubCategoryController');
Route::resource('compliance-item', 'Compliance\ItemController');
Route::resource('compliance-master', 'Compliance\MasterController');
Route::resource('compliance-report', 'Compliance\ReportController');

Route::get('compliance', 'Compliance\ComplianceController@compliance');
Route::get('complianceCategory', 'Compliance\CategoryController@complianceCategory');
Route::get('complianceSubCategory', 'Compliance\SubCategoryController@complianceSubCategory');
Route::get('complianceItem', 'Compliance\ItemController@complianceItem');
Route::get('complianceMaster', 'Compliance\MasterController@complianceMaster');
Route::get('complianceReport', 'Compliance\MasterController@complianceReport');
Route::post('complianceMasterFileUpload', 'Compliance\MasterController@fileUpload');
Route::post('complianceItemListSearch', 'Compliance\MasterController@complianceItemListSearch');

Route::post('mbmUnit', 'Compliance\MasterController@mbmUnit');
Route::post('masterData', 'Compliance\MasterController@masterData');




