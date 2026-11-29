<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Privacy Policy Controller
 *
 * Handles the display of the privacy policy page
 *
 * @package App\Http\Controllers
 * @author Eng. BON71
 * @created 2025-11-09
 */
class PrivacyPolicyController extends Controller
{
    /**
     * Display the privacy policy page
     *
     * @return View
     */
    public function index(): View
    {
        // You can pass data to the view if needed
        $data = [
            'pageTitle' => 'Privacy Policy',
            'lastUpdated' => now()->locale('ar')->isoFormat('D MMMM YYYY'),
            'version' => '2.1',
            'companyName' => 'BCare Insurance',
            'licenseNumber' => '123456789', // Replace with actual license number
        ];

        return view('privacy-policy', $data);
    }

    /**
     * Download privacy policy as PDF (future implementation)
     *
     * @return \Illuminate\Http\Response
     */
    public function downloadPdf()
    {
        // This can be implemented using packages like:
        // - barryvdh/laravel-dompdf
        // - mpdf/mpdf
        // - spatie/browsershot

        // For now, return a simple response
        return response()->json([
            'message' => 'PDF download functionality coming soon',
            'status' => 'pending'
        ], 501); // 501 = Not Implemented
    }
}
