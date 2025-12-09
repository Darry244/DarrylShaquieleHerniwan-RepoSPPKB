<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/owners/tax', [OwnerController::class, 'taxSearch'])->name('home.owners.tax');
Route::get('/transaction/pay', [TransactionController::class, 'bayarpajak'])->name('transactions.bayarpajak');
Route::post('/transaction/store', [TransactionController::class, 'store'])->name('transaction.store');

Route::middleware('isUser')->group(function() {


});


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login',
[UserController::Class, 'loginAuth'])
->name('login.auth');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');
Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::get('logout', [UserController::class, 'logout'])->name('logout');

// admin
Route::prefix('/admin')->name('admin.')->group(function() {
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('dashboard');

    //taxuser
    Route::prefix('/taxusers')->name('taxusers.')->group(function() {
        Route::get('/', [OwnerController::class, 'index'])->name('index');
        Route::get('/create', [OwnerController::class, 'create'])->name('create');
        Route::post('/store', [OwnerController::class, 'store'])->name('store');
        //{id} = parameter placeholder, mengirim data ke controller. Digunakan ketika akan mengammbil data spesifik
        Route::get('/edit/{id}', [OwnerController::class, 'edit'])->name('edit');
        //put = mengubah data
        Route::put('/update/{id}', [OwnerController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [OwnerController::class, 'destroy'])->name('delete');
    });

    //staff
    Route::prefix('/staffs')->name('staffs.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('delete/{id}', [UserController::class, 'destroy'])->name('delete');
    });
});

Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function() {
    Route::get('/dashboard', function() {
        return view('staff.dashboard');
    })->name('dashboard');

    Route::get('/data', [TransactionController::class, 'index'])->name('index');
    Route::get('/data/status', [TransactionController::class, 'dataStatus'])->name('.data.status');
    Route::get('/response/{Transaction_id}', [ResponseController::class, 'edit'])->name('.response.edit');
    Route::put('/response/{Transaction_id}', [ResponseController::class, 'update'])->name('.response');
});



