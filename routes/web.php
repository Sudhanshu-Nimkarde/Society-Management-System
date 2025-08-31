<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegistrationController::class,'register'])->name('res-register');
Route::post('store-resident', [RegistrationController::class,'storeResident'])->name('store-resident');

//Complaint
Route::get('res-complaint', [RegistrationController::class,'resComplaints'])->name('res-complaint');
Route::post('store-complaint', [RegistrationController::class,'storeComplaints'])->name('store-complaint');
Route::get('complaints', [AdminController::class, 'showComplaints'])->name('manage-complaint');
Route::get('my-complaints', [RegistrationController::class, 'myComplaints'])->name('my-complaint');
// Route::get('manage-complaints', [AdminController::class, 'manageComplaints'])->name('manage-complaints')->middleware('auth');
Route::post('change-status/{id}', [AdminController::class, 'changeStatus'])->name('change-status')->middleware('auth');

Route::get('/login', [RegistrationController::class,'login'])->name('login');
Route::get('/profile', [RegistrationController::class,'resProfile'])->name('res-profile');
Route::post('/res-auth', [RegistrationController::class,'residentAuth'])->name('res-auth');

Route::get('/admin-dash', [AdminController::class,'adminDash'])->name('admin-dash');

Route::get('/manage-res', [AdminController::class,'manageResidents'])->name('manage-res');
Route::post('/delete-res/{id}', [AdminController::class,'deleteResidents'])->name('delete-res');

Route::get('logout', [RegistrationController::class, 'logout'])->name('logout');


//Edit
Route::get('/edit-res/{id}', [AdminController::class, 'editRes'])->name('edit-res'); 
Route::put('update-res/{id}',[AdminController::class, 'updateResident'])->name('update-res');

