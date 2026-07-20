<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PortfolioController extends Controller
{
    /**
     * Render the public portfolio, pulling projects from the database.
     */
    public function index()
    {
        $projects = Project::featured()->get();

        return view('portfolio', [
            'projects' => $projects,
        ]);
    }
}
