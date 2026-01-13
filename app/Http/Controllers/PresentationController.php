<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresentationSubmission;
use App\Models\PresentationFile;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;


class PresentationController extends Controller
{
    // Create Submission (POST)
    public function store(Request $request)
    {
        $submission = PresentationSubmission::create([
            'title' => $request->title,
            'submission_type' => $request->submission_type,
            'status' => 'Pending Supervisor Approval',
            'submitter_id' => Auth::id(),
        ]);

        // Logic to handle file uploads into the 'presentation_file' table
        if ($request->hasFile('thesis_file')) {
            $path = $request->file('thesis_file')->store('submissions');
            PresentationFile::create([
                'submission_id' => $submission->submission_id,
                'file_path' => $path,
                'file_name' => 'Thesis_Document'
            ]);
        }

        return redirect()->back()->with('success', 'Submitted successfully!');
    }

    // Supervisor Approval & Nomination Logic
    public function approve(Request $request, $id)
    {
        // Nominate Examiners
        Evaluation::create(['submission_id' => $id, 'examiner_id' => $request->examiner_1]);
        Evaluation::create(['submission_id' => $id, 'examiner_id' => $request->examiner_2]);

        // Update Submission Status
        $sub = PresentationSubmission::find($id);
        $sub->update(['status' => 'Examiners Nominated']);

        // Notification logic would go here (Mail::to($examiner)->send(...))

        return redirect()->back();
    }
}
