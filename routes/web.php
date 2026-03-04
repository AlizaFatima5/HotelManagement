<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

// -----------------------
// Public / general routes
// -----------------------
// Route::view('/dream-room', 'dreamroom')->name('dream-room');

route::get('/dream',function(){
    return view('home.dreamroom');
});
Route::get('/', [AdminController::class, 'home']);
Route::get('/myhome', [AdminController::class, 'index'])->name('myhome');

Route::get('/create-room', [AdminController::class, 'createroom'])->name('create-room');
Route::post('/add-room', [AdminController::class, 'addroom'])->name('add-room');
Route::get('/view-room', [AdminController::class, 'viewRoom'])->name('view-room');
Route::get('/del/{id}', [AdminController::class, 'delete'])->name('del');
Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('edit');
Route::post('/updatee/{id}', [AdminController::class, 'update'])->name('updatee');

Route::middleware('auth')->group(function () {

Route::get('room-details/{id}', [HomeController::class, 'roomdetails'])->name('room-details');
Route::post('room-booking/{id}', [HomeController::class, 'roomBooking'])->name('room-booking');
});
Route::post('contact', [HomeController::class, 'contact']);

// -----------------------
// Admin-only routes
// -----------------------
Route::middleware(['admin'])->group(function () {

    Route::get('bookings', [AdminController::class, 'bookings']);
    Route::get('delete_booking/{id}', [AdminController::class, 'deletebooking']);
    Route::get('approve_book/{id}', [AdminController::class, 'approve']);
    Route::get('reject_book/{id}', [AdminController::class, 'reject']);

    Route::get('/mygallery', [AdminController::class, 'gallery']);
    Route::post('upload_gallery', [AdminController::class, 'upload_gallery']);
    Route::get('image_delete/{id}', [AdminController::class, 'image_delete']);

    Route::get('message', [AdminController::class, 'message']);
    Route::get('send_email/{id}', [AdminController::class, 'send_email']);
    Route::post('mail/{id}', [AdminController::class, 'mail']);
});

route::get('readyroom',[HomeController::class,'readyroom']);
route::get('dream',[HomeController::class,'dream']);

route::get('create_amenities',[AdminController::class,'create_amenities']);
route::post('add_amenity',[AdminController::class,'add_amenity'])->name('add_amenity');
route::get('view_amenities',[AdminController::class,'view_amenities']);
// route::get('book',[HomeController::class,'dreambook']);
Route::get('book/{id}', [HomeController::class, 'dreambook']);


Route::get('/add-expense', [AdminController::class, 'addExpense'])->name('addexpense');
Route::post('/store-expense', [AdminController::class, 'storeExpense'])->name('storeexpense');
Route::get('/all-expenses', [AdminController::class, 'allExpenses'])->name('all.expenses');
Route::get('/monthly-report', [AdminController::class, 'monthlyReport'])->name('monthly.report');
route::get('available_room',[HomeController::class,'available_room']);
Route::post('/room/{room}/save-amenities', [HomeController::class, 'saveAmenities'])->name('room.saveAmenities');


// Route::post('/room/{room}/save-amenities', [HomeController::class, 'saveAmenities'])->name('room.saveAmenities');


Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
// Route::get('/user/profile', [HomeController::class, 'userProfile'])->name('profile.show')->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [HomeController::class, 'userProfile'])->name('profile.show');
});

// Route::get('/booking/{booking}/invoice', [HomeController::class, 'generateInvoice'])
    // ->name('booking.invoice');
    // Route::get('/booking/{booking}/invoice', [HomeController::class, 'generateInvoice'])
    // ->name('booking.invoice');

Route::get('/booking/{id}/invoice', [HomeController::class, 'generateInvoice'])->name('booking.invoice');

// Route::get('/download-monthly-report', [AdminController::class, 'downloadMonthlyReport'])->name('download.monthly.report');
// Route::get('/monthly-report', [AdminController::class, 'monthlyReport'])->name('monthly.report');
// Route::get('/monthly-report/download', [ReportController::class, 'download'])->name('monthly.report.download');
// Route::get('/monthly-report/download', [ReportController::class, 'download'])
    // ->name('monthly.report.download');



    Route::get('/expenses/edit/{id}', [AdminController::class, 'editExpense'])->name('editexpense');
Route::post('/expenses/update/{id}', [AdminController::class, 'updateExpense'])->name('updateexpense');

// Delete expense
Route::get('/expenses/delete/{id}', [AdminController::class, 'deleteExpense'])->name('deleteexpense');