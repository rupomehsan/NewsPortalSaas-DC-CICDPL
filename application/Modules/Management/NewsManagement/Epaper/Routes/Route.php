<?php

use Modules\Management\NewsManagement\Epaper\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('epapers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:epaper-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:epaper-details|epaper-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:epaper-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:epaper-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:epaper-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:epaper-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:epaper-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:epaper-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:epaper-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:epaper-delete');
    });
});
