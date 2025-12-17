<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::with('appoitnment', 'user', 'doctor')->get();
        return view('patient.list', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patient.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if($user->role == 'Patient'){
            $user = User::where('id', $user->id)->first();
        }
        $validData = $request->validate([
            'full_name' => 'required|string',
            'email' => 'required|unique:patients,email',
            'age' => 'required|numeric',
            'gender' => 'required',
            'contact_number' => 'required|digits:10',
            'address' => 'required',
            'medical_history' => 'nullable'
        ]);
        do{
            $id = mt_rand(1001,9999);
            $patient_id = 'PAT-'.$id;
        }while(Patient::where('patient_id', $patient_id)->exists());

        $patient = Patient::create([
            'patient_id' => $patient_id,
            'full_name' => $validData['full_name'],
            'email' => $validData['email'],
            'age' => $validData['age'],
            'gender' => $validData['gender'],
            'contact_number' => $validData['contact_number'],
            'address' => $validData['address'],
            'medical_history' => $validData['medical_history'],
            'user_id' => $user->id
        ]);
        return redirect()->route('patient.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $patient->with('appoitnment', 'user', 'doctor')->get();
        return view('patient.profile', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        $patient->with('appoitnment', 'user', 'doctor')->first();
        return view('patient.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
         $validData = $request->validate([
            'full_name' => 'required|string',
            'email' => 'required',
            'age' => 'required|numeric',
            'gender' => 'required',
            'contact_number' => 'required|digits:10',
            'address' => 'required',
            'medical_history' => 'nullable'
        ]);

        $patient->update([
            'full_name' => $validData['full_name'],
            'email' => $validData['email'],
            'age' => $validData['age'],
            'gender' => $validData['gender'],
            'contact_number' => $validData['contact_number'],
            'address' => $validData['address'],
            'medical_history' => $validData['medical_history'],
        ]);
        return redirect()->route('patient.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return back();
    }


}
