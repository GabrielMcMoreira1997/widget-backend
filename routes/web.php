<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Widget;
use App\Http\Controllers\Widget\AuthController;
use App\Http\Controllers\Widget\ConfigController;
use App\Http\Controllers\Widget\SubmissionController;

Route::middleware('auth:sanctum')->prefix('admin/v1')->group(function () {
    Route::resource('widgets', Admin\WidgetController::class)->except(['destroy']);
    Route::post('widgets/{widget}/publish', [Admin\WidgetController::class, 'publish'])->name('admin.widgets.publish');
    Route::resource('integrations', Admin\IntegrationController::class);
    Route::resource('kb-categories', Admin\KnowledgeBaseController::class);
    Route::resource('kb-articles', Admin\KnowledgeBaseController::class);
});

Route::prefix('/api/v1/widget')->group(function () {
    Route::get('auth', [Widget\AuthController::class, 'authenticate'])->name('widget.auth');
    Route::get('config', [Widget\ConfigController::class, 'getPublishedConfig'])->name('widget.config');
    Route::post('submit', [Widget\SubmissionController::class, 'store'])->name('widget.submit');
    Route::get('kb/search', [Widget\ConfigController::class, 'searchKnowledgeBase'])->name('widget.kb.search');
});
