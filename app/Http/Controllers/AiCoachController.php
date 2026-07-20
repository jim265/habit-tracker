<?php

namespace App\Http\Controllers;

use App\Services\AiCoachService;
use Illuminate\Http\Request;

class AiCoachController extends Controller
{
    protected AiCoachService $aiCoachService;

    public function __construct(AiCoachService $aiCoachService)
    {
        $this->aiCoachService = $aiCoachService;
    }

    /**
     * Display the AI Coach page.
     */
    public function index()
    {
        return view('ai_coach.index');
    }

    /**
     * Analyze habits and show the response.
     */
    public function analyze(Request $request)
    {
        $suggestions = $this->aiCoachService->generateSuggestions($request->user());

        return view('ai_coach.index', compact('suggestions'));
    }
}
