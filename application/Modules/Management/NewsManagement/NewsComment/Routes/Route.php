<?php

use Modules\Management\NewsManagement\NewsComment\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('news-comments')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:news-comment-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:news-comment-details|news-comment-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:news-comment-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:news-comment-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:news-comment-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:news-comment-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:news-comment-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:news-comment-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:news-comment-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:news-comment-delete');
    });
});
