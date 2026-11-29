<?php

namespace App\Domains\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Admin\Services\AdminUtilityService;
use Illuminate\Http\RedirectResponse;

/**
 * Admin Utility Controller — Handles administrative maintenance operations.
 *
 * Thin controller: delegates to AdminUtilityService.
 * Extracted from NewProcessController as part of Phase 4 DDD refactoring.
 */
class AdminUtilityController extends Controller
{
    public function __construct(
        private readonly AdminUtilityService $adminUtility,
    ) {}

    /**
     * Delete old client sessions (visits cleanup).
     * Admin-only operation delegated to AdminUtilityService.
     */
    public function cleanupVisits(): RedirectResponse
    {
        $report = $this->adminUtility->cleanupWithReport();

        return redirect()
            ->back()
            ->with('success', $report['message']);
    }
}
