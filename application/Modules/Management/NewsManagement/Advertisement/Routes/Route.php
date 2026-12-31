<?php

use Modules\Management\NewsManagement\Advertisement\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('advertisements')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:advertisement-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:advertisement-details|advertisement-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:advertisement-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:advertisement-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:advertisement-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:advertisement-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:advertisement-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:advertisement-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:advertisement-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:advertisement-delete');
    });
});
