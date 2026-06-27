<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query();
        if ($request->filled('lu')) {
            $query->where('lu', $request->boolean('lu'));
        }
        $messages = $query->latest()->paginate(15)->withQueryString();
        return view('admin.contact-messages.index', compact('messages'));
    }

    public function show(ContactMessage $contact_message)
    {
        $contact_message->markAsRead();
        return view('admin.contact-messages.show', compact('contact_message'));
    }

    public function markRead(ContactMessage $contact_message)
    {
        $contact_message->markAsRead();
        return redirect()->back()->with('success', 'Message marqué comme lu.');
    }
}
