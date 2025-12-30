@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-900">Student Dashboard</h1>
    <p class="text-gray-600">Manage your postgraduate presentation progress.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fa-solid fa-id-card text-blue-500 mr-2"></i> My Academic Profile
        </h3>
        <div class="space-y-3 text-sm text-gray-700">
            <p><span class="font-semibold">Name:</span> {{ $student->studentName }}</p>
            <p><span class="font-semibold">Matric ID:</span> {{ $student->studentID }}</p>
            <p><span class="font-semibold">Program:</span> {{ $student->program->programName }}</p>
            <p><span class="font-semibold">Supervisor:</span> {{ $student->supervisor->lecturerName }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fa-solid fa-bolt text-yellow-500 mr-2"></i> Quick Actions
        </h3>
        <div class="grid grid-cols-1 gap-3">
            <button class="w-full py-2 bg-blue-50 text-blue-700 rounded-lg font-medium hover:bg-blue-100 transition">
                View Presentation Schedule
            </button>
            <button class="w-full py-2 bg-purple-50 text-purple-700 rounded-lg font-medium hover:bg-purple-100 transition">
                Submit Research Progress
            </button>
        </div>
    </div>
</div>
@endsection
