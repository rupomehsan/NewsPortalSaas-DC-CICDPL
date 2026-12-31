<?php

use Modules\Management\NewsManagement\NewsCategory\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('news-categories')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:news-category-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:news-category-details|news-category-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:news-category-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:news-category-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:news-category-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:news-category-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:news-category-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:news-category-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:news-category-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:news-category-delete');
    });
});
