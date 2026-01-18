@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Schedule Details</h1>
        <p class="text-slate-500 font-medium">
            {{ $lecturer->lecturerName }} • {{ $lecturer->department->departmentName ?? 'Department' }}
        </p>
    </div>

    {{-- Session Details --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        
        {{-- Student Info --}}
        <div>
            <h2 class="text-xl font-bold text-slate-700 mb-2">Student Information</h2>
            <p><span class="font-semibold">Name:</span> {{ $schedule->student->studentName ?? 'N/A' }}</p>
            <p><span class="font-semibold">Matric ID:</span> {{ $schedule->student->studentID ?? '-' }}</p>
            <p><span class="font-semibold">Email:</span> {{ $schedule->student->email ?? '-' }}</p>
        </div>

        {{-- Session Info --}}
        <div>
            <h2 class="text-xl font-bold text-slate-700 mb-2">Session Information</h2>
            <p><span class="font-semibold">Document Type:</span> {{ ucfirst($schedule->type) }}</p>
            <p><span class="font-semibold">Date & Time:</span> 
                {{ \Carbon\Carbon::parse($schedule->session_date)->format('d M Y') }} 
                • {{ $schedule->session_time }}
            </p>
            <p><span class="font-semibold">Venue:</span> {{ $schedule->venue->venueName ?? 'TBA' }} ({{ $schedule->venue->location ?? '-' }}, Capacity: {{ $schedule->venue->capacity ?? '-' }})</p>
            
            {{-- Lecturers Assigned --}}
            <div>
                <h3 class="font-semibold mt-2">Lecturers Assigned:</h3>
                <ul class="list-disc pl-5">
                    @foreach($schedule->lecturers as $lec)
                        <li>{{ $lec->lecturerName }} ({{ ucfirst($lec->pivot->role) }})</li>
                    @endforeach
                </ul>
            </div>

            <p class="mt-2"><span class="font-semibold">Status:</span> 
                <span class="px-2 py-1 rounded-full text-xs font-semibold
                    {{ $schedule->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }}">
                    {{ ucfirst($schedule->status) }}
                </span>
            </p>
        </div>

        {{-- Optional Actions --}}
        <div class="flex gap-2 mt-4">
            <a href="{{ route('lecturer.schedules.index') }}" class="px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400">
                Back to Schedule List
            </a>
            @if($schedule->status !== 'completed')
            <form action="{{ route('lecturer.schedules.complete', $schedule->id) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Mark as Completed
                </button>
            </form>
            @endif
        </div>

    </div>
</div>
@endsection
