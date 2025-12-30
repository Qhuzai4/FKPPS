<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Pending Approvals</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Pending User Registrations</h1>
            <a href="{{ route('manager.dashboard') }}" class="text-blue-500 hover:underline">Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-3 border">Username</th>
                    <th class="p-3 border">Role</th>
                    <th class="p-3 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingUsers as $user)
                <tr>
                    <td class="p-3 border">{{ $user->username }}</td>
                    <td class="p-3 border">{{ $user->role }}</td>
                    <td class="p-3 border">
                        <form method="POST" action="{{ route('manager.approve', $user->userID) }}">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                Approve
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($pendingUsers->isEmpty())
                <tr>
                    <td colspan="3" class="p-3 text-center text-gray-500">No pending accounts found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
