@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Manager Dashboard</h1>
        <p class="text-sm text-slate-500">Overview of the Postgraduate System registrations and presentation status.</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('manager.report') }}"
        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-md">
            <i class="fa-solid fa-chart-line mr-2"></i>
            View Full Reports
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 p-3 rounded-lg text-blue-600 text-2xl">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Action Required</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Account Validations</h3>
            <p class="text-gray-500 text-sm mt-2">Manage pending registration requests from students and staff.</p>
            <a href="{{ route('manager.approvals') }}" class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                Verify Users
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-purple-100 p-3 rounded-lg text-purple-600 text-2xl">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
        </div>
        <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Lecturers</h3>
        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Lecturer::count() }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-green-100 p-3 rounded-lg text-green-600 text-2xl">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>
        <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Students</h3>
        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Student::count() }}</p>
    </div>
</div>
@endsection
