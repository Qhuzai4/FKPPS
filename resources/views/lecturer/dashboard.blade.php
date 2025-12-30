@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-900">Lecturer Dashboard</h1>
    <p class="text-gray-600 font-medium">Department: {{ $lecturer->department->departmentName ?? 'N/A' }}</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-bold text-gray-800">My Supervised Students</h2>
        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">
            Total: {{ $myStudents->count() }}
        </span>
    </div>

    <table class="w-full text-left">
        <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
            <tr>
                <th class="px-6 py-4">Student Name</th>
                <th class="px-6 py-4">Matric ID</th>
                <th class="px-6 py-4">Program</th>
                <th class="px-6 py-4">Presentation Status</th>
                <th class="px-6 py-4 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($myStudents as $student)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $student->studentName }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $student->studentID }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $student->program->programCode ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        {{-- Logic for status badges --}}
                        @php
                            // For now, we use a placeholder status.
                            // Later, this will come from your 'presentations' table.
                            $status = 'Ready';
                        @endphp

                        @if($status == 'Ready')
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-200">
                                <i class="fa-solid fa-check-circle mr-1"></i> Ready for Viva
                            </span>
                        @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full border border-yellow-200">
                                <i class="fa-solid fa-spinner fa-spin mr-1"></i> Research in Progress
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                            View Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-users-slash text-4xl mb-3 block"></i>
                        You are not currently supervising any students.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
