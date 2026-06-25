<?php

namespace Modules\Doctor\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorProfileService;

class ProfileController extends Controller
{
    public function __construct(private DoctorProfileService $profileService) {}

    public function show()
    {
        $doctor = $this->profileService->getProfile(session('doctor_id'));
        return view('doctor::profile.show', compact('doctor'));
    }

    public function edit()
    {
        $doctor = $this->profileService->getProfile(session('doctor_id'));
        return view('doctor::profile.edit', compact('doctor'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'title'     => 'nullable|string|max:255',
            'bio'       => 'nullable|string',
            'phone'     => 'required|string|max:50',
            'photo'     => 'nullable|string',
            'work_days' => 'nullable|array',
            'languages' => 'nullable|string',
            'degrees'   => 'nullable|string',
            'password'  => 'nullable|string|min:8|confirmed',
        ]);

        $this->profileService->updateProfile(session('doctor_id'), $validated);
        return redirect()->route('doctor.profile.show')->with('success', 'Profile updated successfully.');
    }
}
