<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    /**
     * List contact submissions (unread first).
     */
    public function index()
    {
        $messages = ContactMessage::inbox()->paginate(15);
        $unread   = ContactMessage::where('is_read', false)->count();

        return view('admin.messages', [
            'messages' => $messages,
            'unread'   => $unread,
        ]);
    }

    /**
     * Toggle the read flag on a message.
     */
    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back();
    }

    /**
     * Delete a message.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', 'Message deleted.');
    }
}
