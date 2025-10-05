<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
            'firstName' => 'required|string|max:255',
            'secondName' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:400'
        ]);

        // Send email to your Gmail
        Mail::to('codes4sam@gmail.com')->send(new ContactMail($data));

        // Return JSON response (React will handle this)
        return response()->json(['message' => 'Email sent successfully!']);
    }
}
