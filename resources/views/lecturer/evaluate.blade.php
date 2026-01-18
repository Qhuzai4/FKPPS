@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('lecturer.examiner_portal') }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition mb-4 inline-block">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Dashboard
        </a>
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Student Evaluation Form</h1>

        <div class="mt-4 p-6 bg-slate-50 rounded-2xl border border-slate-100">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Assessing Student</p>
            <p class="text-lg font-bold text-slate-800">{{ $evaluation->submission->student->studentName }}</p>
            <p class="text-sm text-slate-500 italic mt-1">
                Type: <span class="text-indigo-600 font-bold">{{ $evaluation->submission->submission_type }}</span>
            </p>
        </div>
    </div>

    {{-- File Review Section --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        @if($evaluation->submission->thesis_file)
            <a href="{{ asset('storage/' . $evaluation->submission->thesis_file) }}" target="_blank"
               class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl hover:bg-indigo-50 transition group">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-600">Thesis Document</span>
                <i class="fa-solid fa-file-pdf text-indigo-600"></i>
            </a>
        @endif
        @if($evaluation->submission->slides_file)
            <a href="{{ asset('storage/' . $evaluation->submission->slides_file) }}" target="_blank"
               class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl hover:bg-emerald-50 transition group">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-600">Presentation Slides</span>
                <i class="fa-solid fa-file-powerpoint text-emerald-600"></i>
            </a>
        @endif
    </div>

    {{-- DYNAMIC FORM START --}}
    <form action="{{ route('lecturer.submit_evaluation', $evaluation->evaluation_id) }}" method="POST">
        @csrf

        @if($evaluation->submission->submission_type === 'Proposal Defense')
            {{-- PD-01 FIELDS: Chapter Feedback --}}
            <h3 class="text-xs font-black uppercase tracking-widest text-indigo-600 mb-6 border-b pb-2">PD-01: Chapter Assessment</h3>
            @for ($i = 1; $i <= 5; $i++)
            <div class="mb-6">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Chapter {{ $i }} Feedback</label>
                <textarea name="chapter{{ $i }}" rows="3" required
                          class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                          placeholder="Comments for Chapter {{ $i }}..."></textarea>
            </div>
            @endfor
        @else
            {{-- PV-01 FIELDS: Rubric Scores --}}
            <h3 class="text-xs font-black uppercase tracking-widest text-indigo-600 mb-6 border-b pb-2">PV-01: Rubric Scoring</h3>

            @php $sections = ['Abstract', 'Introduction', 'Literature Review', 'Methodology', 'Results', 'Conclusion']; @endphp

            @foreach($sections as $section)
            <div class="mb-8 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">{{ $section }} Assessment</label>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-1">
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-1">Score (1-5)</label>
                        <input type="number" name="{{ Str::slug($section, '_') }}_score" min="1" max="5" required
                               class="w-full p-3 rounded-xl border-slate-200 text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-1">Qualitative Comment</label>
                        <input type="text" name="{{ Str::slug($section, '_') }}_comment" required
                               class="w-full p-3 rounded-xl border-slate-200 text-sm">
                    </div>
                </div>
            </div>
            @endforeach

            <div class="mb-8">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Final Overall Comments</label>
                <textarea name="final_comments" rows="4" required class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm"></textarea>
            </div>
        @endif

        <button type="submit" class="w-full bg-indigo-600 text-white text-xs font-black uppercase tracking-widest py-5 rounded-2xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
            Submit Final Assessment
        </button>
    </form>
</div>
@endsection
