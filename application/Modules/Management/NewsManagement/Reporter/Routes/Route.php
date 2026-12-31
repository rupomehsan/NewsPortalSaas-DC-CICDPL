<?php

use Modules\Management\NewsManagement\Reporter\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('reporters')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:reporter-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:reporter-details|reporter-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:reporter-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:reporter-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:reporter-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:reporter-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:reporter-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:reporter-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:reporter-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:reporter-delete');
    });
});
