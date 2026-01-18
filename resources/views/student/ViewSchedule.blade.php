@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    {{-- Header (Same style as dashboard) --}}
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">
            My Schedule Sessions
        </h1>
        <p class="text-slate-500 font-medium">
            {{ $student->studentName }} • {{ $student->studentID }}
        </p>
    </div>

    {{-- Check if schedules exist --}}
    @if($schedules->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-5 rounded-2xl">
            No schedules have been assigned yet.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead class="bg-gray-100 text-center">
                    <tr>
                        <th class="px-4 py-2 border">Lecturer Name</th>
                        <th class="px-4 py-2 border">Venue</th>
                        <th class="px-4 py-2 border">Date</th>
                        <th class="px-4 py-2 border">Start Time</th>
                        <th class="px-4 py-2 border">End Time</th>
                        <th class="px-4 py-2 border">Status</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($schedules as $schedule)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $schedule->lecturer->lecturerName ?? 'N/A' }}</td>
                        <td class="border px-4 py-2">{{ $schedule->venue->venueName ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($schedule->session_date)->format('d M Y') }}</td>
                        <td class="border px-4 py-2">{{ $schedule->start_time ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $schedule->end_time ?? '-' }}</td>
                        <td class="border px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $schedule->status === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ $schedule->status ?? 'Scheduled' }}
                            </span>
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
