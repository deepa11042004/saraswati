<?php

namespace Modules\AdminPanel\Services;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
    }

    public function markAsRead(ContactMessage $message): ContactMessage
    {
        $message->update(['status' => 'read']);
        return $message;
    }

    public function markAsUnread(ContactMessage $message): ContactMessage
    {
        $message->update(['status' => 'unread']);
        return $message;
    }

    public function delete(ContactMessage $message): void
    {
        $message->delete();
    }
}
