@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Presentation Assessments</h1>
        <p class="text-slate-500 font-medium">Propose to act as an examiner for upcoming postgraduate sessions or input scores for approved sessions.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Available Sessions</h3>
        </div>

        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Student Name</th>
                    <th class="px-6 py-4">Presentation Type</th>
                    <th class="px-6 py-4">Scheduled Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($availableSchedules as $schedule)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-bold text-slate-700">
                            {{ $schedule->student->studentName }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase bg-indigo-50 text-indigo-600">
                                {{ $schedule->type ?? 'Viva Voce' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $schedule->date }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            {{-- Proposal Logic --}}
                            <form action="{{ route('lecturer.propose', $schedule->scheduleID) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                                    Propose to Examine
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <p class="text-slate-400 font-medium italic">No upcoming presentation sessions available for nomination.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
