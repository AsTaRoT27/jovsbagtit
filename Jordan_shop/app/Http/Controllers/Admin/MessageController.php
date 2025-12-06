<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Show all messages
    public function index()
    {
        $messages = Message::latest()->get();

        // Optionally, mark unread messages as read
        Message::where('is_read', 0)->update(['is_read' => 1]);

        return view('admin.messages.index', compact('messages'));
    }

    // Show a single message
    public function show($id)
    {
        $message = Message::findOrFail($id);

        // Mark as read if not already
        if (!$message->is_read) {
            $message->is_read = 1;
            $message->save();
        }

        return view('admin.messages.show', compact('message'));
    }

    // Delete a message
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages.index')
                         ->with('success', 'Message deleted successfully.');
    }
}
