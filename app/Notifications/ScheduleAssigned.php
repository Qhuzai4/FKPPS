<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ScheduleAssigned extends Notification
{
    public $schedule;

    public function __construct($schedule)
    {
        $this->schedule = $schedule;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // send email + store in database
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Schedule Assigned')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A schedule has been assigned for the thesis: ' . $this->schedule->submission->title)
            ->line('Date: ' . $this->schedule->date)
            ->line('Time: ' . $this->schedule->start_time . ' - ' . $this->schedule->end_time)
            ->line('Venue: ' . $this->schedule->venue->name)
            ->action('View Schedule', url('/my-schedules'))
            ->line('Please be on time!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'schedule_id' => $this->schedule->id,
            'title' => $this->schedule->submission->title,
            'date' => $this->schedule->date,
            'start_time' => $this->schedule->start_time,
            'end_time' => $this->schedule->end_time,
            'venue' => $this->schedule->venue->name,
        ];
    }
}

