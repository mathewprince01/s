<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use DOMDocument;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
     public function index()
    {
        $prescriptions = Prescription::with('appointment')->get();
        return view('doctor.prescription_list', compact('prescriptions'));
    }

      public function create()
    {
        $appointments = Appointment::pluck('id', 'patient_id');
        return view('doctor.prescription_create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validData = $request->validate([
            'appointment_id' => 'required',
            'consultation_fees' => 'required',
            'medicines' => 'required',
            'medicine_price' => 'required',
            'tax' => 'required'
        ]);
        $tax_amount = $validData['medicine_price'] * ($validData['tax']/100);
        $total_amount = $validData['consultation_fees'] + $validData['medicine_price'] + $tax_amount;

        Prescription::create([
            'appointment_id' => $validData['appointment_id'],
            'consultation_fee' => $validData['consultation_fees'],
            'medicines' => $validData['medicines'],
            'medicine_price' => $validData['medicine_price'],
            'tax' => $validData['tax'],
            'total_amount' => $total_amount
        ]);
        return redirect()->route('appointment_index');
    }

    public function payment(Request $request){
        if($request->has('paid')){
            $prescription = Prescription::where('id', $request->paid)->first();
            $prescription->update(['status' => 'paid']);
        }
        return redirect()->route('prescription_index');
    }

    public function patientPdf(Request $request){
        $prescription = Prescription::where('id', $request->patient_pdf)->first();
        $prescription->with('appointment')->get();
        // dd($prescription);
        $pdf = Pdf::loadView('pdf', compact('prescription'));
        return $pdf->download('Patient_history.pdf');
    }
}

