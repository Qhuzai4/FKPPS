@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Presentation Schedule</h1>
            <p class="text-sm text-slate-500">View your confirmed details or book an available slot.</p>
        </div>

        @if($schedules->isEmpty())
            <a href="{{ route('student.available_schedules') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase rounded-xl transition shadow-lg shadow-indigo-100 flex items-center gap-2">
                <i class="fa-solid fa-calendar-plus"></i> Book Presentation Slot
            </a>
        @endif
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
                    <td class="px-6 py-4 text-sm text-slate-500 italic">
                        {{ $schedule->venue }}
                    </td>
                    <td class="px-6 py-4">
                        @forelse($schedule->evaluations as $evaluation)
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                <span class="text-[11px] font-bold text-slate-700">{{ $evaluation->examiner->lecturerName }}</span>
                            </div>
                        @empty
                            <span class="text-[10px] text-slate-400 uppercase font-black tracking-tighter">Awaiting Nomination</span>
                        @endforelse
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-calendar-xmark text-4xl text-slate-200 mb-4"></i>
                            <p class="text-slate-400 text-sm font-medium">No confirmed presentation schedules found.</p>
                            <p class="text-slate-300 text-[10px] mt-1">Please book a slot to begin the examiner nomination process.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
