<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\ProjectService;
use App\Models\Project;
use App\Models\Skill;
use App\Support\PortfolioCache;
use Illuminate\Http\Request;

class ProjectAdminController extends Controller
{
    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index()
    {
        $projects = $this->projectService->getAllProjects();
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return view('pages.admin.projects', compact('projects', 'skills'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['is_visible'] = $request->boolean('is_visible', true);
        $this->projectService->upsertProject($data);
        PortfolioCache::clear();

        return back()->with('success', 'Project created successfully!');
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validateRequest($request, $project->id);
        $data['is_visible'] = $request->boolean('is_visible');
        $this->projectService->upsertProject($data, $project);
        PortfolioCache::clear();

        return back()->with('success', 'Project updated successfully!');
    }

    public function toggleVisibility(Project $project)
    {
        $project->update(['is_visible' => !$project->is_visible]);
        PortfolioCache::clear();

        $status = $project->is_visible ? 'ditampilkan di publik' : 'disembunyikan dari publik';
        return back()->with('success', "Project \"{$project->nama_project}\" berhasil {$status}.");
    }

    public function destroy(Project $project)
    {
        $this->projectService->deleteProject($project);
        PortfolioCache::clear();
        return back()->with('success', 'Project deleted successfully!');
    }

    protected function validateRequest(Request $request, $id = null)
    {
        return $request->validate([
            'nama_project' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'deskripsi' => 'required',
            'jenis' => 'required|string|max:100',
            'status' => 'nullable|string|max:50',
            'is_visible' => 'nullable|boolean',
            'tahun' => 'required|integer',
            'duration' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
            'tech_stack' => 'nullable|array',
            'link_github' => 'nullable|url',
            'link_project' => 'nullable|url',
            'new_screenshots.*' => 'nullable|image|max:2048',
            'kontribusi' => 'nullable|string|max:255',
            'konteks' => 'nullable|string|max:255',
            'client' => 'nullable|string|max:255',
            'tantangan' => 'nullable|string',
            'solusi' => 'nullable|string',
            'impact' => 'nullable|string',
            'key_features' => 'nullable|array',
            'key_features.*' => 'nullable|string|max:255',
            'team_members' => 'nullable|array',
            'team_members.*.name' => 'nullable|string|max:150',
            'team_members.*.role' => 'nullable|string|max:150',
            'team_members.*.link' => 'nullable|url|max:255',
        ]);
    }
}
