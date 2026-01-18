@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Top Navigation & Header --}}
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            {{-- Link back to the main Lecturer dashboard --}}
            <a href="{{ route('lecturer.supervisees') }}" class="p-2 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left text-slate-500"></i>
            </a>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Progress Report</h1>
                <p class="text-slate-500 font-medium italic">Student: {{ $submission->student->studentName }} ({{ $submission->student->studentID }})</p>
            </div>
        </div>

        <button onclick="window.print()" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-slate-700 transition shadow-md no-print">
            <i class="fa-solid fa-print mr-2"></i> Print Report
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Column: Individual Examiner Marks --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Examiner Evaluation Details</h3>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Lecturer (Examiner)</th>
                            <th class="px-6 py-4 text-center">Score</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($submission->evaluations as $eval)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-slate-700 uppercase">DR. {{ $eval->examiner?->lecturerName ?? 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400 font-medium italic">{{ $eval->examiner?->lecturerEmail }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- Retrieve scores from the marking_data JSON --}}
                                <div class="text-lg font-black text-indigo-600">
                                    {{ $eval->marking_data['average_score'] ?? '0.0' }} <span class="text-xs text-slate-300">/ 5.0</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-lg text-[9px] font-black uppercase {{ $eval->status == 'Completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $eval->status }}
                                </span>
                            </td>
                        </tr>
                        @if($eval->comments)
                        <tr class="bg-slate-50/30">
                            <td colspan="3" class="px-6 py-4">
                                <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Feedback Provided:</p>
                                <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $eval->comments }}"</p>
                            </td>
                        </tr>
                        @endif
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center text-slate-400 italic text-sm">
                                No evaluations have been recorded for this student application yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Column: System Grade Summary --}}
        <div class="space-y-6">
            <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-xl shadow-slate-200">
                <h3 class="text-indigo-400 text-[10px] font-black uppercase tracking-widest mb-4">System Final Result</h3>

                @php
                    $avgScore = $submission->evaluations->avg('marking_data.average_score');
                @endphp

                <div class="mb-6">
                    <p class="text-slate-400 text-[10px] font-bold uppercase mb-1">Final Weighted Average</p>
                    <div class="text-5xl font-black">{{ number_format($avgScore ?? 0, 2) }}</div>
                </div>

                <div class="mb-8">
                    <p class="text-slate-400 text-[10px] font-bold uppercase mb-1">Performance Verdict</p>
                    <div class="text-xl font-black {{ ($avgScore ?? 0) >= 3.0 ? 'text-emerald-400' : 'text-rose-400' }}">
                        {{ ($avgScore ?? 0) >= 3.0 ? 'QUALIFIED / PASS' : 'REQUIRES REVISION' }}
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-800 text-[10px] text-slate-500 leading-relaxed italic">
                    This grade is calculated automatically by the system based on the average of all completed examiner evaluations.
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h4 class="text-slate-800 font-black text-xs uppercase mb-3">Submission Info</h4>
                <div class="space-y-3">
                    <div class="flex justify-between text-[11px]">
                        <span class="text-slate-400 font-medium">Type:</span>
                        <span class="text-slate-700 font-bold uppercase">{{ $submission->submission_type }}</span>
                    </div>
                    <div class="flex justify-between text-[11px]">
                        <span class="text-slate-400 font-medium">Date Scheduled:</span>
                        <span class="text-slate-700 font-bold">{{ $submission->evaluations->first()?->schedule?->date ?? 'TBA' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
