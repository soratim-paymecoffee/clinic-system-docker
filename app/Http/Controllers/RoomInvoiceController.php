<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Room;
use App\Models\RoomInvoice;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RoomInvoiceController extends Controller
{
    public function index()
    {
        $invoices = RoomInvoice::with('patient', 'room')->latest()->paginate(10);
        return view('room-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $rooms = Room::where('status', 'available')->orderBy('room_number')->get();
        return view('room-invoices.create', compact('patients', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        $start = Carbon::parse($validated['start_date']);
        $end = isset($validated['end_date']) ? Carbon::parse($validated['end_date']) : $start;
        $numDays = max(1, $start->diffInDays($end) + 1);
        $total = $room->price_per_day_usd * $numDays;

        $invoice = RoomInvoice::create([
            'patient_id' => $validated['patient_id'],
            'room_id' => $room->id,
            'start_date' => $start,
            'end_date' => $validated['end_date'] ?? null,
            'num_days' => $numDays,
            'total_usd' => $total,
        ]);

        $room->update(['status' => 'occupied', 'current_patient_id' => $validated['patient_id']]);

        return redirect()->route('room-invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function toggleStatus(RoomInvoice $roomInvoice)
    {
        $roomInvoice->update(['status' => $roomInvoice->status === 'paid' ? 'pending' : 'paid']);
        return back()->with('success', 'Invoice marked as ' . $roomInvoice->status . '.');
    }

    public function show(RoomInvoice $roomInvoice)
    {
        $roomInvoice->load('patient', 'room.roomType');
        return view('room-invoices.show', ['invoice' => $roomInvoice]);
    }

    public function destroy(RoomInvoice $roomInvoice)
    {
        $roomInvoice->delete();
        return redirect()->route('room-invoices.index')->with('success', 'Invoice deleted.');
    }
}
