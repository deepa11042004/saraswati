<?php

namespace Modules\AdminPanel\Services;

use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

use \Modules\Core\Services\MediaService;

class DoctorService
{
    public function __construct(private MediaService $mediaService) {}

    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Doctor::with('department');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($dept = $request->input('department_id')) {
            $query->where('department_id', $dept);
        }

        return $query->orderBy('name')->paginate($perPage)->withQueryString();
    }

    public function getActiveDepartments(): Collection
    {
        return Department::where('is_active', true)->orderBy('name')->get();
    }

    public function create(array $data): Doctor
    {
        $photo = $data['photo'] ?? null;
        $certificates = $data['certificates'] ?? null;
        unset($data['photo'], $data['certificates']);

        $data = $this->normalizeArrayFields($data);
        $doctor = Doctor::create($data);

        // Upload Profile Photo
        if ($photo) {
            $media = $this->mediaService->storeMedia($photo, $doctor, 'profile_photos');
            $doctor->update(['photo' => $media->url]);
        }

        // Upload Certificates
        if ($certificates && is_array($certificates)) {
            foreach ($certificates as $cert) {
                $this->mediaService->storeMedia($cert, $doctor, 'certificates');
            }
        }

        return $doctor;
    }

    public function update(Doctor $doctor, array $data): Doctor
    {
        $photo = $data['photo'] ?? null;
        $certificates = $data['certificates'] ?? null;
        unset($data['photo'], $data['certificates']);

        $data = $this->normalizeArrayFields($data);
        $doctor->update($data);

        // Upload Profile Photo
        if ($photo) {
            $media = $this->mediaService->storeMedia($photo, $doctor, 'profile_photos');
            $doctor->update(['photo' => $media->url]);
        }

        // Upload Certificates
        if ($certificates && is_array($certificates)) {
            foreach ($certificates as $cert) {
                $this->mediaService->storeMedia($cert, $doctor, 'certificates');
            }
        }

        return $doctor;
    }

    public function delete(Doctor $doctor): void
    {
        $doctor->delete();
    }

    public function findWithRelations(int $id): Doctor
    {
        return Doctor::with(['department', 'schedules', 'appointments' => function ($q) {
            $q->orderBy('appointment_date', 'desc')->take(10);
        }])->findOrFail($id);
    }

    public function getSlots(Doctor $doctor, Request $request, int $perPage = 50): LengthAwarePaginator
    {
        $query = \App\Models\DoctorSlot::where('doctor_id', $doctor->id)
            ->with(['patient']);

        if ($date = $request->input('date')) {
            $query->whereDate('slot_datetime', $date);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->orderBy('slot_datetime', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    private function normalizeArrayFields(array $data): array
    {
        if (isset($data['languages']) && is_string($data['languages'])) {
            $data['languages'] = $data['languages']
                ? array_map('trim', explode(',', $data['languages']))
                : null;
        }

        if (isset($data['degrees']) && is_string($data['degrees'])) {
            $data['degrees'] = $data['degrees']
                ? array_map('trim', explode(',', $data['degrees']))
                : null;
        }

        return $data;
    }
}
