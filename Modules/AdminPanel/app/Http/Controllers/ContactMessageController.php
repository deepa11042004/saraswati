<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\ContactMessageService;

class ContactMessageController extends Controller
{
    public function __construct(private ContactMessageService $contactMessageService) {}

    public function index(Request $request)
    {
        $messages = $this->contactMessageService->list($request);
        return view('adminpanel::messages.index', compact('messages'));
    }

    public function show(ContactMessage $message)
    {
        if ($message->status === 'unread') {
            $this->contactMessageService->markAsRead($message);
        }
        return view('adminpanel::messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $status = $request->input('status');
        if ($status === 'read') {
            $this->contactMessageService->markAsRead($message);
        } else {
            $this->contactMessageService->markAsUnread($message);
        }
        return redirect()->back()->with('success', 'Message status updated.');
    }

    public function destroy(ContactMessage $message)
    {
        $this->contactMessageService->delete($message);
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully.');
    }
}
