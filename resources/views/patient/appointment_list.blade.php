@extends('layout.app')
@section('title', 'Booking Apointment')
@section('main')
    <div class="col-md-11">
        <div class="card mt-5">
            <div class="card-header d-flex justify-content-between p-3">
                <h3>Appointment Summary</h3>
                <div class="d-flex gap-3">
                    <a href="{{route('doctor.index')}}" class="btn btn-primary"> Doctor Dashboard</a>
                    <a href="{{route('patient.index')}}" class="btn btn-info"> Patient Dashboard</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-responsive table-bordered">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Doctor</th>
                            <th>Patient</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Reason For Vist</th>
                            @if (Auth::user()->role == 'Doctor')
                                <th>Appointment pending</th>
                            @endif
                            <th>Status</th>
                             @if (Auth::user()->role == 'Doctor')
                                <th>Prescription</th>
                            @endif
                             @if (Auth::user()->role == 'Patient' || Auth::user()->role == 'Admin')
                                <th>Prescription</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment )
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$appointment->doctor->name}}</td>
                            <td>{{$appointment->patient->full_name}}</td>
                            <td>{{$appointment->date}}</td>
                            <td>{{$appointment->time}}</td>
                            <td>{{$appointment->reason_for_visit}}</td>
                            @if (Auth::user()->role == 'Doctor')
                                <td class="d-flex gap-2">
                                    <div>
                                        <form action="{{route('appointment_update')}}" method="get">
                                            <input type="hidden" name="accept" value="{{$appointment->id}}">
                                            <button class="btn btn-success">Accept</button>
                                        </form>
                                    </div>
                                    <div>
                                        <form action="{{route('appointment_update')}}" method="get">
                                            <input type="hidden" name="cancel" value="{{$appointment->id}}">
                                            <button class="btn btn-danger">Cancel</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                            <td>
                                @if ($appointment->status == 'Confirmed')
                                    <a class="btn btn-success">Accepted</a>
                                @elseif ($appointment->status == 'Cancelled')
                                    <a class="btn btn-danger">Cancelled</a>
                                @endif
                            </td>
                            @if (Auth::user()->role == 'Doctor')
                            <td>
                                @if ($appointment->status == 'Confirmed')
                                    <a href="{{route('prescription_create')}}" class="btn btn-info">Add</a>
                                @endif
                            </td>
                            @endif
                            @if (Auth::user()->role == 'Patient' || Auth::user()->role == 'Admin' )
                            <td>
                                @if ($appointment->status == 'Confirmed')
                                    <a href="{{route('prescription_index')}}" class="btn btn-info">View</a>
                                @endif
                            </td>
                            @endif

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
