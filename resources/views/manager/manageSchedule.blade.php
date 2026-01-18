@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Manage Schedules & Submissions</h1>
        <a href="{{ route('manager.createSchedule') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Create New Schedule
        </a>
    </div>

    <!-- Unassigned Submissions -->
    @if($submissionsWithoutSchedule->count() > 0)
    <div class="mb-6 bg-gray-50 p-4 border rounded">
        <h2 class="font-bold text-lg mb-2">Assign Schedule for Submissions</h2>
        @foreach($submissionsWithoutSchedule as $submission)
        <form action="{{ route('manager.schedules.store') }}" method="POST" class="mb-4 border p-3 rounded">
            @csrf
            <div class="mb-2">
                <strong>{{ $submission->student->name }}</strong> - {{ $submission->title }}
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-2">
                <input type="hidden" name="submission_id" value="{{ $submission->id }}">
                <input type="date" name="date" class="border rounded px-2 py-1" required>
                <input type="time" name="start_time" class="border rounded px-2 py-1" required>
                <input type="time" name="end_time" class="border rounded px-2 py-1" required>
                <select name="venue_id" class="border rounded px-2 py-1" required>
                    <option value="">Select Venue</option>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}">{{ $venue->name }} ({{ $venue->location }})</option>
                    @endforeach
                </select>
                <select name="lecturer_id" class="border rounded px-2 py-1" required>
                    <option value="">Assign Lecturer</option>
                    @foreach($lecturers as $lecturer)
                        <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-2">
                <button type="submit" class="px-4 py-1 bg-green-600 text-white rounded hover:bg-green-700">Assign Schedule</button>
            </div>
        </form>
        @endforeach
    </div>
    @endif

    <!-- Search Panel -->
    <form method="GET" action="{{ route('manager.schedules.index') }}" class="flex gap-4 mb-4">
        <input type="text" name="student" placeholder="Search by Student" value="{{ request('student') }}" class="border rounded px-2 py-1">
        <input type="text" name="lecturer" placeholder="Search by Lecturer" value="{{ request('lecturer') }}" class="border rounded px-2 py-1">
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Search</button>
        <a href="{{ route('manager.schedules.index') }}" class="px-3 py-1 bg-gray-300 text-black rounded hover:bg-gray-400">Reset</a>
    </form>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    
    <!-- Existing Schedules Table -->
     <form method="GET" action="{{ route('manager.schedules.index') }}" class="flex gap-2 mb-4 flex-wrap">
    <input type="text" name="student" placeholder="Search by Student" value="{{ request('student') }}" class="border rounded px-2 py-1">
    <input type="text" name="lecturer" placeholder="Search by Lecturer" value="{{ request('lecturer') }}" class="border rounded px-2 py-1">
    <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-2 py-1">
    <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Search</button>
    <a href="{{ route('manager.schedules.index') }}" class="px-3 py-1 bg-gray-300 text-black rounded hover:bg-gray-400">Reset</a>
    </form>

    <!-- Download PDF button with filters applied -->
    <a href="{{ route('manager.downloadConfirmedSchedulesReport', request()->query()) }}" 
    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mb-4 inline-block">
    Download PDF
    </a>
    <table class="min-w-full bg-white border rounded">
        <thead>
            <tr class="bg-gray-100 text-center">
                <th class="px-4 py-2 border">Student(s)</th>
                <th class="px-4 py-2 border">Thesis Title</th>
                <th class="px-4 py-2 border">Submission Type</th>
                <th class="px-4 py-2 border">Scheduled Date</th>
                <th class="px-4 py-2 border">Start Time</th>
                <th class="px-4 py-2 border">End Time</th>
                <th class="px-4 py-2 border">Venue</th>
                <th class="px-4 py-2 border">Lecturer</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach($schedules as $schedule)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2">
                    {{ $schedule->submission->student->name ?? '-' }}
                </td>
                <td class="border px-4 py-2">{{ $schedule->submission->title ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->submission->submission_type ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->date ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->start_time ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->end_time ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->venue->name ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $schedule->lecturer->name ?? '-' }} ({{ ucfirst($schedule->lecturer_role ?? '') }})</td>
                <td class="border px-4 py-2 flex flex-col md:flex-row justify-center gap-2 items-center">
                    <!-- Edit button -->
                    <a href="{{ route('manager.editSchedule', $schedule->id) }}" 
                       class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 w-full md:w-auto text-center">
                       Edit
                    </a>

                    <!-- Delete button -->
                    <form action="{{ route('manager.schedules.destroy', $schedule->id) }}" method="POST" 
                          onsubmit="return confirm('Delete this schedule?');" class="w-full md:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 w-full md:w-auto">
                            Delete
                        </button>
                    </form>

                    <!-- Update Venue Form -->
                    <form action="{{ route('manager.updateVenue', $schedule->id) }}" method="POST" class="w-full md:w-auto">
                        @csrf
                        @method('PATCH')
                        <select name="venue_id" class="border rounded px-2 py-1 w-full mb-1">
                            @foreach($venues as $venue)
                                <option value="{{ $venue->id }}" {{ $schedule->venue_id == $venue->id ? 'selected' : '' }}>
                                    {{ $venue->name }} ({{ $venue->location }}, Capacity: {{ $venue->capacity }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-600 w-full">
                            Update Venue
                        </button>
                    </form>

                    <!-- Update Lecturer Form -->
                    <form action="{{ route('manager.updateLecturer', $schedule->id) }}" method="POST" class="w-full md:w-auto mt-2 md:mt-0">
                        @csrf
                        @method('PATCH')
                        <select name="lecturer_id" class="border rounded px-2 py-1 w-full mb-1">
                            @foreach($lecturers as $lecturer)
                                <option value="{{ $lecturer->id }}" {{ $schedule->lecturer_id == $lecturer->id ? 'selected' : '' }}>
                                    {{ $lecturer->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-2 py-1 bg-indigo-500 text-white rounded hover:bg-indigo-600 w-full md:w-auto">
                            Assign Lecturer
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $schedules->links() }}
    </div>
</div>
@endsection
