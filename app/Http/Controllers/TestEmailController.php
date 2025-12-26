<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmailController extends Controller
{
    /**
     * Test email sending functionality
     */
    public function sendTestEmail(Request $request)
    {
        $toEmail = $request->input('email', config('mail.from.address'));
        
        try {
            Mail::raw('This is a test email from your Laravel application. If you receive this, your Gmail SMTP configuration is working correctly!', function ($message) use ($toEmail) {
                $message->to($toEmail)
                        ->subject('Laravel Email Test - Gmail SMTP');
            });

            return view('test-email-result', [
                'success' => true,
                'message' => 'Test email sent successfully!',
                'email' => $toEmail,
                'note' => 'Please check your inbox (and spam folder) for the test email.'
            ]);
        } catch (\Exception $e) {
            Log::error('Email test failed: ' . $e->getMessage());
            
            return view('test-email-result', [
                'success' => false,
                'message' => 'Failed to send test email',
                'email' => $toEmail,
                'error' => $e->getMessage(),
                'hint' => 'Please check your .env file configuration and ensure you have cleared the config cache.'
            ]);
        }
    }
}

