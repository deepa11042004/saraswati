<?php

namespace Modules\AdminPanel\Services;

use App\Models\PharmacyRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PharmacyRequestService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = PharmacyRequest::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('items', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
    }

    public function updateStatus(PharmacyRequest $pharmacyRequest, string $status): PharmacyRequest
    {
        $pharmacyRequest->update(['status' => $status]);
        return $pharmacyRequest;
    }

    public function delete(PharmacyRequest $pharmacyRequest): void
    {
        $pharmacyRequest->delete();
    }
}
