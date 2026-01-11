@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Pending Student Applications</h3>
    <div class="table-responsive bg-white p-3 shadow-sm">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Submission Type</th>
                    <th>Files</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $sub)
                <tr>
                    <td>{{ $sub->user->fullname }}</td>
                    <td><span class="badge bg-info text-dark">{{ $sub->submission_type }}</span></td>
                    <td>
                        @foreach($sub->files as $file)
                            <a href="{{ asset('storage/'.$file->file_path) }}" class="btn btn-sm btn-outline-secondary">View {{ $file->file_name }}</a>
                        @endforeach
                    </td>
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#nominate{{ $sub->submission_id }}">
                            Approve & Nominate
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="nominate{{ $sub->submission_id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('supervisor.approve', $sub->submission_id) }}" method="POST">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header"><h5>Nominate 2 Examiners</h5></div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Primary Examiner</label>
                                        <select name="examiner_1" class="form-select" required>
                                            @foreach($lecturers as $lecturer)
                                                <option value="{{ $lecturer->userID }}">{{ $lecturer->fullname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Secondary Examiner</label>
                                        <select name="examiner_2" class="form-select" required>
                                            @foreach($lecturers as $lecturer)
                                                <option value="{{ $lecturer->userID }}">{{ $lecturer->fullname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success w-100">Finalize Nomination</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection