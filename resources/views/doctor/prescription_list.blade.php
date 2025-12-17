@extends('layout.home')
@section('title', 'Prescription List')
@section('main')
    <div class="col-md-11 mt-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between p-3">
                <h3>Prescription List</h3>
                <a href="{{route('patient.index')}}" class="btn btn-primary">Patient List</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Appointment ID</th>
                            <th>Patient Name</th>
                            <th>Medicines</th>
                            <th>Medicine_price</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Reports</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prescriptions as $prescription )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$prescription->appointment_id}}</td>
                                <td>{{$prescription->appointment->patient->full_name}}</td>
                                <td>{{$prescription->medicines}}</td>
                                <td>{{$prescription->medicine_price}}</td>
                                <td>{{$prescription->total_amount}}</td>
                                <td>
                                    @if ($prescription->status == 'pending')
                                        <form action="{{route('payment')}}" method="get">
                                            <input type="hidden" name="paid" value="{{$prescription->id}}">
                                            <button class="btn btn-primary">Pay</button>
                                        </form>
                                    @else
                                        <a class="btn btn-success">Paid</a>
                                    @endif
                                </td>
                                <td>
                                    @if ($prescription->status == 'paid')
                                         <form action="patient_pdf" method="get">
                                            <input type="hidden" name="patient_pdf" value="{{$prescription->id}}">
                                            <button class="btn btn-primary">History</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
