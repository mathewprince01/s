<?php

namespace App\Listeners;

use App\Events\AppointmentReminder;
use App\Mail\AppointmentReminderMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AppointmentReminder $event): void
    {
        $appointment = $event->appointment;
        $patient = $appointment->patient;
        Mail::to($patient->email)->send(new AppointmentReminderMail($appointment));
    }
}
