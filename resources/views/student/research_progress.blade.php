@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Research Progress</h1>
        <p class="text-sm text-slate-500">Track your milestones and upload your presentation materials for evaluation.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-8">
        <h3 class="text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-6">New Presentation Submission</h3>

        <form action="{{ route('student.submit_presentation') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Presentation Title</label>
                <input type="text" name="title" required class="w-full mt-1 p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Abstract / Summary</label>
                <textarea name="abstract" required rows="3" class="w-full mt-1 p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Submission Type</label>
                    <select name="submission_type" required class="w-full mt-1 p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        <option value="Proposal Defense">Proposal Defense</option>
                        <option value="Pre-Viva">Pre-Viva</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Topic Area</label>
                    <select name="topic_area" required class="w-full mt-1 p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        <option value="Software Engineering">Software Engineering</option>
                        <option value="Artificial Intelligence">Artificial Intelligence</option>
                        <option value="Cybersecurity">Cybersecurity</option>
                        <option value="Data Science">Data Science</option>
                    </select>
                </div>
            </div>

            {{-- UPDATED: Dual File Upload for Thesis and Slides --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                {{-- Thesis Upload --}}
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Thesis Document (PDF Only)</label>
                    <input type="file" name="thesis_file" accept=".pdf" required
                           class="w-full mt-1 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-indigo-50 file:text-indigo-700">
                </div>

                {{-- Presentation Slides Upload --}}
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Presentation Slides (PDF/PPTX)</label>
                    <input type="file" name="slides_file" accept=".pdf,.pptx" required
                           class="w-full mt-1 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-emerald-50 file:text-emerald-700">
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 transition shadow-lg shadow-indigo-200">
                Submit for Evaluation
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Date Submitted</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($submissions as $submission)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-xs font-bold text-slate-700 uppercase tracking-widest">
                        {{ $submission->submission_type ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $submission->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                            {{ $submission->status === 'Evaluated' ? 'bg-green-50 text-green-600' : 'bg-blue-50 text-blue-600' }}">
                            {{ $submission->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-slate-400 text-sm">No submissions found. Please upload your work above.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
