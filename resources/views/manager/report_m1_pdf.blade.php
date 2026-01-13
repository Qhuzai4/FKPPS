<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #334155; margin: 30px; }
        .header { border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 25px; }
        .title { font-size: 20px; font-weight: 900; color: #1e293b; text-transform: uppercase; }

        /* Analytics Grid */
        .analytics-container { width: 100%; margin-bottom: 30px; }
        .card { background: #f8fafc; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center; }
        .label { font-size: 9px; font-weight: bold; color: #64748b; text-transform: uppercase; margin-bottom: 5px; }
        .value { font-size: 18px; font-weight: 900; color: #4f46e5; }

        .section-header { font-size: 12px; font-weight: 900; color: #0f172a; border-left: 4px solid #4f46e5; padding-left: 10px; margin: 25px 0 10px 0; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f1f5f9; padding: 8px; font-size: 9px; text-align: left; color: #475569; text-transform: uppercase; }
        td { padding: 8px; font-size: 10px; border-bottom: 1px solid #f1f5f9; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 8px; font-weight: bold; text-transform: uppercase; }
        .bg-green { background: #dcfce7; color: #166534; }
        .bg-yellow { background: #fef9c3; color: #854d0e; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">FKPPS: User Registration & Status Report</div>
        <p style="font-size: 9px; color: #94a3b8;">Generated on {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    {{-- Analytics Summary Section [cite: 2026-01-13] --}}
    <table class="analytics-container">
        <tr>
            <td width="25%"><div class="card"><div class="label">Active Users</div><div class="value">{{ $statusCounts['active'] }}</div></div></td>
            <td width="25%"><div class="card"><div class="label">Pending Approval</div><div class="value">{{ $statusCounts['pending'] }}</div></div></td>
            <td width="25%"><div class="card"><div class="label">New (Last {{ $stats['period_days'] }} Days)</div><div class="value" style="color: #e11d48;">{{ $stats['recent_count'] }}</div></div></td>
            <td width="25%"><div class="card"><div class="label">Total Students</div><div class="value">{{ $stats['total_students'] }}</div></div></td>
        </tr>
    </table>

    {{-- Recent Registrations (Includes Pending users like ZULAKMAL) --}}
    <div class="section-header">Recent Registrations (Last {{ $stats['period_days'] ?? 30 }} Days)</div>
    @if($recentUsers->count() > 0)
    <table>
        <thead>
            <tr>
                <th>User Name</th>
                <th>Role</th>
                <th>Email (Profile)</th>
                <th>Status</th>
                <th>Registration Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentUsers as $user)
            <tr>
                <td style="font-weight: bold;">{{ $user->student->studentName ?? $user->lecturer->lecturerName ?? $user->name }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    @if($user->role === 'Student')
                        {{ $user->student->studentEmail ?? 'No Email' }}
                    @elseif($user->role === 'Lecturer')
                        {{ $user->lecturer->lecturerEmail ?? 'No Email' }}
                    @else
                        {{ $user->email }}
                    @endif
                </td>
                <td>
                    <span class="badge {{ $user->account_status === 'Active' ? 'bg-green' : 'bg-yellow' }}">
                        {{ $user->account_status }}
                    </span>
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="font-size: 10px; color: #94a3b8; font-style: italic;">No new users registered within this period.</p>
    @endif

    {{-- Full User Directory (Approved/Active Only) --}}
    <div class="section-header">Full User Directory (Approved Only)</div>
    <table>
        <thead>
            <tr><th>Name</th><th>Role</th><th>Email</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($lecturers as $l)
            <tr>
                <td>{{ $l->lecturerName }}</td>
                <td>Lecturer</td>
                <td>{{ $l->lecturerEmail }}</td>
                <td><span class="badge bg-green">Active</span></td>
            </tr>
            @endforeach
            @foreach($students as $s)
            <tr>
                <td>{{ $s->studentName }}</td>
                <td>Student</td>
                <td>{{ $s->studentEmail }}</td>
                <td><span class="badge bg-green">Active</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
