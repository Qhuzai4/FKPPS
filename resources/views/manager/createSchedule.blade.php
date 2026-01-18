@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
            {{ isset($schedule) ? 'Edit Schedule' : 'Create Schedule' }}
        </h1>
        <a href="{{ route('manager.schedules.index') }}" 
           class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-md font-medium">
           Back to Schedules
        </a>
    </div>

    <!-- Schedule Form -->
    <form action="{{ isset($schedule) ? route('manager.schedules.update', $schedule->id) : route('manager.schedules.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($schedule))
            @method('PUT')
        @endif

        <div class="space-y-4">

            <!-- Schedule Type -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Type</label>
                <select name="type" class="border rounded w-full px-2 py-1">
                    <option value="document" {{ (isset($schedule) && $schedule->type == 'document') ? 'selected' : '' }}>Document</option>
                    <option value="pre-viva" {{ (isset($schedule) && $schedule->type == 'pre-viva') ? 'selected' : '' }}>Pre-Viva</option>
                </select>
            </div>

            <!-- Date -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Date</label>
                <input type="date" name="date" value="{{ $schedule->date ?? old('date') }}" class="border rounded w-full px-2 py-1">
            </div>

            <!-- Start & End Time -->
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block mb-1 font-medium text-slate-700">Start Time</label>
                    <input type="time" name="start_time" value="{{ $schedule->start_time ?? old('start_time') }}" class="border rounded w-full px-2 py-1">
                </div>
                <div class="flex-1">
                    <label class="block mb-1 font-medium text-slate-700">End Time</label>
                    <input type="time" name="end_time" value="{{ $schedule->end_time ?? old('end_time') }}" class="border rounded w-full px-2 py-1">
                </div>
            </div>

            <!-- Venue -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Venue</label>
                <select name="venue_id" class="border rounded w-full px-2 py-1">
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ (isset($schedule) && $schedule->venue_id == $venue->id) ? 'selected' : '' }}>
                            {{ $venue->name }} ({{ $venue->location }}, Capacity: {{ $venue->capacity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Lecturer -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Lecturer</label>
                <div class="flex gap-2">
                    <select name="lecturer_id" class="border rounded w-full px-2 py-1">
                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}" {{ (isset($schedule) && $schedule->lecturer_id == $lecturer->id) ? 'selected' : '' }}>
                                {{ $lecturer->name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="lecturer_role" class="border rounded px-2 py-1">
                        <option value="supervisor" {{ (isset($schedule) && $schedule->lecturer_role == 'supervisor') ? 'selected' : '' }}>Supervisor</option>
                        <option value="examiner" {{ (isset($schedule) && $schedule->lecturer_role == 'examiner') ? 'selected' : '' }}>Examiner</option>
                    </select>
                </div>
            </div>

            <!-- Assign Students -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Students</label>
                <select name="students[]" multiple class="border rounded w-full px-2 py-1">
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ isset($selectedStudents) && in_array($student->id, $selectedStudents) ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-gray-500">Hold Ctrl (Windows) / Command (Mac) to select multiple students.</small>
            </div>

            <!-- Status -->
            <div>
                <label class="block mb-1 font-medium text-slate-700">Status</label>
                <select name="status" class="border rounded w-full px-2 py-1">
                    <option value="pending" {{ (isset($schedule) && $schedule->status == 'pending') ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ (isset($schedule) && $schedule->status == 'confirmed') ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ (isset($schedule) && $schedule->status == 'completed') ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-3 mt-4">
            <a href="{{ route('manager.schedules.index') }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-xl hover:bg-gray-400 transition shadow-md font-medium">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition shadow-md font-medium">
                {{ isset($schedule) ? 'Update Schedule' : 'Create Schedule' }}
            </button>
        </div>
    </form>
</div>
@endsection
