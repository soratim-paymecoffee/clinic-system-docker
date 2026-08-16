<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class AppointmentBookingController extends Controller
{
    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();

        return view('booking.create', compact('departments', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'gender' => 'nullable|in:male,female',
            'age' => 'nullable|integer|min:0|max:150',
            'department_id' => 'required|exists:departments,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'note' => 'nullable|string|max:500',
        ]);

        $patient = Patient::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'name' => $validated['name'],
                'gender' => $validated['gender'] ?? null,
                'age' => $validated['age'] ?? null,
                'registered_date' => now(),
            ]
        );

        $appointmentAt = \Carbon\Carbon::parse($validated['appointment_date'] . ' ' . $validated['appointment_time']);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'appointment_at' => $appointmentAt,
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('booking.success', $appointment);
    }

    public function success(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.department']);
        return view('booking.success', compact('appointment'));
    }
    
}
