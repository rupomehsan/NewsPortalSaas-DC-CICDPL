<?php

use Modules\Management\NewsManagement\ReaderMessage\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('reader-messages')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:reader-message-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:reader-message-details|reader-message-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:reader-message-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:reader-message-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:reader-message-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:reader-message-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:reader-message-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:reader-message-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:reader-message-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:reader-message-delete');
    });
});
