@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">My Supervised Students</h1>
        <p class="text-slate-500">List of postgraduate students currently under your supervision.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Student List</h3>
            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-[10px] font-black">
                Total: {{ $myStudents->count() }}
            </span>
        </div>

        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Student Name</th>
                    <th class="px-6 py-4">Matric ID</th>
                    <th class="px-6 py-4">Program</th>
                    <th class="px-6 py-4">Presentation Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($myStudents as $student)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $student->studentName }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $student->studentID }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $student->program->programName ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-amber-50 text-amber-600">Pending Presentation</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($student->latestSubmission)
                                <a href="{{ route('lecturer.view_progress', $student->latestSubmission->submission_id) }}"
                                class="text-indigo-600 hover:text-indigo-900 font-bold text-xs uppercase tracking-tighter">
                                    View Progress
                                </a>
                            @else
                                <span class="text-slate-300 font-bold text-[10px] uppercase italic">No Submission</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-users-slash text-slate-300 text-4xl mb-4"></i>
                                <p class="text-slate-400 font-medium">You are not currently supervising any students.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
