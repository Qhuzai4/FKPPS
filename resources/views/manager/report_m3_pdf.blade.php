<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #334155; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        h1 { font-size: 18px; text-transform: uppercase; margin: 0; color: #1e293b; }
        .report-info { font-size: 9px; color: #64748b; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 8px; text-align: left; font-weight: bold; text-transform: uppercase; font-size: 9px; color: #475569; }
        td { border: 1px solid #e2e8f0; padding: 10px 8px; vertical-align: middle; }
        .font-bold { font-weight: bold; color: #1e293b; }
        .text-indigo { color: #4f46e5; font-weight: bold; }
        .badge { background-color: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-weight: 900; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Scheduled Presentation Sessions</h1>
        <div class="report-info">Viva Voce Logistics Summary | Generated on {{ now()->format('d M Y, H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Date & Time</th>
                <th width="25%">Venue</th>
                <th width="45%">Assigned Student</th>
                <th width="15%" style="text-align: center;">Panel Size</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop through $sessions variable passed from controller --}}
            @forelse($sessions as $session)
            <tr>
                <td>
                    <div class="font-bold">{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</div>
                    <div style="font-size: 8px; color: #94a3b8; font-weight: bold;">{{ $session->time }}</div>
                </td>
                <td style="text-transform: uppercase;">{{ $session->venue }}</td>
                <td>
                    {{-- Safely navigate evaluation chain --}}
                    <span class="text-indigo" style="text-transform: uppercase;">
                        {{ $session->evaluations->first()?->submission?->student?->studentName ?? 'AWAITING ASSIGNMENT' }}
                    </span>
                </td>
                <td style="text-align: center;">
                    <span class="badge">{{ $session->evaluations->count() }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">
                    No scheduled sessions were found in the system.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
