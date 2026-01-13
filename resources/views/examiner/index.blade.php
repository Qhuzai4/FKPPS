@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Examiner Dashboard</h1>
        <p class="text-sm text-slate-500">Manage your assigned student evaluations and marking reports.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Student</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Thesis Title</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($evaluations as $eval)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-700">{{ $eval->submission->student->studentName }}</div>
                        <div class="text-[10px] text-slate-400 uppercase font-medium">ID: {{ $eval->submission->submitter_id }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 italic">{{ $eval->submission->title }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                            {{ $eval->submission->submission_type ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-[10px] font-bold uppercase {{ $eval->status == 'Completed' ? 'text-green-500' : 'text-amber-500' }}">
                            {{ $eval->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($eval->status == 'Pending')
                            <a href="{{ route('examiner.evaluate', $eval->evaluation_id) }}"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase">
                                Start Evaluation
                            </a>
                        @else
                            <button disabled class="bg-slate-100 text-slate-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase">
                                Completed
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm italic">No evaluations currently assigned.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
