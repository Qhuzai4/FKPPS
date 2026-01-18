@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Evaluation Results</h1>
        <p class="text-sm text-slate-500">Review feedback from your assigned examiners for <strong>{{ $submission->title ?? 'your submission' }}</strong>.</p>
    </div>

    @if(!$submission || $submission->evaluations->isEmpty())
        <div class="bg-white p-12 text-center rounded-3xl border border-slate-200">
            <p class="text-slate-400">Your evaluations are currently being processed. Please check back later.</p>
        </div>
    @else
        {{-- Display Individual Examiner Feedback --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            @foreach($submission->evaluations as $index => $evaluation)
                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-1">Examiner {{ $index + 1 }}</h3>
                            <p class="text-sm font-bold text-slate-800">{{ $evaluation->examiner->lecturerName ?? 'Faculty Examiner' }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                            {{ ($evaluation->marking_data['recommendation'] ?? '') === 'Passed' ? 'bg-green-50 text-green-600' : 'bg-rose-50 text-rose-600' }}">
                            {{ $evaluation->marking_data['recommendation'] ?? 'Completed' }}
                        </span>
                    </div>

                    <div class="flex-grow">
                        <label class="text-[9px] font-black uppercase text-slate-400 tracking-widest block mb-2">Examiner Comments</label>
                        <p class="text-sm text-slate-600 leading-relaxed italic bg-slate-50 p-4 rounded-2xl mb-6">
                            {{-- Displays summary from JSON if main comments column is empty --}}
                            "{{ $evaluation->comments ?? $evaluation->marking_data['final_comments'] ?? $evaluation->marking_data['chapter1'] ?? 'No detailed feedback provided.' }}"
                        </p>
                    </div>

                    {{-- NEW: Button to review the full assessment breakdown --}}
                    <div class="mt-4">
                        <a href="{{ route('student.view_report', $evaluation->evaluation_id) }}"
                           class="inline-block w-full text-center bg-indigo-50 text-indigo-700 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition">
                           <i class="fa-solid fa-file-lines mr-1"></i> View Detailed Report
                        </a>
                    </div>

                    {{-- Show Rubric Average if available (Pre-Viva) --}}
                    @if(isset($evaluation->marking_data['average_score']))
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Rubric Score:</span>
                            <span class="text-sm font-black text-indigo-600">{{ $evaluation->marking_data['average_score'] }} / 5.0</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Overall Decision & Revision Logic --}}
        @php
            $resubmitRequired = $submission->evaluations->contains(fn($e) => ($e->marking_data['recommendation'] ?? '') === 'Resubmit');
        @endphp

        @if($resubmitRequired)
            <div class="bg-rose-50 border border-rose-100 p-8 rounded-3xl">
                <div class="flex items-start gap-4 mb-6">
                    <div class="bg-rose-600 text-white p-2 rounded-lg">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-rose-900 uppercase tracking-tight">Action Required: Revision Needed</h3>
                        <p class="text-sm text-rose-700">Please upload your revised thesis and presentation slides below based on the examiner feedback.</p>
                    </div>
                </div>

                <form action="{{ route('student.submit_revision', $submission->submission_id) }}"
                    method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Revised Thesis Input --}}
                        <div>
                            <label class="block text-[10px] font-black uppercase text-rose-400 mb-2">Revised Thesis (PDF)</label>
                            <input type="file" name="revised_thesis" required
                                class="w-full p-3 bg-white border border-rose-200 rounded-xl text-xs file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-rose-50 file:text-rose-700">
                        </div>

                        {{-- Revised Slides Input --}}
                        <div>
                            <label class="block text-[10px] font-black uppercase text-rose-400 mb-2">Revised Slides (PDF/PPTX)</label>
                            <input type="file" name="revised_slides" required
                                class="w-full p-3 bg-white border border-slate-200 rounded-xl text-xs file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-emerald-50 file:text-emerald-700">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-rose-600 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-rose-700 transition shadow-lg shadow-rose-200">
                        Submit All Revised Documents
                    </button>
                </form>
            </div>
        @else
            <div class="bg-green-50 border border-green-100 p-8 rounded-3xl text-center">
                <div class="bg-green-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3 class="text-lg font-black text-green-900 uppercase tracking-tight">Congratulations!</h3>
                <p class="text-sm text-green-700">Both examiners have recommended your work for the next phase.</p>
            </div>
        @endif
    @endif
</div>
@endsection
