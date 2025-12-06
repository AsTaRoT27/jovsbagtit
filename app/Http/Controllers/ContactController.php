<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // STORE USER MESSAGE
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|min:5',
        ]);

        Message::create($request->only('name', 'email', 'message'));

        return back()->with('success', 'Your message has been sent!');
    }

    // ================================
    // ADMIN: LIST ALL MESSAGES
    // ================================
    public function index()
    {
        $messages = Message::latest()->paginate(10);

        return view('admin.messages.index', compact('messages'));
    }

    // ================================
    // ADMIN: VIEW SINGLE MESSAGE
    // ================================
    public function show($id)
    {
        $message = Message::findOrFail($id);

        return view('admin.messages.show', compact('message'));
    }

    // ================================
    // ADMIN: DELETE MESSAGE
    // ================================
    public function destroy($id)
    {
        Message::findOrFail($id)->delete();

        return back()->with('success', 'Message deleted successfully.');
    }
}
