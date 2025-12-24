<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if($user->role == 'Patient'){
            abort(403,'Access denied');
        }
        $doctors = Doctor::with('user')->get();
        return view('doctor.list', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         dd($request->all());
        $user = Auth::user();
        if($user->role == 'Doctor'){
            $user = User::where('id', $user->id)->first();
        }
        $validData = $request->validate([
            'name' => 'required',
            'specialization' => 'required',
            'date' => 'required',
            'time' => 'required',
            'contact' => 'required'
        ]);
        do{
            $id = mt_rand(1001,9999);
            $doctor_id = 'DOC-'.$id;
        }while(Doctor::where('doctor_id', $doctor_id)->exists());

        Doctor::create([
            'doctor_id' => $doctor_id,
            'name' => $validData['name'],
            'specialization' => $validData['specialization'],
            'date' => $validData['date'],
            'time' => $validData['time'],
            'contact' => $validData['contact'],
            'user_id' => $user->id
        ]);
        return redirect()->route('doctor.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // life is predicate for the
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        $doctor->with('user')->get();
        return view('doctor.edit',compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
         $validData = $request->validate([
            'name' => 'required',
            'specialization' => 'required',
            'date' => 'required',
            'time' => 'required',
            'contact' => 'required'
        ]);
        $doctor->update([
            'name' => $validData['name'],
            'specialization' => $validData['specialization'],
            'date' => $validData['date'],
            'time' => $validData['time'],
            'contact' => $validData['contact']
        ]);
        return redirect()->route('doctor.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return back();
    }
    public function doctorPdf(Request $request){
        $doctor = Doctor::where('id', $request->doctor_pdf)->first();
        $doctor->with('appointments')->get();
        $pdf = Pdf::loadView('doctor_pdf', compact('doctor'));
        return $pdf->download('doctor_details.pdf');
    }
}
