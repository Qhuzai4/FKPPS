@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 scale-95 origin-top">
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('manager.dashboard') }}" class="p-2 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left text-slate-600"></i>
            </a>
            <div>
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">Pending User Registrations</h1>
                <p class="text-xs text-slate-500">Review and authorize new accounts for students and Lecturers.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-tight">Registration Requests</h3>
        </div>

        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 font-bold">
                <tr>
                    <th class="px-6 py-4">Username</th>
                    <th class="px-6 py-4">Full Name</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pendingUsers as $user)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 font-semibold text-slate-700">{{ $user->username }}</td>
                    <td class="px-6 py-4 text-slate-600">
                        {{ $user->student->studentName ?? $user->lecturer->lecturerName ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase {{ $user->role === 'student' ? 'bg-blue-100 text-blue-700' : 'bg-indigo-100 text-indigo-700' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('manager.approve', $user->userID) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-[10px] font-bold hover:bg-indigo-700 transition shadow-md">
                                APPROVE ACCOUNT
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-user-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-slate-400 font-medium">No pending accounts found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
