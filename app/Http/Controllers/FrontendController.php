<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Frontend Controller
 *
 * Handles public-facing frontend routes that were previously closures.
 * Created to enable route:cache support (closures can't be cached).
 */
class FrontendController extends Controller
{
    /**
     * Display the landing page
     *
     * @return View
     */
    public function landing(): View
    {
        return view('frontend.landing');
    }

    /**
     * Redirect old index.html to landing page
     *
     * @return RedirectResponse
     */
    public function indexRedirect(): RedirectResponse
    {
        return redirect()->route('landing');
    }

    /**
     * Display the question/FAQ page
     *
     * @return View
     */
    public function question(): View
    {
        return view('frontend.question');
    }

    /**
     * Redirect /home to admin dashboard
     *
     * @return RedirectResponse
     */
    public function home(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }
}
