<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;

class OtpController extends Controller
{
    // =========================
    // SEND OTP
    // =========================
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Allow only admin emails
        $allowedEmails = [
            'chetranicky@gmail.com',
            'admin@localhost.com'
        ];

        if (!in_array($request->email, $allowedEmails)) {
            return response()->json([
                'message' => 'Unauthorized email'
            ], 403);
        }

        $otp = rand(100000, 999999);

        DB::table('otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // Send email
        Mail::raw("Your OTP Code is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Admin OTP Login');
        });

        return response()->json([
            'message' => 'OTP sent successfully'
        ]);
    }

    // =========================
    // VERIFY OTP + LOGIN (កែរួចរាល់)
    // =========================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        // ពិនិត្យ OTP
        $record = DB::table('otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        if (Carbon::now()->greaterThan($record->expires_at)) {
            return response()->json(['message' => 'OTP expired'], 400);
        }

        // បង្កើត ឬយក User ដោយមិនប្រើ password ទាល់តែសោះ
        $user = User::updateOrCreate(
            ['email' => $request->email],
            ['name' => 'Admin User']
        );

        // បង្កើត Sanctum Token
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => $user
        ]);
    }
}