@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    {{-- Navigation and Header --}}
    <div class="mb-8 flex justify-between items-end">
        <div>
            <a href="{{ route('student.results') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-indigo-600 mb-4 inline-block">
                <i class="fa-solid fa-arrow-left mr-1"></i> Back to Results
            </a>
            <h1 class="text-2xl font-black text-slate-800">Detailed Examiner Report</h1>
            <p class="text-sm text-slate-500">Evaluation by <strong>{{ $evaluation->examiner->lecturerName ?? 'Faculty Examiner' }}</strong></p>
        </div>
        <div class="text-right">
            <span class="text-[10px] font-black uppercase text-slate-400 block mb-1">Result</span>
            <span class="px-4 py-2 rounded-xl text-xs font-black uppercase {{ ($evaluation->marking_data['recommendation'] ?? '') === 'Passed' ? 'bg-green-600 text-white' : 'bg-rose-600 text-white' }}">
                {{ $evaluation->marking_data['recommendation'] ?? 'Completed' }}
            </span>
        </div>
    </div>

    {{-- Render Content based on Submission Type --}}
    @if($evaluation->submission->submission_type === 'Proposal Defense')
        {{-- PD-01 Chapter Feedback Layout --}}
        <div class="space-y-6">
            @for($i = 1; $i <= 5; $i++)
                <div class="bg-white p-6 rounded-2xl border border-slate-200">
                    <h4 class="text-[10px] font-black uppercase text-indigo-600 mb-2">Chapter {{ $i }} Feedback</h4>
                    <p class="text-sm text-slate-600 leading-relaxed italic">
                        "{{ $evaluation->marking_data['chapter' . $i] ?? 'No specific comments provided for this chapter.' }}"
                    </p>
                </div>
            @endfor
        </div>
    @else
        {{-- PV-01 Rubric Scoring Layout --}}
        <div class="space-y-4">
            @php
                $sections = ['Abstract', 'Introduction', 'Literature Review', 'Methodology', 'Results', 'Conclusion'];
            @endphp

            @foreach($sections as $section)
                @php $slug = Str::slug($section, '_'); @endphp
                <div class="bg-white p-6 rounded-2xl border border-slate-200 flex justify-between items-center gap-8 shadow-sm">
                    <div class="flex-grow">
                        <h4 class="text-[10px] font-black uppercase text-indigo-600 mb-1">{{ $section }}</h4>
                        <p class="text-xs text-slate-500 italic">
                            "{{ $evaluation->marking_data[$slug . '_comment'] ?? 'No comment provided.' }}"
                        </p>
                    </div>
                    <div class="text-right min-w-[80px]">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase">Score</span>
                        <span class="text-lg font-black text-slate-800">{{ $evaluation->marking_data[$slug . '_score'] ?? '-' }} / 5</span>
                    </div>
                </div>
            @endforeach

            {{-- Final Overall Comments for PV-01 --}}
            <div class="bg-indigo-50 p-6 rounded-2xl border border-indigo-100 mt-6">
                <h4 class="text-[10px] font-black uppercase text-indigo-700 mb-2">Final Overall Evaluator Remarks</h4>
                <p class="text-sm text-slate-700 leading-relaxed">
                    {{ $evaluation->marking_data['final_comments'] ?? 'No final summary provided.' }}
                </p>
            </div>
        </div>
    @endif
</div>
@endsection
