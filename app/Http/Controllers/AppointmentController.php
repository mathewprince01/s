<?php

namespace App\Http\Controllers;

use App\Events\AppointmentReminder;
use App\Exports\AppointmentExport;
use App\Exports\RevenueExport;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AppointmentController extends Controller
{
     public function index()
    {
        $appointments = Appointment::with('doctor', 'patient', 'prescription')->get();
        return view('patient.appointment_list', compact('appointments'));
    }

     public function create()
    {
        $user = Auth::user();
        if($user->role == 'Doctor'){
            abort(403,'Access Denied');
        }
        $doctors = Doctor::pluck('name', 'id');
        return view('patient.appointment_booking', compact('doctors'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if($user->role == 'Patient'){
            $patient = Patient::where('user_id', $user->id)->first();
        }
        $validData = $request->validate([
            'doctor_id' => 'required',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'reason_for_visit' => 'required'
        ]);
        $doctor = Doctor::find($validData['doctor_id']);

        if($validData['date'] == $doctor->date){
            $date = $validData['date'];
        }else
        {
            return back()->with('alert', 'Date is not Available');
        }
        if($validData['time'] == $doctor->time){
            $time = $validData['time'];
        }
        else
        {
            return back()->with('alert', 'time slot not Available');
        }

        if(Appointment::where('date',$date)->where('time', $time)->exists()){
            return back()->with('alert', 'Already Booked! Please Select different Date\Time slot');
        }
        $appointment =  Appointment::create([
            'doctor_id' => $validData['doctor_id'],
            'patient_id' => $patient->id,
            'date' => $date,
            'time' => $time,
            'reason_for_visit' => $validData['reason_for_visit']
        ]);
        return redirect()->route('appointment_index');
    }

    public function update(Request $request){
        // dd($request);
        if($request->has('accept')){
            $appointment = Appointment::where('id', $request->accept)->first();
            $appointment->update(['status' => 'Confirmed']);
            event(new AppointmentReminder($appointment));
        }

        if($request->has('cancel')){
            $appointment = Appointment::where('id', $request->cancel)->first();
            $appointment->update(['status' => 'Cancelled']);
        }
        return redirect()->route('appointment_index');
    }

    public function excel(){
        $appointment = Appointment::with('doctor', 'patient')->get();
        return Excel::download(new AppointmentExport($appointment), 'appointment.csv');
    }

    public function revenueReport(){
        $prescription = Prescription::with('appointment')->get();
        return Excel::download(new RevenueExport($prescription), 'revenue_report.csv');

    }

}
