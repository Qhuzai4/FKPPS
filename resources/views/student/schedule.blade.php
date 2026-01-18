@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">My Presentation Schedule</h1>
        <p class="text-sm text-slate-500">View your finalized presentation details as assigned by the Postgraduate Manager.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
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
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fa-regular fa-calendar text-slate-400"></i> {{ $schedule->date }}
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-regular fa-clock text-slate-400"></i> {{ $schedule->time }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500 italic uppercase">
                            {{ $schedule->venue }}
                        </td>
                        {{-- resources/views/student/schedule.blade.php --}}

                        <td class="px-6 py-4">
                            {{-- Check if any evaluation records exist for this schedule --}}
                            @if($schedule->evaluations && $schedule->evaluations->count() > 0)
                                <div class="flex flex-col gap-2">
                                    @foreach($schedule->evaluations as $evaluation)
                                        <div class="flex items-center gap-2">
                                            <div class="w-1.5 h-1.5 rounded-full bg-indigo-500"></div>
                                            <span class="text-[10px] font-black uppercase text-slate-700 tracking-tight">
                                                {{-- Access the lecturer name through the examiner relationship --}}
                                                {{ $evaluation->examiner->lecturerName ?? 'Examiner Assigned' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                {{-- Status appears in red/pulse when count is 0 --}}
                                <div class="flex items-center gap-2 text-rose-400">
                                    <i class="fa-solid fa-circle-dot text-[8px] animate-pulse"></i>
                                    <span class="text-[10px] font-black uppercase tracking-widest">Awaiting Nomination</span>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-hourglass-start text-4xl text-slate-200 mb-4"></i>
                                <p class="text-slate-400 text-sm font-medium">No confirmed schedule yet.</p>
                                <p class="text-slate-300 text-[10px] mt-1">Your schedule will appear here once the Manager has finalized your session.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
