@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Presentation Schedule</h1>
        <p class="text-sm text-slate-500">View your confirmed presentation details and appointed examiners.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Date & Time</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Venue</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Examiners</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($schedules as $schedule)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black uppercase">
                            {{ $schedule->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                        <i class="fa-regular fa-calendar mr-2 text-slate-400"></i>{{ $schedule->date }} <br>
                        <i class="fa-regular fa-clock mr-2 text-slate-400"></i>{{ $schedule->time }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 italic">
                        {{ $schedule->venue }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $evaluations = \App\Models\Evaluation::where('submission_id', $schedule->scheduleID)->get();
                        @endphp

                        @forelse($evaluations as $evaluation)
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <span class="text-[11px] font-bold text-slate-700">
                                    {{ $evaluation->examiner->lecturerName ?? 'Examiner Appointed' }}
                                </span>
                            </div>
                        @empty
                            <span class="text-[10px] text-slate-400 uppercase font-bold">Awaiting Manager Finalization</span>
                        @endforelse
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                        No confirmed presentation schedules found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
