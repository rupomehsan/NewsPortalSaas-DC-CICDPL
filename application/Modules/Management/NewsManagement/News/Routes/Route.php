<?php

use Modules\Management\NewsManagement\News\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('news')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:news-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:news-details|news-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:news-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:news-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:news-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:news-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:news-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:news-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:news-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:news-delete');
    });
});
