<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | FK-PPS kucai bau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-2xl bg-white p-10 rounded-2xl shadow-xl border border-slate-200">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800">Student Registration</h1>
            <p class="text-slate-500">Create your account to join the Postgraduate Presentation System.</p>
        </div>

        <form method="POST" action="{{ route('register.student.post') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                    <input type="text" name="studentName" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="John Doe">
                    @error('studentName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Matric ID</label>
                    <input type="text" name="studentID" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="PC21001">
                    @error('studentID') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <input type="email" name="studentEmail" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="john@gmail.com">
                    @error('studentEmail') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Preferred Username</label>
                    <input type="text" name="username" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="johndoe99">
                    @error('username') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Academic Program</label>
                    <select name="programID" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Program</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->programID }}">{{ $program->programName }}</option>
                        @endforeach
                    </select>
                    @error('programID') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Assign Supervisor</label>
                    <select name="lecturerID" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Supervisor</option>
                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->lecturerID }}">{{ $lecturer->lecturerName }}</option>
                        @endforeach
                    </select>
                    @error('lecturerID') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Already have an account? Sign in</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition">
                    Submit Registration
                </button>
            </div>
        </form>
    </div>
</body>
</html>
