<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = Profile::with([
            'education',
            'skills',
            'experiences' => fn ($query) => $query->where('organizations.is_visible', true),
            'achievements',
            'contact',
            'photos',
        ])->first();

        $projects = Project::with('techStacks')
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->get();

        return view('portfolio.index', compact('profile', 'projects'));
    }

    public function cv(): View
    {
        $profile = Profile::with([
            'education',
            'skills',
            'experiences',
            'achievements',
            'contact',
            'photos',
        ])->first();

        return view('portfolio.cv', compact('profile'));
    }

    public function profileApi(): JsonResponse
    {
        $profile = Profile::with([
            'education',
            'skills',
            'experiences',
            'achievements',
            'contact',
            'photos',
        ])->first();

        return response()->json($profile);
    }

    public function projectsApi(): JsonResponse
    {
        $projects = Project::with('techStacks')
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->get();

        return response()->json(['success' => true, 'data' => $projects]);
    }
}
