@extends('layout.app')
@section('title', 'Patient List')
@section('main')
    <div class="col-md-11 mt-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between p-4">
                <h3>Patient Dashboard</h3>
                <div class="d-flex gap-2">
                    <a href="{{route('patient.create')}}" class="btn btn-primary">Add New</a>
                    <a href="{{route('appointment_index')}}" class="btn btn-success">Appointment Index</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>S.NO</th>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patients as $patient )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$patient->patient_id}}</td>
                                <td>{{$patient->full_name}}</td>
                                <td>{{$patient->age}}</td>
                                <td>{{$patient->gender}}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{route('appointment_create')}}" class="btn btn-primary">Appointment</a>
                                        <a href="{{route('patient.show',$patient->id)}}" class="btn btn-info">Profile</a>
                                        <a href="{{route('patient.edit',$patient->id)}}" class="btn btn-warning">Edit</a>
                                        <form action="{{route('patient.destroy',$patient->id)}}" method="post" onsubmit="return confirm('Are you Sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="pd-10">
        @include('layout.footer')
 </div>
@endsection

