<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration | FK-PPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-2xl bg-white p-10 rounded-2xl shadow-xl border border-slate-200">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800">Lecturer Registration</h1>
            <p class="text-slate-500">Register as a Supervisor or Examiner for the FK-PPS system.</p>
        </div>

        <form method="POST" action="{{ route('register.lecturer.post') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                    <input type="text" name="lecturerName" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Dr. Mubarak Ali">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Staff ID</label>
                    <input type="text" name="lecturerID" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="L12345">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">University Email</label>
                    <input type="email" name="lecturerEmail" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="lecturer@umpsa.edu.my">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Login Username</label>
                    <input type="text" name="username" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="mubarak_ali">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Department</label>
                    <select name="departmentID" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->departmentID }}">{{ $dept->departmentName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Role Type</label>
                    <select name="lecturerType" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="supervisor">Supervisor</option>
                        <option value="examiner">Examiner</option>
                        <option value="both">Both</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Research Expertise</label>
                    <input type="text" name="expertise" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="e.g., Software Requirements, AI, Cyber Security">
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Return to Login</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition">
                    Submit Registration
                </button>
            </div>
        </form>
    </div>
</body>
</html>
