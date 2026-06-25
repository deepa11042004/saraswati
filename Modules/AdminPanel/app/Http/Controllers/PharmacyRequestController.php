<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\PharmacyRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\PharmacyRequestService;

class PharmacyRequestController extends Controller
{
    public function __construct(private PharmacyRequestService $pharmacyRequestService) {}

    public function index(Request $request)
    {
        $pharmacyRequests = $this->pharmacyRequestService->list($request);
        return view('adminpanel::pharmacy-requests.index', compact('pharmacyRequests'));
    }

    public function show(PharmacyRequest $pharmacyRequest)
    {
        return view('adminpanel::pharmacy-requests.show', compact('pharmacyRequest'));
    }

    public function update(Request $request, PharmacyRequest $pharmacyRequest)
    {
        $validated = $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        $this->pharmacyRequestService->updateStatus($pharmacyRequest, $validated['status']);
        return redirect()->back()->with('success', 'Pharmacy request status updated.');
    }

    public function destroy(PharmacyRequest $pharmacyRequest)
    {
        $this->pharmacyRequestService->delete($pharmacyRequest);
        return redirect()->route('admin.pharmacy-requests.index')->with('success', 'Pharmacy request deleted.');
    }
}
