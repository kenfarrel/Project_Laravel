<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    public function messages()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.messages', compact('messages'));
    }

    public function showMessage($id)
    {
        $message = ContactMessage::findOrFail($id);

        // Mark as read if not already
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.message-detail', compact('message'));
    }

    public function deleteMessage($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'Message deleted successfully.');
    }
}
