<?php

namespace App\Domains\Motor\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Motor\Services\ViolationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Violation Controller — Handles motor insurance violation checks.
 *
 * Thin controller: delegates all business logic to ViolationService.
 * Extracted from NewProcessController as part of Phase 4 DDD refactoring.
 */
class ViolationController extends Controller
{
    public function __construct(
        private readonly ViolationService $violationService,
    ) {}

    /**
     * Save OTP code for violation check.
     * AJAX endpoint — returns 1 (success) or 0 (failure).
     */
    public function saveOTP(Request $request): int
    {
        $request->validate([
            'checkId' => 'required|integer',
            'userOTP' => 'required|string|max:10',
        ]);

        $success = $this->violationService->saveOTP(
            $request->checkId,
            $request->userOTP
        );

        return $success ? 1 : 0;
    }

    /**
     * Get violation data and check status — AJAX.
     * Returns 'sendOTP' string, a rendered view, or 0.
     */
    public function checkStatus(Request $request): string|View|int
    {
        $request->validate(['checkId' => 'required|integer']);

        $result = $this->violationService->getDataByCheck($request->checkId);

        if ($result['status'] === 'sendOTP') {
            return 'sendOTP';
        }

        if ($result['status'] === 'processed') {
            return view('frontend.newModelDataFromDb', [
                'ViolationInfo' => $result['data'],
            ]);
        }

        return 0;
    }

    /**
     * Fetch violation data from external API — AJAX.
     */
    public function fetchData(Request $request): JsonResponse
    {
        $request->validate([
            'violatorID' => 'required|string|max:20',
            'violationNumber' => 'required|string|max:50',
            'violationDate' => 'required|string|max:20',
        ]);

        $result = $this->violationService->fetchViolationData(
            $request->violatorID,
            $request->violationNumber,
            $request->violationDate
        );

        return response()->json($result);
    }
}
