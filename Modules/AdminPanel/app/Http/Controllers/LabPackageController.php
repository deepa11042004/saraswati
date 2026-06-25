<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\LabPackage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LabPackageController extends Controller
{
    public function index()
    {
        $packages = LabPackage::orderBy('id')->get();
        return view('adminpanel::lab-packages.index', compact('packages'));
    }

    public function edit(LabPackage $labPackage)
    {
        return view('adminpanel::lab-packages.edit', compact('labPackage'));
    }

    public function update(Request $request, LabPackage $labPackage)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'tests_raw' => 'required|string',
        ]);

        $tests = array_filter(array_map('trim', explode(',', $validated['tests_raw'])));

        $labPackage->update([
            'label' => $validated['label'],
            'price' => $validated['price'],
            'tests' => $tests,
        ]);

        return redirect()->route('admin.lab-packages.index')->with('success', 'Lab package updated successfully.');
    }

    public function destroy(LabPackage $labPackage)
    {
        $labPackage->delete();
        return redirect()->route('admin.lab-packages.index')->with('success', 'Lab package deleted successfully.');
    }

    public function create()
    {
        return view('adminpanel::lab-packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:lab_packages,code',
            'label' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'tests_raw' => 'required|string',
        ]);

        $tests = array_filter(array_map('trim', explode(',', $validated['tests_raw'])));

        LabPackage::create([
            'code' => $validated['code'],
            'label' => $validated['label'],
            'price' => $validated['price'],
            'tests' => $tests,
        ]);

        return redirect()->route('admin.lab-packages.index')->with('success', 'Lab package created successfully.');
    }
}
