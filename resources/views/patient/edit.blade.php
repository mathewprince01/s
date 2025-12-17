@extends('layout.app')
@section('main')
 <div class="container-fulid">
    <div class="row">
            <form action="">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="{{old('full_name')}}">
                    @error('full_name')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                        <label for="age" class="form-label">Age</label>
                        <input type="text" id="age" name="age" class="form-control" value="{{old('age')}}">
                        @error('age')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                </div>
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    @php
                        $genders=['Male','Female','other']
                    @endphp
                    <select name="gender" id="gender">
                        <option value="">--Select Gender--</option>
                        @foreach ($genders as $gender)
                            <option value="{{$gender}}">{{$gender}}</option>
                        @endforeach
                    </select>
                    @error('gender')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" id="form-label" name="contact_number" class="form-control" value="{{old('contact_number')}}">
                    @error('contact_number')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" name="address" value="{{old('address')}}">
                    @error('address')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="medical_history" class="form-label">Medical History</label>
                    <input type="text" id="medical_history" name="medical_history" value="{{old('medical_history')}}">
                    @error('medical_history')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </form>
    </div>

 </div>
