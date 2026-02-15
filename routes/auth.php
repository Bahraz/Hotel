<?php

use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\EmployeeAuth;
use App\Http\Middleware\UserAuth;
use App\Http\Middleware\UserEditAuth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\reservationController;
use App\Http\Controllers\adminController;



Route::view('/employee-dashboard', 'dashboards.employee')
    ->middleware(EmployeeAuth::class)
    ->name('employee.dashboard');


Route::get('/admin',[adminController::class, 'show'])
    ->middleware(AdminAuth::class)
    ->name('dashboards.admin');

Route::get('/admin/userEdit/{id}',[adminController::class, 'userEditPage'])
    ->middleware(AdminAuth::class)
    ->name('dashboards.adminUserEdit');

Route::get('/profile', [UserProfileController::class, 'show'])
    ->middleware(UserAuth::class)
    ->name('dashboards.profile');

Route::patch('/profile/{id}', [UserProfileController::class, 'update'])
    ->middleware(UserEditAuth::class);

Route::view('/index', 'components.user-profile')
    ->middleware(UserAuth::class)
    ->name('dashboards.index');

// Route::view('/available-rooms', 'dashboards.available-rooms');
Route::get('/available-rooms',[reservationController::class, 'show']);
Route::post('/registerRoom/{id}',[reservationController::class, 'registerPage'])
    ->middleware(UserAuth::class);

Route::get('/my_reservations',[reservationController::class, 'list'])
    ->middleware(UserAuth::class)
    ->name('dashboards.myReservations');

Route::get('/employee_reservations',[reservationController::class, 'listAll'])
    ->middleware(EmployeeAuth::class)
    ->name('dashboards.employeeReservations');

Route::get('/employee_reservationsUpdate/{id}',[reservationController::class, 'employeeEditPage'])
    ->middleware(EmployeeAuth::class)
    ->name('dashboards.employeeReservationsUpdate');

Route::patch('/employee_reservationsUpdate/{id}',[reservationController::class, 'employeeUpdate'])
    ->middleware(EmployeeAuth::class);
Route::get('//employee_delete_reservation/{id}',[reservationController::class, 'deleteReservation'])
    ->middleware(EmployeeAuth::class);