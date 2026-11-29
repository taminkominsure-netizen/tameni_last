<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Admin Login Controller
 * 
 * Handles super admin authentication with CAPTCHA verification
 */
class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login request
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate basic fields
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
            'captcha_code' => 'required|string|max:6',
            'captcha_token' => 'required|string',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'captcha_code.required' => 'رمز التحقق مطلوب',
            'captcha_token.required' => 'رمز التحقق غير صالح',
        ]);

        // Get CAPTCHA from session
        $sessionCode = session('captcha_code');
        $sessionToken = session('captcha_token');
        $expiresAt = session('captcha_expires_at');
        
        // Get request inputs
        $captchaToken = $request->input('captcha_token');
        $captchaCode = $request->input('captcha_code');
        
        // Check if CAPTCHA exists and not expired
        if (!$sessionCode || !$sessionToken || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()
                ->withErrors(['captcha_code' => 'انتهت صلاحية رمز التحقق. يرجى تحديث الصفحة'])
                ->withInput($request->only('email', 'remember'));
        }
        
        // Check token matches
        if ($sessionToken !== $captchaToken) {
            return back()
                ->withErrors(['captcha_code' => 'رمز التحقق غير صالح'])
                ->withInput($request->only('email', 'remember'));
        }
        
        // Check code matches (case-insensitive)
        if (strtolower($sessionCode) !== strtolower($captchaCode)) {
            return back()
                ->withErrors(['captcha_code' => 'رمز التحقق غير صحيح'])
                ->withInput($request->only('email', 'remember'));
        }
        
        // Clear CAPTCHA from session after verification
        session()->forget(['captcha_code', 'captcha_token', 'captcha_expires_at']);

        // Attempt authentication
        $credentials = $request->only('email', 'password');

        if (Auth::guard('super_admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Redirect to main dashboard (home page with insurance requests)
            return redirect()->route('super_admin.dashboard');
        }

        return back()
            ->withErrors(['email' => 'بيانات الاعتماد غير صحيحة'])
            ->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('super_admin.login');
    }
}
