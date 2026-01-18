@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Pending Examiner Appointments</h1>
        <p class="text-sm text-slate-500">Appoint examiners and allocate presentation sessions to finalize the schedule.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4">Student & Thesis</th>
                    <th class="px-6 py-4">Nominated Examiners</th>
                    <th class="px-6 py-4">Session Allocation</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{-- FIX: Loop through grouped proposals by submission ID to avoid collection error --}}
                @forelse($proposals as $submissionId => $group)
                {{-- Access the first item in the group for common student/thesis info --}}
                @php $first = $group->first(); @endphp

                <tr class="hover:bg-slate-50/50 transition">
                    {{-- Student & Thesis Column --}}
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-800">{{ $first->submission->student->studentName ?? 'Unknown Student' }}</p>
                        <p class="text-[11px] text-slate-500 italic truncate max-w-xs">{{ $first->submission->title }}</p>
                        <span class="inline-block mt-2 px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[9px] font-black uppercase">
                            {{ $first->schedule->type ?? 'Defense' }}
                        </span>
                    </td>

                    {{-- MERGED: Nominated Examiners Column --}}
                    <td class="px-6 py-4">
                        @foreach($group as $proposal)
                            <div class="flex items-center gap-2 mb-2 last:mb-0">
                                <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-[10px]">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-700">{{ $proposal->lecturer->lecturerName }}</p>
                                    <p class="text-[8px] text-slate-400 font-bold uppercase tracking-tighter">{{ $proposal->lecturer->expertise }}</p>
                                </div>
                            </div>
                        @endforeach
                    </td>

                    {{-- SINGLE Form: Finalize all examiners for this student at once --}}
                    <form action="{{ route('manager.finalize_bulk', $submissionId) }}" method="POST">
                        @csrf
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">
                                <input type="date" name="date" required
                                       class="text-[10px] p-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-indigo-500 outline-none">
                                <div class="flex gap-2">
                                    <input type="time" name="time" required
                                           class="text-[10px] p-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-indigo-500 outline-none w-full">
                                    <input type="text" name="venue" placeholder="Enter Venue" required
                                           class="text-[10px] p-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-indigo-500 outline-none w-full">
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition">
                                Finalize Appointment
                            </button>
                        </td>
                    </form>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-slate-400 text-sm font-bold uppercase tracking-widest">
                        No pending examiner requests.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
