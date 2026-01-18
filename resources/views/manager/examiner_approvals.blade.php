@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Pending Examiner Appointments</h1>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Lecturer Name</th>
                    <th class="px-6 py-4">Requested Session</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($proposals as $proposal)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm font-bold text-slate-700">
                        {{ $proposal->lecturer->lecturerName ?? 'Name Not Found' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-[9px] font-black uppercase">
                            {{-- Changed 'session' to 'schedule' to match your DB schema --}}
                            {{ $proposal->schedule->type ?? 'N/A' }}
                        </span>
                        {{-- Changed 'session->student' to 'submission->student' --}}
                        <p class="text-[9px] text-slate-400 mt-1 italic">
                            Student: {{ $proposal->submission->student->studentName ?? 'Unknown' }}
                        </p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $proposal->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('manager.finalize_examiner', $proposal->proposalID) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest hover:bg-indigo-500">
                                Approve
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-slate-400 text-sm font-bold uppercase tracking-widest">
                        No pending examiner requests.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
