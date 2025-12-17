@extends('layout.app')
@section('title', 'Doctor')
@section('main')
    <div class="col-md-11">
        <div class="card">
            <div class="card-header">
                <h3>Doctor Update</h3>
            </div>
            <div class="card-body">
                <form action="{{route('doctor.update',$doctor->id)}}" method="post" class="w-50">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name: </label>
                        <input type="text" name="name" id="name" value="{{old('name',$doctor->name)}}" class="form-control">
                        @error('name')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    @php
                        $specializations = ['Cardiology', 'Orthopedics', 'Pediatrics', 'General'];
                    @endphp
                    <div class="mb-3">
                        <label for="specialization" class="form-label">Specialization: </label>
                        <select name="specialization" id="specialization" class="form-select">
                            <option value="">--Select--</option>
                            @foreach ($specializations as $specialization )
                                <option value="{{$specialization}}" @selected($doctor->specialization == $specialization)>{{$specialization}}</option>
                            @endforeach
                        </select>
                        @error('specialization')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="availability" class="form-label"> Availabiblity: </label>
                        <div class="row">
                            <div class="col-4">
                                <label for="date" class="form-label">Date: </label>
                                <input type="date" name="date" id="date" value="{{old('date',$doctor->date)}}" class="form-control w-50">
                                @error('date')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="col-4">
                                <label for="time" class="form-label"> Time: </label>
                                <input type="time" name="time" id="time" value="{{old('time',$doctor->time)}}" class="form-control">
                                @error('time')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact: </label>
                        <input type="text" name="contact" id="contact" value="{{old('contact',$doctor->contact)}}" class="form-control">
                        @error('contact')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
