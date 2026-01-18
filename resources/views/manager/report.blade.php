<style>
@media print {
    a[href="{{ route('manager.dashboard') }}"],
    button,
    .download-btn,
    .no-print {
        display: none !important;
    }

    .scale-95 {
        transform: scale(1) !important;
    }

    .space-y-12 > div {
        page-break-inside: avoid;
    }

    body {
        background: white !important;
        margin: 0;
        padding: 0;
    }

    .max-w-7xl {
        max-width: 100% !important;
        width: 100% !important;
    }
}
</style>

@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 scale-95 origin-top">
    {{-- Main Header --}}
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('manager.dashboard') }}" class="p-2 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition shadow-sm no-print">
                <i class="fa-solid fa-arrow-left text-slate-600"></i>
            </a>
            <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">System-Wide Performance Reports</h1>
        </div>

        <div class="flex items-center gap-2 bg-white p-1 rounded-xl border border-slate-200 shadow-sm no-print">
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-lg hover:bg-slate-200 transition">
                <i class="fa-solid fa-print mr-2"></i> Print View
            </button>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Students', 'count' => $stats['total_students'], 'color' => 'blue'],
            ['label' => 'Total Lecturers', 'count' => $stats['total_lecturers'], 'color' => 'indigo'],
            ['label' => 'Pending Approvals', 'count' => $stats['pending_approvals'], 'color' => 'yellow'],
            ['label' => 'Active Accounts', 'count' => $stats['active_users'], 'color' => 'green']
        ] as $stat)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">{{ $stat['label'] }}</p>
            <p class="text-3xl font-black text-{{ $stat['color'] }}-600">{{ $stat['count'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="space-y-12">
        {{-- SECTION: MODULE 1 --}}
        <div class="space-y-6">
            <div class="flex justify-between items-end border-b border-slate-200 pb-4">
                <div>
                    <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">User Registration</h2>
                    <p class="text-xs text-slate-500">Summary of all registered and active accounts</p>
                </div>
                <a href="{{ route('manager.report.download_m1') }}" class="no-print inline-flex items-center px-4 py-2 bg-rose-600 text-white text-[10px] font-black uppercase rounded-lg hover:bg-rose-700 transition shadow-md">
                    <i class="fa-solid fa-file-pdf mr-2"></i> Download Report
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50/50"><h3 class="text-[10px] font-black text-slate-400 uppercase">Lecturer List</h3></div>
                    <table class="w-full text-left text-[11px]"><tbody class="divide-y divide-slate-100">
                        @foreach($lecturers as $lecturer)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-3 font-bold text-slate-700 uppercase">{{ $lecturer->lecturerName }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $lecturer->lecturerEmail }}</td>
                        </tr>
                        @endforeach
                    </tbody></table>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50/50"><h3 class="text-[10px] font-black text-slate-400 uppercase">Student List</h3></div>
                    <table class="w-full text-left text-[11px]"><tbody class="divide-y divide-slate-100">
                        @foreach($students as $student)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-3 font-bold text-slate-700 uppercase">{{ $student->studentName }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $student->studentEmail }}</td>
                        </tr>
                        @endforeach
                    </tbody></table>
                </div>
            </div>
        </div>

        {{-- SECTION: MODULE 2 --}}
        <div class="space-y-6">
            <div class="flex justify-between items-end border-b border-slate-200 pb-4">
                <div>
                    <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">Presentation Applications</h2>
                    <p class="text-xs text-slate-500">Student oversight and assigned supervisor details</p>
                </div>
                <a href="{{ route('manager.report.download_m2') }}" class="no-print inline-flex items-center px-4 py-2 bg-rose-600 text-white text-[10px] font-black uppercase rounded-lg hover:bg-rose-700 transition shadow-md">
                    <i class="fa-solid fa-file-pdf mr-2"></i> Download Report
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left text-[11px]">
                    <thead class="bg-slate-50 font-black text-slate-400 uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Student Name</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Assigned Supervisor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($applications as $app)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-700 uppercase">{{ $app->student?->studentName ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-indigo-600 font-bold uppercase">{{ $app->submission_type }}</td>
                            {{-- Chain: Submission -> Student -> Lecturer --}}
                            <td class="px-6 py-4 font-black text-slate-800 uppercase italic">
                                SV: {{ $app->student?->lecturer?->lecturerName ?? 'UNASSIGNED' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SECTION: MODULE 3 --}}
        <div class="space-y-6">
            <div class="flex justify-between items-end border-b border-slate-200 pb-4">
                <div>
                    {{-- Unified Title for Module 3 --}}
                    <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">Scheduled Presentation Sessions</h2>
                    <p class="text-xs text-slate-500">Overview of upcoming viva voce sessions and venue allocations</p>
                </div>
                <a href="{{ route('manager.report.download_m3') }}" class="no-print inline-flex items-center px-4 py-2 bg-blue-600 text-white text-[10px] font-black uppercase rounded-lg hover:bg-blue-700 transition shadow-md">
                    <i class="fa-solid fa-file-pdf mr-2"></i> Download Report
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left text-[11px]">
                    <thead class="bg-slate-50 font-black text-slate-400 uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-2">Date & Time</th>
                            <th class="px-6 py-2">Venue</th>
                            <th class="px-6 py-2">Assigned Student</th>
                            <th class="px-6 py-2 text-center">Panel Size</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($sessions as $session)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</span>
                                <span class="block text-slate-400 text-[9px] font-black uppercase">{{ $session->time }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium uppercase">{{ $session->venue }}</td>
                            <td class="px-6 py-4">
                                {{-- Safely navigate the evaluation bridge to find the student --}}
                                <span class="font-bold text-indigo-600 uppercase">
                                    {{ $session->evaluations->first()?->submission?->student?->studentName ?? 'AWAITING ASSIGNMENT' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center px-2 py-1 rounded bg-slate-100 text-slate-700 font-black">
                                    {{ $session->evaluations->count() }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">No scheduled sessions found in the system.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SECTION: MODULE 4 --}}
        <div class="space-y-6">
            <div class="flex justify-between items-end border-b border-slate-200 pb-4">
                <div>
                    <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">Research Evaluation</h2>
                    <p class="text-xs text-slate-500">Tracking progress for scheduled and completed vivas</p>
                </div>
                <a href="{{ route('manager.report.download_m4') }}" class="no-print inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-[10px] font-black uppercase rounded-lg hover:bg-indigo-700 transition shadow-md">
                    <i class="fa-solid fa-file-pdf mr-2"></i> Download Report
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 bg-amber-50/50 flex justify-between">
                    <h3 class="text-xs font-black text-amber-700 uppercase">Scheduled (Pending Evaluation)</h3>
                    <span class="text-xs font-black text-amber-600">{{ $scheduledPresentations->count() }}</span>
                </div>
                <table class="w-full text-left text-[11px] border-t border-slate-100">
                    @forelse($scheduledPresentations as $eval)
                    <tr class="divide-x divide-slate-50">
                        <td class="px-6 py-3 font-bold uppercase">{{ $eval->submission?->student?->studentName ?? 'N/A' }}</td>
                        <td class="px-6 py-3 text-indigo-600 font-bold uppercase">{{ $eval->submission?->submission_type ?? 'N/A' }}</td>
                        <td class="px-6 py-3 italic text-slate-500">{{ $eval->examiner?->lecturerName ?? 'Unassigned' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">No pending evaluations at this time.</td></tr>
                    @endforelse
                </table>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 bg-emerald-50/50 flex justify-between">
                    <h3 class="text-xs font-black text-emerald-700 uppercase">Completed (Evaluated)</h3>
                    <span class="text-xs font-black text-emerald-600">{{ $completedPresentations->count() }}</span>
                </div>
                <table class="w-full text-left text-[11px] border-t border-slate-100">
                    <thead class="bg-slate-50 font-black text-slate-400 uppercase">
                        <tr><th class="px-6 py-2">Student</th><th class="px-6 py-2 text-center">Recommendation</th><th class="px-6 py-2 text-center">Avg. Score</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($completedPresentations as $eval)
                        <tr>
                            <td class="px-6 py-4 font-bold uppercase">{{ $eval->submission?->student?->studentName ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded text-[9px] font-black uppercase {{ ($eval->marking_data['recommendation'] ?? '') == 'Passed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $eval->marking_data['recommendation'] ?? 'Completed' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-black text-slate-800">{{ $eval->marking_data['average_score'] ?? 'N/A' }} / 5.0</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
