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
        <h3>Patient details</h3>
        <table>
            <tr>
                <th>Patient ID</th> <td>{{$prescription->appointment->patient->patient_id}}</td>
            </tr>
            <tr>
                <th>Patient Name</th> <td>{{$prescription->appointment->patient->full_name}}</td>
            </tr>
            <tr>
                <th>Age</th> <td>{{$prescription->appointment->patient->age}}</td>
            </tr>
            <tr>
                <th>gender</th> <td>{{$prescription->appointment->patient->gender}}</td>
            </tr>
            <tr>
                <th>Contact Number</th> <td>{{$prescription->appointment->patient->contact_number}}</td>
            </tr>
            <tr>
                <th>Address</th> <td>{{$prescription->appointment->patient->address}}</td>
            </tr>
            <tr>
                <th>Medical Histroy</th> <td>{{$prescription->appointment->patient->medical_history}}</td>
            </tr>
        </table>

        <h3>Appointment details</h3>
        <table>
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Doctor Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason For Visit</th>
                </tr>
            </thead>
            <tbody>
                    <tr>
                        <td>{{$prescription->appointment->id}}</td>
                        <td>{{$prescription->appointment->doctor->name}}</td>
                        <td>{{$prescription->appointment->date}}</td>
                        <td>{{$prescription->appointment->time}}</td>
                        <td>{{$prescription->appointment->reason_for_visit}}</td>
                    </tr>
            </tbody>
        </table>

        <h3>Prescription Details</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Medicines</th>
                    <th>Medicine_price</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                    <tr>
                        <td>{{$prescription->id}}</td>
                        <td>{{$prescription->medicines}}</td>
                        <td>{{$prescription->medicine_price}}</td>
                        <td>{{$prescription->total_amount}}</td>
                    </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
