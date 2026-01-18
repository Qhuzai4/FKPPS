@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">
            My Schedule Sessions
        </h1>
        <p class="text-slate-500 font-medium">
            {{ $lecturer->lecturerName }} • {{ $lecturer->department->departmentName ?? 'Department' }}
        </p>
    </div>

    @if($schedules->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-6 rounded-2xl">
            You have no assigned schedule sessions yet.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead class="bg-gray-100 text-center">
                    <tr>
                        <th class="px-4 py-2 border">Student Name</th>
                        <th class="px-4 py-2 border">Matric ID</th>
                        <th class="px-4 py-2 border">Document Type</th>
                        <th class="px-4 py-2 border">Date & Time</th>
                        <th class="px-4 py-2 border">Venue</th>
                        <th class="px-4 py-2 border">Lecturers Assigned</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Detail</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($schedules as $schedule)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $schedule->student->studentName ?? 'N/A' }}</td>
                        <td class="border px-4 py-2">{{ $schedule->student->studentID ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ ucfirst($schedule->type) }}</td>
                        <td class="border px-4 py-2">
                            {{ \Carbon\Carbon::parse($schedule->session_date)->format('d M Y') }}
                            • {{ $schedule->session_time }}
                        </td>
                        <td class="border px-4 py-2">{{ $schedule->venue->venueName ?? '-' }}</td>
                        <td class="border px-4 py-2 text-left">
                            @foreach($schedule->lecturers as $lec)
                                {{ $lec->lecturerName }} ({{ ucfirst($lec->pivot->role) }})<br>
                            @endforeach
                        </td>
                        <td class="border px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $schedule->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('lecturer.schedules.show', $schedule->id) }}"
                               class="text-blue-600 hover:underline font-medium">
                               View Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $schedules->links() }}
        </div>
    @endif

</div>
@endsection
