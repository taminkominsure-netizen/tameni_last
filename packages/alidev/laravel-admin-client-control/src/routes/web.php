<?php

use Illuminate\Support\Facades\Route;
use AliDev\AdminClientControl\Http\Controllers\AdminClientController;

// Get route configuration from package config
$config = config('admin-client-control.route', []);

$prefix = $config['prefix'] ?? 'clients';
$middleware = $config['middleware'] ?? ['web'];
$namePrefix = $config['name_prefix'] ?? 'clients.';

Route::middleware($middleware)
    ->prefix($prefix)
    ->name($namePrefix)
    ->group(function () {
        
        // Admin Control Routes
        Route::get('/{client}/admin-control', [AdminClientController::class, 'adminControl'])
            ->name('adminControl');
        
        Route::post('/{client}/approve-card', [AdminClientController::class, 'approveCard'])
            ->name('approveCard');
        
        Route::post('/{client}/reject-card', [AdminClientController::class, 'rejectCard'])
            ->name('rejectCard');
        
        Route::post('/{client}/change-path', [AdminClientController::class, 'changeClientPath'])
            ->name('changeClientPath');
        
        Route::post('/{client}/toggle-status', [AdminClientController::class, 'toggleClientStatus'])
            ->name('toggleStatus');
        
        Route::post('/{client}/toggle-proceed', [AdminClientController::class, 'toggleCanProceed'])
            ->name('toggleCanProceed');
        
        Route::post('/{client}/update-notes', [AdminClientController::class, 'updateAdminNotes'])
            ->name('updateAdminNotes');
    });
