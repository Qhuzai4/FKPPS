<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #334155; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        h1 { font-size: 18px; text-transform: uppercase; margin: 0; color: #1e293b; }
        h2 { font-size: 14px; text-transform: uppercase; margin-top: 25px; border-left: 4px solid #ef4444; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        td { border: 1px solid #e2e8f0; padding: 8px; vertical-align: top; }
        .font-bold { font-weight: bold; }
        .text-rose { color: #e11d48; }
        .text-indigo { color: #4f46e5; }
        .bg-gray { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Module 2: Application & Lecturer Role Report</h1>
        <p>System-Wide Performance Monitoring | Generated on {{ now()->format('d M Y') }}</p>
    </div>

    {{-- SECTION 1: APPLICATIONS --}}
    <h2>1. Presentation Application List</h2>
    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Submission Type</th>
                <th>Supervisor</th>
                <th>Nominated Examiners</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
            <tr>
                <td class="font-bold">{{ $app->student?->studentName ?? 'N/A' }}</td>
                <td class="text-indigo font-bold">{{ $app->submission_type }}</td>
                {{-- FIX: Chained Supervisor Path --}}
                <td class="font-bold">DR. {{ $app->student?->lecturer?->lecturerName ?? 'UNASSIGNED' }}</td>
                <td>
                    @foreach($app->evaluations as $eval)
                        <div style="font-size: 9px;">• {{ $eval->examiner?->lecturerName }}</div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- SECTION 2: WORKLOAD --}}
    <h2>2. Lecturer Role & Workload Distribution</h2>
    <table>
        <thead>
            <tr>
                <th>Lecturer Name</th>
                <th>Department</th>
                <th style="text-align: center;">Supervisor Roles</th>
                <th style="text-align: center;">Examiner Roles</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lecturers as $lect)
            <tr>
                <td class="font-bold uppercase">{{ $lect->lecturerName }}</td>
                {{-- FIX: Access departmentName property instead of object --}}
                <td>{{ $lect->department?->departmentName ?? 'General Faculty' }}</td>
                <td style="text-align: center;" class="font-bold text-indigo">{{ $lect->supervisions_count }}</td>
                <td style="text-align: center;" class="font-bold text-rose">{{ $lect->evaluations_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
