@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Lecturer Dashboard</h1>
        <p class="text-slate-500 font-medium">Welcome back, {{ $lecturer->lecturerName }}.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center gap-4 mb-4">
                <div class="bg-indigo-50 text-indigo-600 p-3 rounded-xl">
                    <i class="fa-solid fa-id-card text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Department</p>
                    <p class="text-sm font-bold text-slate-700">{{ $lecturer->department->departmentName ?? 'Software Engineering' }}</p>
                </div>
            </div>
            <div class="pt-4 border-t border-slate-50">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Expertise</p>
                <p class="text-xs font-medium text-slate-600 italic">{{ $lecturer->expertise }}</p>
            </div>
        </div>

        <div class="md:col-span-2 bg-indigo-600 rounded-2xl shadow-lg p-8 relative overflow-hidden flex items-center">
            <div class="relative z-10">
                <h2 class="text-white text-xl font-bold mb-2">Postgraduate Presentation System</h2>
                <p class="text-indigo-100 text-sm max-w-md">Use the menu above to manage your supervisees, review research submissions, and conduct student assessments.</p>
            </div>
            <i class="fa-solid fa-graduation-cap absolute -right-4 -bottom-4 text-white opacity-10 text-9xl rotate-12"></i>
        </div>
    </div>

    <!-- Manage Schedules Card -->
    <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-indigo-100 p-3 rounded-lg text-indigo-600 text-2xl">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>
        <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">My Schedules</h3>
        <p class="text-gray-500 text-sm mt-2">View all your assigned schedules including students, venues, and times.</p>
        <a href="{{ route('lecturer.schedules.index') }}" 
        class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
            Go to Schedules
        </a>
    </div>
</div>
@endsection
