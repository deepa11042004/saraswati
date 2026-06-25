<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\LabRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\LabRequestService;

class LabRequestController extends Controller
{
    public function __construct(private LabRequestService $labRequestService) {}

    public function index(Request $request)
    {
        $labRequests = $this->labRequestService->list($request);
        return view('adminpanel::lab-requests.index', compact('labRequests'));
    }

    public function show(LabRequest $labRequest)
    {
        return view('adminpanel::lab-requests.show', compact('labRequest'));
    }

    public function update(Request $request, LabRequest $labRequest)
    {
        $validated = $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        $this->labRequestService->updateStatus($labRequest, $validated['status']);
        return redirect()->back()->with('success', 'Lab request status updated.');
    }

    public function destroy(LabRequest $labRequest)
    {
        $this->labRequestService->delete($labRequest);
        return redirect()->route('admin.lab-requests.index')->with('success', 'Lab request deleted.');
    }
}
