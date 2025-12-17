<div class="col-md-1 bg-success">
    <ul class="list-unstyled text-center">
        <li class="my-3">
            <h3>Hospital Manage System</h3>
        </li>
        <li class="mb-3">
            <a href="{{route('doctor.index')}}" class="btn text-white">Doctor List</a>
        </li>
        <li class="mb-3">
            <a href="{{route('patient.index')}}" class="btn text-white">Patient List</a>
        </li>
        @if (Auth::user()->role == 'Admin')
            <li class="mb-3">
                <a href="{{route('excel')}}" class="btn text-white">Excel</a>
            </li>
            <li class="mb-3">
                <a href="{{route('revenue_report')}}" class="btn text-white">Revenue Report</a>
            </li>
        @endif
        <li class="mt-3">
            <a href="/logout" class="btn btn-danger">Logout</a>
        </li>
    </ul>
</div>
