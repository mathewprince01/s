<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validate=$request->validate([
          'name'=>'required|50',
          'specialization'=>'required',
          'availability'=>'required',
          'contact'=>'required',

       ]);
                do{
                    $id=mt_rand(1001,9999);
                    $Doctor_id='Doc-'.$id;
                }while(Doctor::where('patient_id',$Doctor_id)->exists());

                $doctor=Doctor::created([
                    'name'=>$resquest['name'],
                    'specialization'=>$request['specialization'],
                    'availability'=>$request['availability'],
                    'contact'=>$request['contact'],

                ])

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
