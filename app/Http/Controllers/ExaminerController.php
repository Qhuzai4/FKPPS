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

    public function storeMarking(Request $request, $id)
    {
        // 1. Retrieve the evaluation record using the ID from the URL [cite: 2026-01-19]
        // This fixes the 404 error by matching the route parameter {id}
        $evaluation = \App\Models\Evaluation::with('submission')->findOrFail($id);

        if ($evaluation->submission->submission_type === 'Proposal Defense') {
            // PD-01 Logic: Chapter comments [cite: 2026-01-19]
            $data = $request->validate([
                'chapter1' => 'required|string',
                'chapter2' => 'required|string',
                'chapter3' => 'required|string',
                'chapter4' => 'required|string',
                'chapter5' => 'required|string',
            ]);
            $data['recommendation'] = 'Completed';
        } else {
            // PV-01 Logic: 1-5 rubric scores and per-section comments [cite: 2026-01-19]
            // Note: Field names must match the slugs in evaluate.blade.php
            $data = $request->validate([
                'abstract_score'      => 'required|integer|min:1|max:5',
                'abstract_comment'    => 'required|string',
                'introduction_score'  => 'required|integer|min:1|max:5',
                'introduction_comment' => 'required|string',
                'literature_review_score'    => 'required|integer|min:1|max:5',
                'literature_review_comment'  => 'required|string',
                'methodology_score'   => 'required|integer|min:1|max:5',
                'methodology_comment' => 'required|string',
                'results_score'       => 'required|integer|min:1|max:5',
                'results_comment'     => 'required|string',
                'conclusion_score'    => 'required|integer|min:1|max:5',
                'conclusion_comment'  => 'required|string',
                'final_comments'      => 'required|string',
            ]);

            // Calculate Average Score across the 6 sections [cite: 2026-01-19]
            $totalScore = $data['abstract_score'] + $data['introduction_score'] + $data['literature_review_score'] +
                $data['methodology_score'] + $data['results_score'] + $data['conclusion_score'];

            $avg = $totalScore / 6;
            $data['average_score'] = round($avg, 2);

            // Final recommendation based on average [cite: 2026-01-19]
            $data['recommendation'] = $avg >= 3 ? 'Passed' : 'Resubmit';
        }

        // 2. Update the evaluation record [cite: 2026-01-19]
        $evaluation->update([
            'marking_data'    => $data,
            'status'          => 'Completed', // Turns dashboard status green
            'evaluation_date' => now()
        ]);

        // 3. Update main submission status so student sees 'Evaluated' [cite: 2026-01-19]
        $evaluation->submission->update(['status' => 'Evaluated']);

        // Redirect to the examiner index dashboard [cite: 2026-01-19]
        return redirect()->route('examiner.index')->with('success', 'Evaluation report submitted successfully!');
    }
}
