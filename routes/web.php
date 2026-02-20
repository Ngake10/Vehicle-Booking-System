<?php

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

Auth::routes();

Route::group(['middleware'=>['web','auth']], function(){
	Route::get('/', function () {
	    if(Auth::user()->user_role=="employee"){
			return view('customerHome.view');
		}
		if(Auth::user()->user_role=="admin"){
			$users['users'] = \App\users::all();
			return view('admin_landing_page',$users);
		}
		if(Auth::user()->user_role=="supervisor"){
			return view('StaffHome.view');
		}} );

	Route::get('/home', function () {
	    if(Auth::user()->user_role=="employee"){
			return view('customerHome.view');
		}
		if(Auth::user()->user_role=="admin"){
			$users['users'] = \App\users::all();
			return view('admin_landing_page',$users);
		}
		if(Auth::user()->user_role=="supervisor"){
			return view('StaffHome.view');
		}} );

});


Route::resource('users','UserController');

Route::get('users.create','UserController@index');
Route::get('users.edit','ManageUserController@edit');

Route::post('ManageUser.manageUser','ManageUserController@edit');
Route::post('ManageUser.manageUser','ManageUserController@destroy');

Route::get('AddTrip.view','AddTripController@index');
Route::post('AddTrip.view','AddTripController@store')->name('trip_request');

Route::get('ContactUs.view','ContactUsController@index');
Route::post('ContactUs.view','ContactUsController@store')->name('add_enquiery');

Route::get('ViewVehicleBookings.view','ViewVehicleBookingsController@index');
Route::get('Enqueries.view','InquiriesController@index');

Route::get('VehicleRequest.view','VehicleRequestController@index');
Route::post('VehicleRequest.view','VehicleRequestController@store')->name('vehicle_request');

Route::get('ManageVehicles.view','ManageVehiclesController@index');
Route::post('ManageVehicles.view','ManageVehiclesController@store')->name('edit_vehicle');
Route::post('ManageVehicles.view','ManageVehiclesController@destroy')->name('delete_vehicle');

Route::get('ManageTrips.view','ManageTripsController@index');
Route::post('ManageTrips.view/','ManageTripsController@store')->name('edit_trip');
Route::post('ManageTrips.view','ManageTripsController@destroy')->name('delete_trip');


Route::get('ManageDepartments.view','ManageDepartmentsController@index');
Route::post('ManageDepartments.view','ManageDepartmentsController@store')->name('departments.edit');
Route::post('ManageDepartments.view','ManageDepartmentsController@destroy')->name('departments.destroy');

Route::get('Department.view','DepartmentController@index');

Route::get('VehicleRequests.view','VehicleRequestsController@index');
Route::post('VehicleRequests.view','VehicleRequestsController@store')->name('edit_requests  ');

Route::get('ViewTripRequests.view','ViewTripRequestsController@index');
Route::post('ViewTripRequests.view','ViewTripRequestsController@store')->name('trip_response');

Route::get('ApprovedTripRequests.view','ApprovedTripRequestsController@index');
Route::get('RejectedTripRequests.view','RejectedTripRequestsController@index');
Route::get('VehicleSuggestions.view','VehicleSuggestionsController@index');

Route::get('AddDepartment.view','AddDepartmentController@index');
Route::post('AddDepartment.view','AddDepartmentController@store')->name('add_department');

Route::get('AddVehicle.view','AddVehicleController@index');
Route::post('AddVehicle.view','AddVehicleController@store')->name('add_vehicle');

Route::post('users.create','UserController@store')->name('users.store');

Route::get('ManageUser.manageUser','ManageUserController@index');
Route::post('ManageUser.manageUser','ManageUserController@store')->name('manageUser.store');

Route::get('/forgot_password', 'ForgotPassword@forgot');
Route::post('/forgot_password', 'ForgotPassword@password');

Route::get('password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ForgotPasswordController::class, 'reset'])->name('password.update');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
