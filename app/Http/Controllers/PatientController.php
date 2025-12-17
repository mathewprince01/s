<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $user=Auth::user();

       $validate=$request->validate([
        'full_name'=>'required|max:100',
        'age'=>'required|integer|between:1,120',
        'gender'=>'required',
        'contact_number'=>'required|digits:10',
        'address'=>'required',
        'medical_history'=>'required'
       ]);
       do{
        $id=mt_rand(1001,9999);
        $patient_id='PAT-'.$id;

       }while(Patient::where('patient_id',$patient_id)->exists());
           $patient=Patient::create([
              'full_name'=>$request['full_name'],
              'age'=>$request['age'],
              'gender'=>$request['gender'],
              'contact_number'=>$request['contact_number'],
              'address'=>$request['address'],
              'medical_history'=>$request['medical_history'],
            //   'user_id'=>$user->id

            ]);
            return redirect()->route('patient.index')->with('Scucssfully','has been selected');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
         $patient->with('appoitment','user','doctor')->get();
         return view('patient.profile',compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)

    {
          $patient->with('appoitment','user','doctor')->first();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $validate=$request->validate([

                'full_name'=>'required',
                'age'=>'required|integer|between:1,120',
                'gender'=>'required',
                'contact_number'=>'required|digits:10',
                'address'=>'required',
                'medical_history'=>'required'

          ]);
          $patient=Patient::create([
                'full_name'=>$request['full_name'],
                'age'=>$request['age'],
                'gender'=>$request['gender'],
                'contact_number'=>$request['Contact_number'],
                'address'=>$request['address'],
                'medical_history'=>['medical_history']
          ]);

          return redirect()->route('patient.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delect();
        return back();
    }
}
