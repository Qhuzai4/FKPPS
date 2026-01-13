@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex justify-between items-end mb-8">
        <div>
            <span class="text-[10px] font-black uppercase text-indigo-600 tracking-widest">MyStudyHub Results</span>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Evaluation Report</h1>
        </div>
        @if($evaluation)
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase">Recommendation</p>
                <span class="text-lg font-black {{ ($evaluation->marking_data['recommendation'] ?? '') == 'Passed' ? 'text-emerald-500' : 'text-rose-500' }}">
                    {{ strtoupper($evaluation->marking_data['recommendation'] ?? 'Completed') }}
                </span>
            </div>
        @endif
    </div>

    @if($evaluation)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Sidebar: Summary --}}
            <div class="space-y-6">
                @if($evaluation->submission->submission_type === 'Pre-Viva')
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-4">Score Summary</p>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-bold text-slate-600">Average Grade</span>
                        <span class="text-xl font-black text-slate-800">{{ $evaluation->marking_data['average_score'] ?? '0' }} / 5.0</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <div class="bg-indigo-600 h-full" style="width: {{ (($evaluation->marking_data['average_score'] ?? 0) / 5) * 100 }}%"></div>
                    </div>
                </div>
                @else
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Submission Type</p>
                    <span class="text-sm font-black text-slate-800 uppercase tracking-tight">Proposal Defense</span>
                </div>
                @endif

                <div class="bg-slate-900 p-6 rounded-3xl text-white">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-4">Examiner's Final Word</p>
                    <p class="text-sm italic leading-relaxed text-slate-300">
                        "{{ $evaluation->marking_data['final_comments'] ?? 'Evaluation finalized.' }}"
                    </p>
                </div>
            </div>

            {{-- Right Content: Detailed Feedback & Revision Form --}}
            <div class="lg:col-span-2 space-y-4">
                @if($evaluation->submission->submission_type === 'Pre-Viva')
                    @php
                        $criteria = [
                            'abstract' => '1. Abstract (PLO1)',
                            'intro' => '2. Introduction',
                            'lit_review' => '3. Literature Review',
                            'methodology' => '4. Methodology (PLO6)',
                            'results' => '5. Results & Discussion',
                            'conclusion' => '6. Conclusion & Recommendation'
                        ];
                    @endphp

                    @foreach($criteria as $key => $label)
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-xs font-black text-slate-800 uppercase">{{ $label }}</h4>
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black">
                                Score: {{ $evaluation->marking_data[$key.'_score'] ?? 0 }} / 5
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                            {{ $evaluation->marking_data[$key.'_comment'] ?? 'No specific comments provided.' }}
                        </p>
                    </div>
                    @endforeach
                @else
                    @for($i = 1; $i <= 5; $i++)
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                        <h4 class="text-xs font-black text-slate-800 uppercase mb-3">Chapter {{ $i }} Feedback</h4>
                        <p class="text-xs text-slate-500 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                            {{ $evaluation->marking_data['chapter' . $i] ?? 'No comments for this chapter.' }}
                        </p>
                    </div>
                    @endfor
                @endif

                {{-- FIXED: Revision Required section now correctly placed inside the right column --}}
                @if(($evaluation->marking_data['recommendation'] ?? '') === 'Resubmit')
                <div class="mt-8 bg-rose-50 border border-rose-200 rounded-3xl p-8 shadow-sm">
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 bg-rose-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-file-upload text-white text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-black text-rose-900 uppercase tracking-tight">Revision Required</h3>
                            <p class="text-sm text-rose-700 mt-1 mb-6">Based on examiner feedback, please upload your revised thesis/proposal below.</p>

                            {{-- Ensure route name matches your web.php --}}
                            <form action="{{ route('student.submit_revision', $evaluation->submission->submission_id) }}"
                                  method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4">
                                @csrf
                                <input type="file" name="revised_file" required
                                       class="flex-1 bg-white border border-rose-200 rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-rose-500 outline-none">
                                <button type="submit" class="bg-rose-600 text-white px-8 py-3 rounded-xl font-black uppercase text-[10px] shadow-lg hover:bg-rose-700 transition-all whitespace-nowrap">
                                    Submit Revision
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div> {{-- End lg:col-span-2 --}}
        </div> {{-- End grid --}}
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-20 text-center">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <h3 class="text-lg font-black text-slate-800">No Results Available</h3>
            <p class="text-sm text-slate-400 mt-1">Your evaluation is still being processed by the appointed examiner.</p>
        </div>
    @endif
</div>
@endsection
