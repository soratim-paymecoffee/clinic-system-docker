<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\IllInvoice;
use App\Models\Medicine;
use App\Models\MedicineInvoice;
use App\Models\Patient;
use App\Models\Room;
use App\Models\RoomInvoice;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        // A doctor's dashboard is their own schedule, not clinic finances.
        if ($role === 'doctor') {
            return view('dashboard', ['panel' => 'doctor'] + $this->doctorData());
        }

        // Receptionists run the front desk: today's flow + what's unpaid.
        // Admins get the same operational picture plus the revenue breakdown.
        return view('dashboard', [
            'panel' => $role === 'admin' ? 'admin' : 'receptionist',
        ] + $this->operationsData() + ($role === 'admin' ? $this->financeData() : []));
    }

    /**
     * Today's schedule and workload for the signed-in doctor.
     */
    private function doctorData(): array
    {
        // doctors.user_id links a staff login to a doctor record.
        $doctor = Doctor::where('user_id', Auth::id())->first();

        if (! $doctor) {
            return [
                'doctor' => null,
                'todaysAppointments' => collect(),
                'upcomingAppointments' => collect(),
                'seenToday' => 0,
                'pendingForMe' => 0,
            ];
        }

        $todays = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_at', today())
            ->orderBy('appointment_at')
            ->get();

        return [
            'doctor' => $doctor,
            'todaysAppointments' => $todays,
            'seenToday' => $todays->where('status', 'done')->count(),
            'pendingForMe' => $todays->whereIn('status', ['pending', 'confirmed'])->count(),
            'upcomingAppointments' => Appointment::with('patient')
                ->where('doctor_id', $doctor->id)
                ->whereDate('appointment_at', '>', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('appointment_at')
                ->take(8)
                ->get(),
        ];
    }

    /**
     * Front-desk operational metrics — shared by admin and receptionist.
     */
    private function operationsData(): array
    {
        $roomCounts = Room::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'totalPatients' => Patient::count(),
            'newPatientsThisMonth' => Patient::whereBetween('registered_date', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])->count(),

            'appointmentsToday' => Appointment::whereDate('appointment_at', today())->count(),
            'appointmentsPending' => Appointment::where('status', 'pending')->count(),

            'roomsOccupied' => (int) ($roomCounts['occupied'] ?? 0),
            'roomsAvailable' => (int) ($roomCounts['available'] ?? 0),

            'doctorsTotal' => Doctor::count(),

            'lowStockMedicines' => Medicine::whereColumn('stock_qty', '<=', 'low_stock_threshold')
                ->with('medicineCategory')
                ->orderBy('stock_qty')
                ->take(5)
                ->get(),

            'todaysSchedule' => Appointment::with(['patient', 'doctor.department'])
                ->whereDate('appointment_at', today())
                ->orderBy('appointment_at')
                ->take(8)
                ->get(),

            'occupiedRooms' => Room::with(['roomType', 'currentPatient'])
                ->where('status', 'occupied')
                ->orderBy('room_number')
                ->take(6)
                ->get(),

            'outstandingTotalUsd' => $this->sumInvoices('pending'),
        ];
    }

    /**
     * Revenue breakdown — admin only.
     *
     * Note: "collected" counts paid invoices only. The previous version summed
     * every invoice regardless of status, so unpaid bills were reported as revenue.
     */
    private function financeData(): array
    {
        $collected = [
            'medicine' => (float) MedicineInvoice::where('status', 'paid')->sum('total_usd'),
            'room' => (float) RoomInvoice::where('status', 'paid')->sum('total_usd'),
            'ill' => (float) IllInvoice::where('status', 'paid')->sum('total_usd'),
        ];

        return [
            'collectedUsd' => array_sum($collected),
            'medicineCollectedUsd' => $collected['medicine'],
            'roomCollectedUsd' => $collected['room'],
            'illCollectedUsd' => $collected['ill'],
            'collectedThisMonthUsd' => $this->sumInvoices('paid', thisMonth: true),
            'unpaidInvoiceCount' => MedicineInvoice::where('status', 'pending')->count()
                + RoomInvoice::where('status', 'pending')->count()
                + IllInvoice::where('status', 'pending')->count(),
        ];
    }

    /**
     * Sum total_usd across all three invoice types for a given status.
     *
     * Each invoice model tracks "when it happened" differently:
     * medicine/ill invoices have an explicit invoice_date column, while
     * room invoices only have start_date/end_date (no invoice_date column).
     */
    private function sumInvoices(string $status, bool $thisMonth = false): float
    {
        $total = 0.0;

        $dateColumns = [
            MedicineInvoice::class => 'invoice_date',
            IllInvoice::class => 'invoice_date',
            RoomInvoice::class => 'start_date',
        ];

        foreach ($dateColumns as $model => $dateColumn) {
            $total += (float) $model::where('status', $status)
                ->when($thisMonth, fn ($q) => $q->whereBetween($dateColumn, [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]))
                ->sum('total_usd');
        }

        return $total;
    }
}
