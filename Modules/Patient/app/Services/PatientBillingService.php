<?php

namespace Modules\Patient\Services;

use App\Models\Billing;
use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientBillingService
{
    public function getMyBillings(int $patientId, int $perPage = 15): LengthAwarePaginator
    {
        return Billing::where('patient_id', $patientId)
            ->with(['doctor'])
            ->orderBy('billing_date', 'desc')
            ->paginate($perPage);
    }

    public function getBilling(int $patientId, int $billingId): Billing
    {
        return Billing::where('id', $billingId)
            ->where('patient_id', $patientId)
            ->with(['doctor', 'appointment'])
            ->firstOrFail();
    }

    public function getSummary(int $patientId): array
    {
        $billings = Billing::where('patient_id', $patientId);
        return [
            'total_paid'     => (clone $billings)->where('status', 'paid')->sum('total'),
            'total_unpaid'   => (clone $billings)->where('status', 'unpaid')->sum('total'),
            'total_records'  => (clone $billings)->count(),
        ];
    }
}
