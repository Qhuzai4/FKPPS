@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Evaluation Form: {{ $submission->title }}</h1>

    <form action="{{ route('lecturer.submit_evaluation', $evaluation->evaluation_id) }}" method="POST">
        @csrf
        <div class="mb-6">
            <label class="block text-sm font-bold text-slate-700 mb-2">Numerical Mark (0-100)</label>
            <input type="number" name="score" min="0" max="100" required class="w-full rounded-xl border-slate-200">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-bold text-slate-700 mb-2">Qualitative Feedback / Comments</label>
            <textarea name="comments" rows="5" required class="w-full rounded-xl border-slate-200" placeholder="Enter detailed feedback here..."></textarea>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-500 transition">
            Submit Final Evaluation
        </button>
    </form>
</div>
@endsection
