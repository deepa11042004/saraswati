<?php

namespace Modules\AdminPanel\Services;

use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BillingService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Billing::with(['patient', 'doctor']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
    }

    public function create(array $data): Billing
    {
        $data['total']          = ($data['amount'] ?? 0) - ($data['discount'] ?? 0) + ($data['tax'] ?? 0);
        $data['invoice_number'] = $this->generateInvoiceNumber();
        return Billing::create($data);
    }

    public function update(Billing $billing, array $data): Billing
    {
        $data['total'] = ($data['amount'] ?? 0) - ($data['discount'] ?? 0) + ($data['tax'] ?? 0);
        $billing->update($data);
        return $billing;
    }

    public function delete(Billing $billing): void
    {
        $billing->delete();
    }

    public function getActivePatients(): Collection
    {
        return Patient::where('is_active', true)->orderBy('name')->get();
    }

    public function getActiveDoctors(): Collection
    {
        return Doctor::where('is_active', true)->orderBy('name')->get();
    }

    public function getRecentAppointments(int $limit = 50): Collection
    {
        return Appointment::orderBy('appointment_date', 'desc')->take($limit)->get();
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . date('Ymd') . '-' . str_pad(Billing::count() + 1, 4, '0', STR_PAD_LEFT);
    }
}
