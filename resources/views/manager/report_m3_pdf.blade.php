<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmed Schedules Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Confirmed Schedules Report</h2>
    @if(request()->filled('student') || request()->filled('lecturer') || request()->filled('date'))
        <p><strong>Filters Applied:</strong>
            @if(request()->filled('student')) Student: {{ request('student') }}; @endif
            @if(request()->filled('lecturer')) Lecturer: {{ request('lecturer') }}; @endif
            @if(request()->filled('date')) Date: {{ request('date') }}; @endif
        </p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Thesis Title</th>
                <th>Submission Type</th>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Venue</th>
                <th>Lecturer</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
            <tr>
                <td>{{ $schedule->submission->student->name ?? '-' }}</td>
                <td>{{ $schedule->submission->title ?? '-' }}</td>
                <td>{{ $schedule->submission->submission_type ?? '-' }}</td>
                <td>{{ $schedule->date ?? '-' }}</td>
                <td>{{ $schedule->start_time ?? '-' }}</td>
                <td>{{ $schedule->end_time ?? '-' }}</td>
                <td>{{ $schedule->venue->name ?? '-' }}</td>
                <td>{{ $schedule->lecturer->name ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8">No schedules found for the selected filters.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
