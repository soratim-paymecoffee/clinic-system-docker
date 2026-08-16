<?php

namespace App\Http\Controllers;

use App\Models\IllInvoice;
use App\Models\IllType;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IllInvoiceController extends Controller
{
    public function index()
    {
        $invoices = IllInvoice::with('patient')->latest()->paginate(10);
        return view('ill-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $illTypes = IllType::orderBy('name')->get();
        return view('ill-invoices.create', compact('patients', 'illTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'ill_type_id' => 'required|array|min:1',
            'ill_type_id.*' => 'exists:ill_types,id',
        ]);

        $invoice = DB::transaction(function () use ($validated) {
            $invoice = IllInvoice::create([
                'patient_id' => $validated['patient_id'],
                'invoice_date' => now(),
                'total_usd' => 0,
            ]);

            $total = 0;
            foreach ($validated['ill_type_id'] as $illTypeId) {
                $illType = IllType::findOrFail($illTypeId);
                $invoice->details()->create([
                    'ill_type_id' => $illType->id,
                    'price_usd' => $illType->price_usd,
                ]);
                $total += $illType->price_usd;
            }

            $invoice->update(['total_usd' => $total]);
            return $invoice;
        });

        return redirect()->route('ill-invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(IllInvoice $illInvoice)
    {
        $illInvoice->load('patient', 'details.illType');
        return view('ill-invoices.show', ['invoice' => $illInvoice]);
    }

    public function toggleStatus(IllInvoice $illInvoice)
    {
        $illInvoice->update(['status' => $illInvoice->status === 'paid' ? 'pending' : 'paid']);
        return back()->with('success', 'Invoice marked as ' . $illInvoice->status . '.');
    }

    public function destroy(IllInvoice $illInvoice)
    {
        $illInvoice->delete();
        return redirect()->route('ill-invoices.index')->with('success', 'Invoice deleted.');
    }
}
