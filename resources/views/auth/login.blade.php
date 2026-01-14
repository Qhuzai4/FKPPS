<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FK-PPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fa-solid fa-graduation-cap text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">FK-PPS</h1>
            <p class="text-slate-500 font-medium mt-1">Postgraduate Presentation System</p>
        </div>

        <div class="bg-white p-10 rounded-2xl shadow-xl border border-slate-200">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-sm">
                    <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fa-solid fa-user text-sm"></i>
                            </span>
                            <input type="text" name="username" required
                                class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="Enter username">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <label class="block text-sm font-semibold text-slate-700">Password</label>


                        </div>
                        <input type="password" name="password" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                            <a href="{{ route('password.request') }}" class="text-xs text-indigo-600 hover:text-indigo-800 transition">
                                Forgot Password?
                            </a>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition duration-200">
                            Login
                        </button>
                    </div>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500 mb-3">Don't have an account yet?</p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('register.student') }}" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center">
                        <i class="fa-solid fa-user-graduate mr-1"></i> Student
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('register.lecturer') }}" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center">
                        <i class="fa-solid fa-chalkboard-user mr-1"></i> Lecturer
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-400 text-xs mt-8">
            &copy; 2026 Faculty of Computing | Universiti Malaysia Pahang Al-Sultan Abdullah
        </p>
    </div>

</body>
</html>
