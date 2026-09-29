<?php

use Illuminate\Support\Facades\Route;
use Codersandip\TelescopeExporter\Http\Controllers\TelescopeExportController;

Route::get('/', [TelescopeExportController::class, 'index'])
    ->name('telescope.export.index');

Route::get('/resolve', [TelescopeExportController::class, 'resolve'])
    ->name('telescope.export.resolve');

Route::get('/{uuid}', [TelescopeExportController::class, 'show'])
    ->name('telescope.export');

Route::get('/{uuid}/json', [TelescopeExportController::class, 'json'])
    ->name('telescope.export.json');

Route::get('/{uuid}/download/curl', [TelescopeExportController::class, 'downloadCurl'])
    ->name('telescope.export.download.curl');

Route::get('/{uuid}/download/postman', [TelescopeExportController::class, 'downloadPostman'])
    ->name('telescope.export.download.postman');
