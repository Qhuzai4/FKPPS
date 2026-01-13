<style>
    body { font-family: sans-serif; font-size: 12px; }
    .header { text-align: center; margin-bottom: 30px; }
    .stat-box { border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>

<div class="header">
    <h1>FKPPS System Registration Report</h1>
    <p>Generated on: {{ date('d-m-Y H:i') }}</p>
</div>

<h3>Summary Statistics</h3>
<div class="stat-box">Total Students: {{ $stats['total_students'] }}</div>
<div class="stat-box">Total Lecturers: {{ $stats['total_lecturers'] }}</div>
<div class="stat-box">Pending Approvals: {{ $stats['pending_approvals'] }}</div>

<h3>Lecturer List</h3>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Expertise</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lecturers as $lecturer)
        <tr>
            <td>{{ $lecturer->lecturerName }}</td>
            <td>{{ $lecturer->lecturerEmail }}</td>
            <td>{{ $lecturer->expertise }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Student List</h3>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Matric Number</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->studentName }}</td>
            <td>{{ $student->studentID }}</td>
            <td>{{ $student->studentEmail }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
