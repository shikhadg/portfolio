<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

/**
 * Read-only public JSON API for portfolio projects.
 * Demonstrates RESTful resource design & consistent response envelopes.
 */
class ProjectController extends Controller
{
    /**
     * GET /api/projects
     */
    public function index(): JsonResponse
    {
        $projects = Project::featured()->get()
            ->map->toApiArray()
            ->values();

        return response()->json([
            'success' => true,
            'count'   => $projects->count(),
            'data'    => $projects,
        ]);
    }

    /**
     * GET /api/projects/{project}   (bound by slug)
     */
    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => array_merge($project->toApiArray(), [
                'description' => $project->description,
                'icon'        => $project->icon,
            ]),
        ]);
    }
}
