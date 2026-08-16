<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineInvoice;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineInvoiceController extends Controller
{
    public function index()
    {
        $invoices = MedicineInvoice::with('patient')->latest()->paginate(10);
        return view('medicine-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();
        return view('medicine-invoices.create', compact('patients', 'medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medicine_id' => 'required|array|min:1',
            'medicine_id.*' => 'exists:medicines,id',
            'qty' => 'required|array|min:1',
            'qty.*' => 'integer|min:1',
        ]);

        $invoice = DB::transaction(function () use ($validated) {
            $invoice = MedicineInvoice::create([
                'patient_id' => $validated['patient_id'],
                'invoice_date' => now(),
                'total_usd' => 0,
            ]);

            $total = 0;
            foreach ($validated['medicine_id'] as $i => $medicineId) {
                $medicine = Medicine::findOrFail($medicineId);
                $qty = $validated['qty'][$i];
                $amount = $medicine->price_usd * $qty;

                $invoice->details()->create([
                    'medicine_id' => $medicine->id,
                    'qty' => $qty,
                    'price_usd' => $medicine->price_usd,
                    'amount_usd' => $amount,
                ]);

                $medicine->decrement('stock_qty', $qty);
                $total += $amount;
            }

            $invoice->update(['total_usd' => $total]);
            return $invoice;
        });

        return redirect()->route('medicine-invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(MedicineInvoice $medicineInvoice)
    {
        $medicineInvoice->load('patient', 'details.medicine');
        return view('medicine-invoices.show', ['invoice' => $medicineInvoice]);
    }

    public function toggleStatus(MedicineInvoice $medicineInvoice)
    {
        $medicineInvoice->update(['status' => $medicineInvoice->status === 'paid' ? 'pending' : 'paid']);
        return back()->with('success', 'Invoice marked as ' . $medicineInvoice->status . '.');
    }

    public function destroy(MedicineInvoice $medicineInvoice)
    {
        $medicineInvoice->delete();
        return redirect()->route('medicine-invoices.index')->with('success', 'Invoice deleted.');
    }
}