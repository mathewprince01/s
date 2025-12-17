@extends('layout.app')
@section('title', 'Patient update')
@section('main')
    <div class="col-md-11 my-5">
        <div class="card">
            <div class="card-header">
                <h3>Patient Edit</h3>
            </div>
            <div class="card-body">
                <form action="{{route('patient.update',$patient->id)}}" method="post" class="w-50">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name: </label>
                        <input type="text" name="full_name" id="full_name" value="{{old('full_name',$patient->full_name)}}"  class="form-control">
                        @error('full_name')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email: </label>
                        <input type="text" name="email" id="email" value="{{old('email',$patient->email)}}"  class="form-control">
                        @error('email')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="age" class="form-label"> Age: </label>
                        <input type="number" name="age" id="age" value="{{old('age',$patient->age)}}" min='1' class="form-control w-50">
                        @error('age')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    @php
                        $genders = ['Male', 'Female', 'Other'];
                    @endphp
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender: </label>
                        <select name="gender" id="gender" class="form-select">
                            <option value="">--Select--</option>
                            @foreach ($genders as $gender)
                                <option value="{{$gender}}" @selected($patient->gender == $gender)>{{$gender}}</option>
                            @endforeach
                        </select>
                        @error('gender')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number: </label>
                        <input type="text" name="contact_number" id="contact_number" value="{{old('contact_number',$patient->contact_number)}}" class="form-control">
                        @error('contact_number')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="address" class="from-label">Address: </label>
                        <textarea name="address" id="address"  rows="3" class="form-control">{{old('address',$patient->address)}}</textarea>
                        @error('address')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="medical_history" class="from-label">Medical History: </label>
                        <textarea name="medical_history" id="medical_history"  rows="3" class="form-control">{{old('medical_history',$patient->medical_history)}}</textarea>
                        @error('medical_history')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
