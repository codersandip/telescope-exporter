<?php

use Illuminate\Support\Facades\Route;
use Codersandip\TelescopeExporter\Http\Controllers\TelescopeExportController;

Route::get('/export', [TelescopeExportController::class, 'index'])
    ->name('telescope.export.index');

Route::get('/export/resolve', [TelescopeExportController::class, 'resolve'])
    ->name('telescope.export.resolve');

Route::get('/export/{uuid}', [TelescopeExportController::class, 'show'])
    ->name('telescope.export');

Route::get('/export/{uuid}/json', [TelescopeExportController::class, 'json'])
    ->name('telescope.export.json');

Route::get('/export/{uuid}/download/curl', [TelescopeExportController::class, 'downloadCurl'])
    ->name('telescope.export.download.curl');

Route::get('/export/{uuid}/download/postman', [TelescopeExportController::class, 'downloadPostman'])
    ->name('telescope.export.download.postman');
