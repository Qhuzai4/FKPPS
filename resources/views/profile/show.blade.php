@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        <div class="bg-indigo-600 px-8 py-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-white">Manage Your Profile</h2>
                <p class="text-indigo-100 text-sm">Update your account information and research details.</p>
            </div>

            @auth
                @php
                    $dashboardRoute = match(Auth::user()->role) {
                        'Manager' => 'manager.dashboard',
                        'Lecturer' => 'lecturer.dashboard',
                        'Student' => 'student.dashboard',
                        default => 'login',
                    };
                @endphp
                <a href="{{ route($dashboardRoute) }}"
                   class="px-4 py-2 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold rounded-lg transition duration-200 flex items-center gap-2">
                   <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                   </svg>
                   Back
                </a>
            @endauth
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="p-8 space-y-6">
            @csrf

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Username</label>
                    <input type="text" name="username" value="{{ $user->username }}"
                           class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">New Password (Leave blank to keep current)</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>

                @if($user->role === 'Student' && $user->student)
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Full Name</label>
                        <input type="text" name="name" value="{{ $user->student->studentName }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-xl bg-slate-50">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">University Email</label>
                        <input type="email" name="email" value="{{ $user->student->studentEmail }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-xl bg-slate-50">
                    </div>

                @elseif($user->role === 'Lecturer' && $user->lecturer)
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Full Name</label>
                        <input type="text" name="name" value="{{ $user->lecturer->lecturerName }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-xl bg-slate-50">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Lecturer Email</label>
                        <input type="email" name="email" value="{{ $user->lecturer->lecturerEmail }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-xl bg-slate-50">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Research Expertise</label>
                        <textarea name="expertise" rows="3"
                                  class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ $user->lecturer->expertise }}</textarea>
                    </div>
                @endif
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition duration-200">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
