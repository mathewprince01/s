<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        body{
            font-family: sans-serif;
            font-size: 16px;
            margin: 10px;
        }
        th,td{
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }
        table{
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        thead{
            background-color: black;
            color: white;
        }
        h3{
            text-align: center
        }
        .container{
            width: 100%;
        }
    </style>
    <title>Pdf</title>
</head>
<body>
    <div class="container">
        <h3>Doctor details</h3>
        <table>
            <tr>
                <th>Doctor ID</th><td>{{$doctor->doctor_id}}</td>
            </tr>
            <tr>
                <th>Doctor Name</th><td>{{$doctor->name}}</td>
            </tr>
            <tr>
                <th>Specialization </th><td>{{$doctor->specialization}}</td>
            </tr>
            <tr>
                <th>Contact</th><td>{{$doctor->contact}}</td>
            </tr>
        </table>

        <h3>Appointment Handled</h3>
        <table>
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Patient Name</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($doctor->appointments as $appointment )
                <tr>
                    <td>{{$appointment->id}}</td>
                    <td>{{$appointment->patient->full_name}}</td>
                    <td>{{$appointment->date}}</td>
                    <td>{{$appointment->time}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Revenue Generated</h3>
        <table>
            <tr>
                <th>Doctor Name</th><td>{{$doctor->name}}</td>
            </tr>
            @foreach ($doctor->appointments as $appointment )
            <tr>
                {{-- @dd($appointment->prescription); --}}
                <th>Revenue</th><td>{{$appointment->prescription->sum('total_amount')}}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
