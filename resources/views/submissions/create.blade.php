@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Apply for Presentation Date</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Thesis Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter full thesis title" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Submission Type</label>
                        <select name="submission_type" class="form-select">
                            <option value="Proposal Defense">Proposal Defense</option>
                            <option value="Pre-Viva">Pre-Viva</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Topic Area</label>
                        <input type="text" name="topic_area" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Abstract</label>
                    <textarea name="abstract" class="form-control" rows="4"></textarea>
                </div>

                <hr>
                <h6>Required Documents</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Thesis Document (PDF)</label>
                        <input type="file" name="thesis_file" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Presentation Slides</label>
                        <input type="file" name="slide_file" class="form-control shadow-none">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">Submit to Supervisor</button>
                </div>
            </form>
        </div>
    </div>
</div>
<<<<<<< HEAD
=======
@endsection
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
