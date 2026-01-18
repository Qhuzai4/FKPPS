@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
        {{ isset($schedule) ? 'Edit Schedule' : 'Create Schedule' }}
    </h1>
    <p class="text-sm text-slate-500">
        {{ isset($schedule) ? 'Update the details of this schedule.' : 'Fill in the details to create a new schedule.' }}
    </p>
</div>

<form action="{{ isset($schedule) ? route('manager.schedules.update', $schedule->id) : route('manager.schedules.store') }}" method="POST" class="space-y-6">
    @csrf
    @if(isset($schedule))
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Type -->
        <div>
            <label class="block mb-1 font-semibold text-slate-700">Type</label>
            <select name="type" class="border rounded w-full px-3 py-2">
                <option value="document" {{ (isset($schedule) && $schedule->type=='document') ? 'selected' : '' }}>Document</option>
                <option value="pre-viva" {{ (isset($schedule) && $schedule->type=='pre-viva') ? 'selected' : '' }}>Pre-Viva</option>
            </select>
        </div>

        <!-- Status -->
        <div>
            <label class="block mb-1 font-semibold text-slate-700">Status</label>
            <select name="status" class="border rounded w-full px-3 py-2">
                <option value="pending" {{ (isset($schedule) && $schedule->status=='pending') ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ (isset($schedule) && $schedule->status=='confirmed') ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ (isset($schedule) && $schedule->status=='completed') ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Date -->
        <div>
            <label class="block mb-1 font-semibold text-slate-700">Date</label>
            <input type="date" name="date" value="{{ $schedule->date ?? old('date') }}" class="border rounded w-full px-3 py-2">
        </div>

        <!-- Time -->
        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block mb-1 font-semibold text-slate-700">Start Time</label>
                <input type="time" name="start_time" value="{{ $schedule->start_time ?? old('start_time') }}" class="border rounded w-full px-3 py-2">
            </div>
            <div class="flex-1">
                <label class="block mb-1 font-semibold text-slate-700">End Time</label>
                <input type="time" name="end_time" value="{{ $schedule->end_time ?? old('end_time') }}" class="border rounded w-full px-3 py-2">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Venue -->
        <div>
            <label class="block mb-1 font-semibold text-slate-700">Venue</label>
            <select name="venue_id" class="border rounded w-full px-3 py-2">
                @foreach($venues as $venue)
                    <option value="{{ $venue->id }}" {{ (isset($schedule) && $schedule->venue_id==$venue->id) ? 'selected' : '' }}>
                        {{ $venue->name }} ({{ $venue->location }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Lecturer -->
        <div>
            <label class="block mb-1 font-semibold text-slate-700">Lecturer</label>
            <select name="lecturer_id" class="border rounded w-full px-3 py-2">
                @foreach($lecturers as $lecturer)
                    <option value="{{ $lecturer->id }}" {{ (isset($schedule) && $schedule->lecturer_id==$lecturer->id) ? 'selected' : '' }}>
                        {{ $lecturer->lecturerName }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Students -->
    <div>
        <label class="block mb-1 font-semibold text-slate-700">Students</label>
        <select name="students[]" multiple class="border rounded w-full px-3 py-2">
            @foreach($students as $student)
                <option value="{{ $student->id }}" 
                    {{ isset($selectedStudents) && in_array($student->id, $selectedStudents) ? 'selected' : '' }}>
                    {{ $student->studentName }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-slate-400 mt-1">Hold Ctrl (Windows) or Cmd (Mac) to select multiple students.</p>
    </div>

    <button type="submit" class="px-6 py-3 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition shadow-md">
        {{ isset($schedule) ? 'Update Schedule' : 'Create Schedule' }}
    </button>
</form>
@endsection
