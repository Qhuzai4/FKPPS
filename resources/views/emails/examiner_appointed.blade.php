@component('mail::message')
# Examiner Appointment Notification

You have been officially appointed as an examiner for a student presentation.

**Student Details:**
- **Name:** {{ $schedule->submission->student->studentName }}
- **Thesis Type:** {{ $schedule->submission->submission_type }}

**Session Allocation:**
- **Date:** {{ $schedule->date }}
- **Time:** {{ $schedule->time }}
- **Venue:** {{ $schedule->venue }}

Please log in to the system to access the thesis document and presentation slides.

@component('mail::button', ['url' => route('login')])
Access Examiner Portal
@endcomponent

Regards,
FK Postgraduate Presentation System
@endcomponent
