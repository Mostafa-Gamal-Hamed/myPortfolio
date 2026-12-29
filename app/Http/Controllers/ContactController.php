<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        Message::create($request->validated());

        return redirect(route('home').'#contact')->with('sent', 'Thanks! Your message has been received.');
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect(route('admin.dashboard').'#inbox')->with('success', 'Message deleted.');
    }
}
