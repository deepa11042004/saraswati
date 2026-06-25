<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\ScheduleService;

class ScheduleController extends Controller
{
    public function __construct(private ScheduleService $scheduleService) {}

    public function index(Request $request)
    {
        $schedules = $this->scheduleService->list($request);
        $doctors   = $this->scheduleService->getActiveDoctors();
        return view('adminpanel::schedules.index', compact('schedules', 'doctors'));
    }

    public function create()
    {
        $doctors     = $this->scheduleService->getActiveDoctors();
        $departments = $this->scheduleService->getActiveDepartments();
        return view('adminpanel::schedules.create', compact('doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'department_id' => 'nullable|exists:departments,id',
            'day_of_week'   => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'service_name'  => 'nullable|string|max:255',
            'room_number'   => 'nullable|string|max:50',
            'slot_duration' => 'required|integer|min:1',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->scheduleService->create($validated);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['doctor', 'department']);
        return view('adminpanel::schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $doctors     = $this->scheduleService->getActiveDoctors();
        $departments = $this->scheduleService->getActiveDepartments();
        return view('adminpanel::schedules.edit', compact('schedule', 'doctors', 'departments'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'department_id' => 'nullable|exists:departments,id',
            'day_of_week'   => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'service_name'  => 'nullable|string|max:255',
            'room_number'   => 'nullable|string|max:50',
            'slot_duration' => 'required|integer|min:1',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->scheduleService->update($schedule, $validated);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $this->scheduleService->delete($schedule);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted successfully.');
    }
}
