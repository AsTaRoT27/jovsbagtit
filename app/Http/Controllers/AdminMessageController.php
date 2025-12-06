<?php

namespace App\Http\Controllers;

use App\Models\Message; // <--- IMPORTANT
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index()
    {
        // Fetch all messages
        $messages = Message::all();

        // Pass to Blade
        return view('admin.messages.index', compact('messages'));
    }
}
