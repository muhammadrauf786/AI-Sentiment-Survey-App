<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyResponse;
use App\Jobs\ProcessSurveyResponse;

class SurveyController extends Controller
{
    public function create()
    {
        return view('survey.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'feedback' => 'required|string|max:2000',
        ]);

        $response = SurveyResponse::create([
            'feedback' => $request->feedback,
        ]);

        // Dispatch background job for AI processing
        ProcessSurveyResponse::dispatch($response->id);

        return back()->with('success', 'Thank you for your feedback!');
    }

    public function dashboard()
    {
        $responses = SurveyResponse::whereNotNull('processed_at')->latest()->get();
        
        // Simple aggregation for Chart.js
        $avgSentiment = $responses->avg('sentiment_score');
        
        return view('survey.dashboard', compact('responses', 'avgSentiment'));
    }
}
