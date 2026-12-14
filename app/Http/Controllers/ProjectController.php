<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\PortfolioCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $categories = Cache::remember(PortfolioCache::PROJECTS_CATEGORIES, PortfolioCache::TTL, function () {
            return Project::visible()->select('jenis')->distinct()->pluck('jenis');
        });

        if (!$request->filled('search') && !$request->filled('filter')) {
            $projects = Cache::remember(PortfolioCache::PROJECTS_ALL, PortfolioCache::TTL, function () {
                return Project::visible()
                    ->select(['id', 'nama_project', 'slug', 'jenis', 'tahun', 'image', 'link_github', 'link_project'])
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id', 'desc')
                    ->get();
            });
        } else {
            $query = Project::visible()
                ->select(['id', 'nama_project', 'slug', 'jenis', 'tahun', 'image', 'link_github', 'link_project']);

            if ($request->filled('search')) {
                $query->where('nama_project', 'ilike', '%' . $request->search . '%');
            }

            if ($request->filled('filter')) {
                $query->where('jenis', $request->filter);
            }

            $projects = $query->orderBy('tahun', 'desc')->orderBy('id', 'desc')->get();
        }

        return view('pages.projectsPage', compact('projects', 'categories'));
    }
}
