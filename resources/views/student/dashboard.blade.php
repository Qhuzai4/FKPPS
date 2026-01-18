@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Student Dashboard</h1>
        <p class="text-slate-500 font-medium">Welcome, {{ $student->studentName }}. View your academic status below.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center gap-4 mb-6">
                <div class="bg-indigo-50 text-indigo-600 p-3 rounded-xl">
                    <i class="fa-solid fa-user-graduate text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Matric ID</p>
                    <p class="text-sm font-bold text-slate-700">{{ $student->studentID }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Program</p>
                    <p class="text-xs font-bold text-slate-600">{{ $student->program->programName ?? 'Postgraduate Studies' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Supervisor</p>
                    <p class="text-xs font-bold text-slate-600">{{ $student->lecturer->lecturerName ?? 'Not Assigned' }}</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-slate-800 rounded-2xl shadow-lg p-8 relative overflow-hidden flex items-center">
            <div class="relative z-10">
                <h2 class="text-white text-xl font-bold mb-2">Ready to submit your progress?</h2>
                <p class="text-slate-400 text-sm max-w-md mb-6">Keep your supervisor updated by uploading your latest research documents in the Progress module.</p>
                <a href="{{ route('student.progress') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-indigo-500 transition shadow-md inline-block">
                    Go to Research Progress
                </a>
            </div>
            <i class="fa-solid fa-file-arrow-up absolute -right-4 -bottom-4 text-white opacity-5 text-9xl -rotate-12"></i>
        </div>

        <!-- New Student Schedule Card -->
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition mt-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-indigo-100 p-3 rounded-lg text-indigo-600 text-2xl">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">My Schedules</h3>
            <p class="text-gray-500 text-sm mt-2">View all your upcoming schedules, including supervisors, venues, and times.</p>
            <a href="{{ route('student.index') }}" class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                Go to Schedules
            </a>
        </div>
    </div>
</div>
@endsection
