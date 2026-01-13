<?php
<<<<<<< HEAD

=======
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresentationSubmission;
use App\Models\PresentationFile;
use App\Models\Evaluation;
<<<<<<< HEAD
use Illuminate\Support\Facades\Auth;

=======
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632

class PresentationController extends Controller
{
    // Create Submission (POST)
<<<<<<< HEAD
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
=======
    public function store(Request $request) {
        $submission = PresentationSubmission::create([
            'title' => $request->title,
            'submission_type' => $request->submission_type,
            'status' => 'Pending Supervisor',
            'submitter_id' => auth()->id(),
        ]);

        // Logic to handle file uploads into the 'presentation_file' table
        if($request->hasFile('thesis_file')) {
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
            $path = $request->file('thesis_file')->store('submissions');
            PresentationFile::create([
                'submission_id' => $submission->submission_id,
                'file_path' => $path,
                'file_name' => 'Thesis_Document'
            ]);
        }
<<<<<<< HEAD

=======
        
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
        return redirect()->back()->with('success', 'Submitted successfully!');
    }

    // Supervisor Approval & Nomination Logic
<<<<<<< HEAD
    public function approve(Request $request, $id)
    {
=======
    public function approve(Request $request, $id) {
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
        // Nominate Examiners
        Evaluation::create(['submission_id' => $id, 'examiner_id' => $request->examiner_1]);
        Evaluation::create(['submission_id' => $id, 'examiner_id' => $request->examiner_2]);

        // Update Submission Status
        $sub = PresentationSubmission::find($id);
        $sub->update(['status' => 'Examiners Nominated']);

        // Notification logic would go here (Mail::to($examiner)->send(...))
<<<<<<< HEAD

        return redirect()->back();
    }
}
=======
        
        return redirect()->back();
    }
}
>>>>>>> 7e6f3d3fb577786d2352f351f8a05ada0c968632
