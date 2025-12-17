@extends('layout.app')
@section('main')
    <div class="container-fulid">
        <div class="row">
            <form action="">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full_Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" value="{{ old('full_name') }}">
                    @error('full_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="text" id="age" name="age" class="form-control" value="{{ old('age') }}">
                    @error('age')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    @php
                        $genders = ['Male', 'Female', 'Other'];
                    @endphp
                    <label for="gender" class="form-label">Gender</label>
                    <select name="gender" id="gender" class="form-control">
                        <option value="">--select Gender--</option>
                        @foreach ($genders as $gender)
                            <option value="{{ $gender }}">{{ $gender }}</option>
                        @endforeach
                    </select>
                    @error('gender')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact_Number</label>
                    <input type="text" id="contact_number" name="contact_number" class="form-control"
                        value="{{ old('contact_number') }}">
                    @error('contact_number')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}">
                    @error('address')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="medical_history">Medical history</label>
                    <input type="text" id="medical_history" name="medical_history" class="form-control"
                        value="{{ old('medical_history') }}">
                    @error('medical_history')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <button class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>

    </div>
@endsection
