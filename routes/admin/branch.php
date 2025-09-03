<?php


use App\Http\Controllers\Branch\AreaController;
use App\Http\Controllers\Branch\OrganisasiController;
use App\Http\Controllers\Branch\PosController;
use App\Http\Controllers\Branch\BranchController;

/*
|--------------------------------------------------------------------------
| Approval Routes
|--------------------------------------------------------------------------
|
| Here is where you can register setting related routes for your application.
|
*/



Route::prefix('branch')->name('branch.')->group(function () {
    Route::controller(BranchController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('detail', 'detail')->name('detail');
        Route::get('get-data-area', 'getDataArea')->name('getDataArea');
        Route::get('get-data-pos', 'getDataPos')->name('getDataPos');
        Route::get('get-data', 'getData')->name('getdata');
        Route::get('get-all-data', 'getAllData')->name('getalldata');
        Route::get('get-data-employ', 'getDataEmploy')->name('getdataemploy');
    });

});
Route::prefix('area')->name('area.')->group(function () {
    Route::controller(AreaController::class)->group(function () {
        //route get index and send id Branch
        Route::get('/{id}', 'index')->name('index');
        Route::post('deleteData', 'deleteData')->name('deleteData');
        Route::post('addData', 'addData')->name('addData');
        Route::post('addPleton', 'addPleton')->name('addPleton');
        Route::post('updateData', 'updateData')->name('updateData');
    });
});

Route::prefix('pos')->name('pos.')->group(function () {
    Route::controller(PosController::class)->group(function () {
        //route get index and send id Branch
        Route::get('/{id}', 'index')->name('index');
        Route::post('deleteData', 'deleteData')->name('deleteData');
        Route::post('addData', 'addData')->name('addData');
        Route::post('updateData', 'updateData')->name('updateData');
    });
});

Route::prefix('organisasi')->name('organisasi.')->group(function () {
    Route::controller(OrganisasiController::class)->group(function () {
        //route get index and send id Branch
        Route::get('/{id}', 'index')->name('index');
        Route::post('get-data-employ', 'getDataEmploy')->name('getdataemploy');
        Route::post('getDataShift', 'getDataShift')->name('getDataShift');
        Route::post('addOrganisasi', 'addOrganisasi')->name('addOrganisasi');
        Route::post('deleteData', 'deleteData')->name('deleteData');
        Route::post('addData', 'addData')->name('addData');
        Route::post('addPleton', 'addPleton')->name('addPleton');
        Route::post('updateData', 'updateData')->name('updateData');
    });
});
