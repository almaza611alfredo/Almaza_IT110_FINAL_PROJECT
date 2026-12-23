<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Inertia\Inertia;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request)
    {
        Message::create($request->validated());

        return back()->with('success', 'Message sent! Thank you for reaching out.');
    }

    public function index()
    {
        return Inertia::render('Inbox', [
            'messages' => Message::latest()->get(),
        ]);
    }

    public function markAsRead(Message $message)
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }
}