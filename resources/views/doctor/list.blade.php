@extends('layout.app')
@section('title', 'Patient List')
@section('main')
    <div class="col-md-11 my-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between p-2">
                <h3>Doctor Dashboard</h3>
                <div class="d-flex gap-2">
                    <a href="{{route('doctor.create')}}" class="btn btn-primary">Add New</a>
                    <a href="{{route('appointment_index')}}" class="btn btn-warning">Appointment index</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>S.NO</th>
                            <th>Doctor ID</th>
                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Contact</th>
                            @if (Auth::user()->role == 'Admin')
                                <th>Actions</th>
                            @endif
                            <th>Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctors as $doctor )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$doctor->doctor_id}}</td>
                                <td>{{$doctor->name}}</td>
                                <td>{{$doctor->specialization}}</td>
                                <td>{{$doctor->date}}</td>
                                <td>{{$doctor->time}}</td>
                                <td>{{$doctor->contact}}</td>
                                 @if (Auth::user()->role == 'Admin')
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{route('doctor.edit',$doctor->id)}}" class="btn btn-warning"> Edit</a>
                                            <form action="{{route('doctor.destroy',$doctor->id)}}" method="post" onsubmit="return confirm('Are You Sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                                <td>
                                    <form action="{{route('doctor_pdf')}}" method="get">
                                        <input type="hidden" name="doctor_pdf" value="{{$doctor->id}}">
                                        <button class="btn btn-info">History</button>
                                    </form>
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
