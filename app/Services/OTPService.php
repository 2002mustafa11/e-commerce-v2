<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;
class OTPService
{
    public function sendOTP($phoneNumber)
    {
        $otp = rand(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        $user = auth()->user();
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expiresAt,
            'phone' => $phoneNumber
        ]);

        $this->sendViaTwilio($otp, $phoneNumber);

        // Log::info("تم إرسال OTP إلى $phoneNumber - الكود: $otp");

        return true;
    }

    public function verifyOTP($otp)
    {
        $user = auth()->user();

        if (
            $user->otp_code == $otp &&
            $user->otp_expires_at > now()
        ) {
            $user->markPhoneAsVerified();

            return true;
        }

        return false;
    }
    private function sendViaTwilio($otp, $phoneNumber){
        $phoneNumber = '+20' . ltrim($phoneNumber, '0');
        // dd($phoneNumber);
        $basic = new Basic(env('VONAGE_KEY'), env('VONAGE_SECRET'));
        $client = new Client($basic);

        $response = $client->sms()->send(
            new SMS($phoneNumber,'otp',$otp)
        );
        $data = $response->current();
        if ($data->getStatus() === 0) {
            Log::info("OTP أُرسل بنجاح إلى {$data->getTo()}، الرصيد المتبقي: {$data->getRemainingBalance()}");
        } else {
            Log::error("خطأ في إرسال OTP: {$data}");
        }
    }
    // private function sendViaTwilio($otp, $phoneNumber)
    // {
    //     $sid = getenv("TWILIO_ACCOUNT_SID");
    //     $token = getenv("TWILIO_AUTH_TOKEN");
    //     $from = getenv("TWILIO_PHONE_NUMBER");

    //     $twilio = new Client($sid, $token);

    //     $twilio->messages->create(
    //         '+2'.$phoneNumber,
    //         [
    //             "from" => $from,
    //             "body" => "رمز التحقق الخاص بك هو: $otp"
    //         ]
    //     );
    // }
}
