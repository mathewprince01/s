<x-mail::message>
# Hi **{{$appointment->patient->full_name}}**

This is for your Appointment Remider,
Your appointment details are here,

# Doctor Name : **{{$appointment->doctor->name}}**
# Date : **{{$appointment->date}}**
# Time : **{{$appointment->time}}**

{{-- <x-mail::button :url="''">
Button Text
</x-mail::button> --}}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
