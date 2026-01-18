<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScheduleSession;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\Venue;
//use App\Notifications\ScheduleSessionUpdated;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ScheduleAssigned;

class ScheduleSessionController extends Controller
{
    /* ===============================
       MANAGER VIEW
    =============================== */

    public function index(Request $request)
    {
        $query = ScheduleSession::with(['students', 'lecturer', 'venue']);

        if ($request->student) {
            $query->whereHas('students', function ($q) use ($request) {
                $q->where('studentName', 'like', '%' . $request->student . '%');
            });
        }

        if ($request->lecturer) {
            $query->whereHas('lecturer', function ($q) use ($request) {
                $q->where('lecturerName', 'like', '%' . $request->lecturer . '%');
            });
        }

        if ($request->date) {
            $query->where('date', $request->date);
        }

        $schedules = ScheduleSession::with(['submission.student', 'venue', 'lecturer'])->get();
        $submissionsWithoutSchedule = Submission::doesntHave('schedule')->with('student')->get();
        $venues = Venue::all();
        $lecturers = User::where('role', 'lecturer')->get();

    return view('manager.manageSchedule', compact('schedules', 'submissionsWithoutSchedule', 'venues', 'lecturers'));

        $schedules = $query->orderBy('date', 'desc')->paginate(10);

        return view('manager.manageSchedule', compact('manager'));
    }

    public function create()
    {
        return view('manager.CreateSchedule', [
            'students'  => Student::all(),
            'lecturers' => Lecturer::all(),
            'venues'    => Venue::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'          => 'required|in:document,pre-viva',
            'date'          => 'required|date',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'venue_id'      => 'required|exists:venues,id',
            'lecturer_id'   => 'required|exists:lecturers,id',
            'lecturer_role' => 'required|in:supervisor,examiner',
            'students'      => 'required|array|min:1',
            'students.*'    => 'exists:students,id',
            'status'        => 'required|in:pending,confirmed,completed',
        ]);

        $schedule = ScheduleSession::create($request->only([
            'type', 'date', 'start_time', 'end_time',
            'venue_id', 'lecturer_id', 'lecturer_role', 'status'
        ]));

        $schedule->students()->sync($request->students);

        // 🔔 Notifications
        Notification::send(
            $schedule->students,
            new ScheduleSessionUpdated($schedule, 'created')
        );

        $schedule->lecturer->notify(
            new ScheduleSessionUpdated($schedule, 'created')
        );

        return redirect()
            ->route('manager.schedules.index')
            ->with('success', 'Schedule created and notifications sent.');
    }

    public function edit(ScheduleSession $schedule)
    {
        return view('manager.editSchedule', [
            'schedule'         => $schedule,
            'students'         => Student::all(),
            'lecturers'        => Lecturer::all(),
            'venues'           => Venue::all(),
            'selectedStudents' => $schedule->students->pluck('id')->toArray(),
        ]);
    }

    public function update(Request $request, ScheduleSession $schedule)
    {
        $request->validate([
            'type'          => 'required|in:document,pre-viva',
            'date'          => 'required|date',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'venue_id'      => 'required|exists:venues,id',
            'lecturer_id'   => 'required|exists:lecturers,id',
            'lecturer_role' => 'required|in:supervisor,examiner',
            'students'      => 'required|array|min:1',
            'students.*'    => 'exists:students,id',
            'status'        => 'required|in:pending,confirmed,completed',
        ]);

        $schedule->update($request->only([
            'type', 'date', 'start_time', 'end_time',
            'venue_id', 'lecturer_id', 'lecturer_role', 'status'
        ]));

        $schedule->students()->sync($request->students);

        // Notify all students in this schedule
        Notification::send(
            $schedule->students,
            new ScheduleSessionUpdated($schedule, 'updated')
        );

        // Notify the lecturer
        $schedule->lecturer->notify(
            new ScheduleSessionUpdated($schedule, 'updated')
        );

        return redirect()
            ->route('manager.schedules.index')
            ->with('success', 'Schedule updated and notifications sent.');
    }

    public function destroy(ScheduleSession $schedule)
    {
        $schedule->students()->detach();
        $schedule->delete();

        return redirect()
            ->route('manager.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    /* ===============================
       STUDENT VIEW
    =============================== */

    public function studentIndex()
    {
        $student = auth()->user()->student;

        $schedules = ScheduleSession::whereHas('students', function ($q) use ($student) {
            $q->where('students.id', $student->id);
        })
        ->with(['lecturer', 'venue', 'submission'])
        ->orderBy('date')
        ->get();

        return view('student.ViewSchedule', compact('schedules', 'student'));

    }

    //update venue
    public function updateVenue(Request $request, Schedule $schedule)
    {
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
        ]);

        $schedule->venue_id = $request->venue_id;
        $schedule->save();

        return redirect()->back()->with('success', 'Venue updated successfully.');
    }


    /* ===============================
       LECTURER VIEW
    =============================== */

    public function lecturerIndex()
    {
        $lecturer = auth()->user()->lecturer;

        $schedules = ScheduleSession::where('lecturer_id', $lecturer->id)
            ->with(['students', 'venue', 'submission'])
            ->orderBy('date')
            ->get();

        return view('lecturer.ViewSchedule', compact('schedules', 'lecturer'));        
    }

    // Show schedule details for lecturer
    public function lecturerShow(ScheduleSession $schedule)
    {
        $lecturer = auth()->user()->lecturer;

        // Check if the lecturer is assigned to this schedule
        if (!$schedule->lecturers->contains($lecturer->id)) {
            abort(403, 'Unauthorized access.');
        }

        return view('lecturer.detailSession', compact('lecturer', 'schedule'));
    }


    


}
