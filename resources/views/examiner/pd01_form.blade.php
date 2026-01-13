@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="mb-8">
        <span class="text-[10px] font-black uppercase text-indigo-600 tracking-widest">UMP (IPS) PD-01</span>
        <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Proposal Defense Examiner’s Report</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-8">
        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Section I: Student Particulars</h3>
        <div class="grid grid-cols-2 gap-y-4 text-sm">
            <div class="font-bold text-slate-500 uppercase tracking-wider text-[10px]">Student Name:</div>
            <div class="font-black text-slate-800 uppercase">{{ $evaluation->submission->student->studentName }}</div>
            <div class="font-bold text-slate-500 uppercase tracking-wider text-[10px]">Thesis Title:</div>
            <div class="italic text-slate-700">{{ $evaluation->submission->title }}</div>
        </div>
    </div>

    {{-- FIX 1: Remove the $id parameter from the route helper --}}
    <form action="{{ route('examiner.store_marking') }}" method="POST" class="space-y-6">
        @csrf
        {{-- FIX 2: Pass evaluation_id as a hidden input --}}
        <input type="hidden" name="evaluation_id" value="{{ $evaluation->evaluation_id }}">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Section II: Comments for Research Proposal</h3>

            <div class="space-y-4">
                @for($i = 1; $i <= 5; $i++)
                <div>
                    <label class="block text-[10px] font-black text-slate-600 uppercase tracking-widest mb-2">Comments for Chapter {{ $i }}</label>
                    {{-- Added 'required' to ensure the examiner provides feedback --}}
                    <textarea name="chapter{{ $i }}" rows="3" required
                              class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm p-4 focus:ring-indigo-500 outline-none"
                              placeholder="State your comments for Chapter {{ $i }}..."></textarea>
                </div>
                @endfor
            </div>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black uppercase tracking-widest text-[10px] shadow-lg hover:bg-indigo-500 transition-all">
            Submit PD-01 Report
        </button>
    </form>
</div>
@endsection
