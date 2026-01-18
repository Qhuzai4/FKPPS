<?php

namespace App\Mail;

use App\Models\PresentationSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExaminerAppointedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $schedule;

    public function __construct(PresentationSchedule $schedule)
    {
        $this->schedule = $schedule;
    }

    public function build()
    {
        return $this->subject('New Examiner Appointment: ' . $this->schedule->submission->student->studentName)
            ->markdown('emails.examiner_appointed');
    }
}
