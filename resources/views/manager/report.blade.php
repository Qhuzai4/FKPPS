@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2>Postgraduate Presentation Summary</h2>
        <button onclick="window.print()" class="btn btn-dark">Print Report</button>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center p-3 border-left-primary">
                <small class="text-uppercase text-muted">Total Applications</small>
                <h2 class="mb-0">{{ $count }}</h2>
            </div>
        </div>
    </div>

    <table class="table table-striped border">
        <thead class="table-light">
            <tr>
                <th>Submission ID</th>
                <th>Student</th>
                <th>Supervisor Status</th>
                <th>Nominated Examiners</th>
                <th>Final Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td>{{ $report->submission_id }}</td>
                <td>{{ $report->user->fullname }}</td>
                <td>Approved</td>
                <td>
                    @foreach($report->evaluations as $eval)
                        {{ $eval->examiner->fullname }}<br>
                    @endforeach
                </td>
                <td>{{ $report->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection