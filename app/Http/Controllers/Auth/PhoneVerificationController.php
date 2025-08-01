<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OTPService;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;

class PhoneVerificationController extends Controller
{
    protected $otpService;


    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function show(Request $request)
    {
        // $user = auth()->user();
        return $request->user()->hasVerifiedPhone()
            ? redirect()->intended(Fortify::redirects('Home'))
            : view('store.auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|string|digits:6']);
// $request->user()->phone,
        if ($this->otpService->verifyOTP( $request->otp)) {
            $request->user()->markPhoneAsVerified();
            return redirect()->intended(Fortify::redirects('Home'));
        }

        return back()->withErrors(['otp' => 'كود التحقق غير صحيح']);
    }

    public function resend(Request $request)
    {
        $this->otpService->sendOTP($request->user()->phone);
        return back()->with('status', 'تم إعادة إرسال كود التحقق');
    }
}