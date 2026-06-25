<?php

namespace Modules\AdminPanel\Services;

use App\Models\LabRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class LabRequestService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = LabRequest::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('package', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
    }

    public function updateStatus(LabRequest $labRequest, string $status): LabRequest
    {
        $labRequest->update(['status' => $status]);
        return $labRequest;
    }

    public function delete(LabRequest $labRequest): void
    {
        $labRequest->delete();
    }
}
