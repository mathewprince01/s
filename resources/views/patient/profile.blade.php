@extends('layout.app')
@section('title', 'Patient Profile')
@section('main')
    <div class="col-md-11">
        <div class="card">
            <div class="card-header mt-5 p-3">
                <h3>Patient Profile</h3>
                <a href="{{route('patient.index')}}" class="btn btn-primary">Patient List</a>
            </div>
            <div class="card-body">
                <table class="table table-responsive">
                    <tr>
                        <th>Patient ID</th> <td>{{$patient->patient_id}}</td>
                    </tr>
                    <tr>
                        <th>Patient Name</th> <td>{{$patient->full_name}}</td>
                    </tr>
                    <tr>
                        <th>Age</th> <td>{{$patient->age}}</td>
                    </tr>
                    <tr>
                        <th>gender</th> <td>{{$patient->gender}}</td>
                    </tr>
                    <tr>
                        <th>Contact Number</th> <td>{{$patient->contact_number}}</td>
                    </tr>
                    <tr>
                        <th>Address</th> <td>{{$patient->address}}</td>
                    </tr>
                    <tr>
                        <th>Medical Histroy</th> <td>{{$patient->medical_history}}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
