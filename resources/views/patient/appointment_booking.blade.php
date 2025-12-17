@extends('layout.app')
@section('title', 'Booking Apointment')
@section('main')
    <div class="col-md-11 mt-5 p-3">
        <div class="card">
            <div class="card-header">
                <h3>Appointment Booking</h3>
            </div>
            @if($message = session()->get('alert'))
                <div class="alert alert-danger">{{$message}}</div>
            @endif

            <div class="card-body">
                <form action="{{route('appointment_store')}}" method="post" class="w-50">
                    @csrf
                    <div class="mb-3">
                        <label for="doctor_id" class="form-label">Doctor: </label>
                        <select name="doctor_id" id="doctor_id" class="form-select">
                            <option value="">--Select--</option>
                            @foreach ($doctors as $id=>$doctor )
                                <option value="{{$id}}" @selected($id == old('doctor_id'))>{{$doctor}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Date: </label>
                        <input type="date" name="date" id="date" value="{{old('date')}}" class="form-control w-50">
                        @error('date')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="time" class="form-label">Time: </label>
                        <input type="time" name="time" id="time" value="{{old('time')}}" class="form-control w-50">
                        @error('time')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="reason_for_visit" class="form-label">Reason For Visit: </label>
                        <textarea name="reason_for_visit" id="reason_for_visit"  rows="3" class="form-control">{{old('reason_for_visit')}}</textarea>
                        @error('reason_for_visit')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <button class="btn btn-success">Booking</button>
                </form>
            </div>
        </div>
    </div>
@endsection
