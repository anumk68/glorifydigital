<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactQuery;
use Illuminate\Support\Facades\Mail;

class ContactQueryController extends Controller
{
    public function contact(Request $request)
    {
        $validated = $request->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "required",
            "subject" => "required",
            "message" => "required",
        ]);
        $contactQuery = new ContactQuery();
        $contactQuery->name = $validated['name'];
        $contactQuery->email = $validated['email'];
        $contactQuery->phone = $validated['phone'];
        $contactQuery->subject = $validated['subject'];
        $contactQuery->message = $validated['message'];
        $contactQuery->save();

        $adminEmail = 'qidefe@fxzig.com'; 

        Mail::send('emails.contact_query', ['query' => $contactQuery], function ($mail) use ($adminEmail, $contactQuery) {
            $mail->to($adminEmail)
                ->subject('New Contact Query: ' . $contactQuery->subject);
        });

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
