@extends('layout.app')
@section('title', 'Prescription')
@section('main')
    <div class="col-md-11 my-5">
        <div class="card">
            <div class="card-header">
                <h3>Prescription</h3>
            </div>
            <div class="card-body">
                <form action="{{route('prescription_store')}}" method="post" class="w-50">
                    @csrf
                    <div class="mb-3">
                        <label for="appointment_id" class="form-label"> Appointment ID: </label>
                        <select name="appointment_id" id="appointment_id" class="form-select">
                            <option value="">--Select--</option>
                            @foreach ($appointments as $id=>$appointment )
                                <option value="{{$id}}">{{$appointment}}</option>
                            @endforeach
                        </select>
                        @error('appointment_id')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="consultation_fees" class="form-lable">Consultation Fees: </label>
                        <input type="number" name="consultation_fees" id="consultation_fees" class="form-control w-50">
                        @error('consultation_fees')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="medicines" class="form-lable">Medicines: </label>
                        <input type="text" name="medicines" id="medicines" class="form-control">
                        @error('medicines')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="medicine_price" class="form-lable">Medicine Price: </label>
                        <input type="number" name="medicine_price" id="medicine_price" class="form-control w-50">
                        @error('medicine_price')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tax" class="form-lable">Tax: </label>
                        <input type="number" name="tax" id="tax" class="form-control w-25">
                        @error('tax')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
