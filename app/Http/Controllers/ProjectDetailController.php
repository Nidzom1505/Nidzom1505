<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class ProjectDetailController extends Controller
{
    public function index(Project $project): View
    {
        if (!$project->is_visible && !auth()->check()) {
            abort(404);
        }

        $prevProject = Project::visible()
            ->where('id', '<', $project->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextProject = Project::visible()
            ->where('id', '>', $project->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('pages.detailProjectPage', compact('project', 'prevProject', 'nextProject'));
    }
}
