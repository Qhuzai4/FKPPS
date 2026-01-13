<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #1e293b; }
        .section-title { font-size: 14px; font-weight: 900; background: #4f46e5; color: white; padding: 8px 15px; border-radius: 5px; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { font-size: 9px; color: #64748b; text-transform: uppercase; padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        td { padding: 10px; font-size: 11px; border-bottom: 1px solid #f1f5f9; }
        .status-badge { font-size: 9px; font-weight: bold; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; }
        .passed { background: #ecfdf5; color: #059669; }
        .resubmit { background: #fff1f2; color: #e11d48; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-weight: 900; letter-spacing: -1px; margin-bottom: 5px;">RESEARCH EVALUATION REPORT</h1>
        <p style="font-size: 10px; color: #64748b;">FK POSTGRADUATE PRESENTATION SYSTEM</p>
    </div>

    <div class="section-title">COMPLETED EVALUATIONS</div>
    <table>
        <thead><tr><th>Student Name</th><th>Submission Type</th><th>Recommendation</th><th>Avg Score</th></tr></thead>
        <tbody>
            @foreach($completed as $eval)
            <tr>
                <td style="font-weight: bold;">{{ $eval->submission->student->studentName }}</td>
                <td>{{ $eval->submission->submission_type }}</td>
                <td>
                    <span class="status-badge {{ ($eval->marking_data['recommendation'] ?? '') == 'Passed' ? 'passed' : 'resubmit' }}">
                        {{ $eval->marking_data['recommendation'] ?? 'COMPLETED' }}
                    </span>
                </td>
                <td style="font-weight: bold;">{{ $eval->marking_data['average_score'] ?? 'N/A' }} / 5.0</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title" style="background: #f59e0b;">PENDING EVALUATIONS (SCHEDULED)</div>
    <table>
        <thead><tr><th>Student Name</th><th>Type</th><th>Assigned Examiner</th></tr></thead>
        <tbody>
            @foreach($pending as $p)
            <tr>
                <td>{{ $p->submission->student->studentName }}</td>
                <td>{{ $p->submission->submission_type }}</td>
                <td style="font-style: italic;">{{ $p->examiner->name ?? 'Awaiting Assignment' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
