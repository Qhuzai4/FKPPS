<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FK-PPS - Postgraduate Presentation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="min-h-screen flex flex-col">

        <nav class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-14 items-center">

                    <div class="flex items-center space-x-10">
                        <a href="/" class="flex items-center space-x-3">
                            <div class="bg-indigo-600 w-8 h-8 rounded-lg flex items-center justify-center shadow-md">
                                <i class="fa-solid fa-graduation-cap text-white text-lg"></i>
                            </div>
                            <span class="text-lg font-black text-slate-800 tracking-tighter">FK-PPS</span>
                        </a>

                        @auth
                            <div class="hidden md:flex items-center space-x-1">
                                @php $currentRole = strtolower(Auth::user()->role); @endphp

                                @if($currentRole === 'manager')
                                    <a href="{{ route('manager.dashboard') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('manager.dashboard') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Dashboard</a>
                                    <a href="{{ route('manager.approvals') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('manager.approvals') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">User Approvals</a>
                                    <a href="{{ route('manager.examiner_approvals') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('manager.examiner_approvals') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Examiner Appointments</a>
                                    <a href="{{ route('manager.report') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('manager.report') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">System Report</a>

                                @elseif($currentRole === 'lecturer')
                                    <a href="{{ route('lecturer.dashboard') }}"
                                    class="px-4 py-2 text-[10px] font-black uppercase tracking-widest transition
                                    {{ request()->routeIs('lecturer.dashboard') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : 'text-slate-500 hover:text-indigo-600' }}">
                                    My Dashboard
                                    </a>

                                    <a href="{{ route('lecturer.supervisees') }}"
                                    class="px-4 py-2 text-[10px] font-black uppercase tracking-widest transition
                                    {{ request()->routeIs('lecturer.supervisees') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : 'text-slate-500 hover:text-indigo-600' }}">
                                    Supervisees
                                    </a>

                                    <a href="{{ route('lecturer.submissions') }}"
                                    class="px-4 py-2 text-[10px] font-black uppercase tracking-widest transition
                                    {{ request()->routeIs('lecturer.submissions') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : 'text-slate-500 hover:text-indigo-600' }}">
                                    Review Submissions
                                    </a>

                                    @php
                                        // 1. Map Module 1 User to Lecturer String ID (L23005)
                                        $lecturerProfile = \App\Models\Lecturer::where('userID', Auth::user()->userID)->first();

                                        // 2. Check Module 4 for Evaluation assignments
                                        $hasExaminerTasks = false;
                                        if ($lecturerProfile) {
                                            $hasExaminerTasks = \App\Models\Evaluation::where('examiner_id', $lecturerProfile->lecturerID)->exists();
                                        }
                                    @endphp

                                    @if($hasExaminerTasks)
                                        <div class="h-4 w-[1px] bg-slate-200 mx-2"></div>

                                        {{-- Point to a unified Examiner Portal [cite: 2026-01-18] --}}
                                        <a href="{{ route('lecturer.examiner_portal') }}"
                                        class="px-4 py-2 text-[10px] font-black uppercase tracking-widest transition flex items-center gap-2
                                        {{ request()->routeIs('lecturer.examiner_portal')
                                            ? 'text-indigo-600 bg-indigo-50 rounded-lg'
                                            : 'text-slate-500 hover:text-indigo-600' }}">
                                            <i class="fa-solid fa-file-signature text-xs"></i>
                                            Examiner Role
                                        </a>
                                    @endif

                                @elseif($currentRole === 'student')
                                    <a href="{{ route('student.dashboard') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('student.dashboard') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Dashboard</a>
                                    <a href="{{ route('student.progress') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('student.progress') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Research Progress</a>
                                    <a href="{{ route('student.schedule') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('student.schedule') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Presentation Schedule</a>
                                    <a href="{{ route('student.results') }}" class="px-4 py-2 text-[10px] font-bold text-slate-500 hover:text-indigo-600 uppercase tracking-widest transition {{ request()->routeIs('student.results') ? 'text-indigo-600 underline decoration-2 underline-offset-8' : '' }}">Results</a>
                                @endif
                            </div>
                        @endauth
                    </div>

                    <div class="flex items-center space-x-6">
                        @auth
                            <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 text-slate-600 hover:text-indigo-600 transition group">
                                <div class="bg-slate-100 p-1.5 rounded-full group-hover:bg-indigo-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500 group-hover:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider">Welcome, {{ Auth::user()->username }}</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="bg-slate-800 text-white px-4 py-1.5 rounded-lg hover:bg-red-600 transition flex items-center text-xs font-bold shadow-sm">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i> LOGOUT
                                </button>
                            </form>
                        @endauth

                        @guest
                            <div class="flex items-center gap-4">
                                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-indigo-600 uppercase tracking-widest">Login</a>
                                <div class="h-4 w-[1px] bg-slate-200"></div>
                                <div class="flex gap-3">
                                    <a href="{{ route('register.student') }}" class="text-[10px] font-black bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full hover:bg-indigo-100 transition uppercase">Student Reg</a>
                                    <a href="{{ route('register.lecturer') }}" class="text-[10px] font-black bg-slate-100 text-slate-700 px-3 py-1 rounded-full hover:bg-slate-200 transition uppercase">Staff Reg</a>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8 scale-95 origin-top">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 text-xs font-medium shadow-sm">
                    <i class="fa-solid fa-circle-check text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3 text-xs font-medium shadow-sm">
                    <i class="fa-solid fa-circle-xmark text-red-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-100 py-6 text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                &copy; 2026 Faculty of Computing | Universiti Malaysia Pahang Al-Sultan Abdullah
            </p>
        </footer>
    </div>
</body>
</html>
