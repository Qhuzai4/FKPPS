@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Examiner Appointment Requests</h1>
        <p class="text-slate-500 font-medium">Review and approve supervisors' proposals to act as examiners for scheduled presentations.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Lecturer Name</th>
                    <th class="px-6 py-4">Staff ID</th>
                    <th class="px-6 py-4">Requested Session</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($proposals as $proposal)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $proposal->lecturer->lecturerName }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500 font-mono">{{ $proposal->lecturerID }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">Presentation Session #{{ $proposal->scheduleID }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase bg-amber-50 text-amber-600 ring-1 ring-amber-200">Pending Approval</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('manager.proposals.approve', $proposal->proposalID) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                                    Approve Appointment
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <p class="text-slate-400 font-medium italic">No pending examiner proposals found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
