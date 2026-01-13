<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Lecturer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ExaminerController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Fetch evaluations and eager load the submission to get the 'type'
        $evaluations = \App\Models\Evaluation::with(['submission.student'])
            ->where('examiner_id', $user->lecturer->lecturerID)
            ->get();

        return view('examiner.index', compact('evaluations'));
    }

    public function evaluate($id)
    {
        // Fetch the evaluation with its linked submission data
        $evaluation = \App\Models\Evaluation::with('submission')->findOrFail($id);

        // Determine which form to load based on the submission type
        if ($evaluation->submission->submission_type === 'Proposal Defense') {
            return view('examiner.pd01_form', compact('evaluation'));
        }

        // Default to PV-01 for Pre-Viva
        return view('examiner.pv01_form', compact('evaluation'));
    }

    public function storeMarking(Request $request)
    {
        // 1. Retrieve the evaluation ID from the hidden form field
        $evaluationId = $request->input('evaluation_id');
        $evaluation = \App\Models\Evaluation::with('submission')->findOrFail($evaluationId);

        if ($evaluation->submission->submission_type === 'Proposal Defense') {
            // PD-01 Logic: Chapter comments
            $data = $request->validate([
                'chapter1' => 'required|string',
                'chapter2' => 'required|string',
                'chapter3' => 'required|string',
                'chapter4' => 'required|string',
                'chapter5' => 'required|string',
            ]);
            $data['recommendation'] = 'Completed';
        } else {
            // PV-01 Logic: 1-5 rubric scores and per-section comments
            $data = $request->validate([
                'abstract_score'      => 'required|integer|min:1|max:5',
                'abstract_comment'    => 'required|string',
                'intro_score'         => 'required|integer|min:1|max:5',
                'intro_comment'       => 'required|string',
                'lit_review_score'    => 'required|integer|min:1|max:5',
                'lit_review_comment'  => 'required|string',
                'methodology_score'   => 'required|integer|min:1|max:5',
                'methodology_comment' => 'required|string',
                'results_score'       => 'required|integer|min:1|max:5',
                'results_comment'     => 'required|string',
                'conclusion_score'    => 'required|integer|min:1|max:5',
                'conclusion_comment'  => 'required|string',
                'final_comments'      => 'required|string',
            ]);

            // Calculate Average Score across the 6 sections
            $totalScore = $data['abstract_score'] + $data['intro_score'] + $data['lit_review_score'] +
                $data['methodology_score'] + $data['results_score'] + $data['conclusion_score'];

            $avg = $totalScore / 6;
            $data['average_score'] = round($avg, 2);

            // Final recommendation based on average
            $data['recommendation'] = $avg >= 3 ? 'Passed' : 'Resubmit';
        }

        // 2. Update the evaluation record
        $evaluation->update([
            'marking_data'    => $data,
            'status'          => 'Completed', // Turns status green on examiner dashboard
            'evaluation_date' => now()
        ]);

        // 3. Update main submission status so student sees 'Evaluated'
        $evaluation->submission->update(['status' => 'Evaluated']);

        return redirect()->route('examiner.index')->with('success', 'Report submitted successfully!');
    }
}
