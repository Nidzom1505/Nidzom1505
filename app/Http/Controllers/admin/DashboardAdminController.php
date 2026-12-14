<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\PortfolioCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $data = Cache::remember(PortfolioCache::ADMIN_DASHBOARD, PortfolioCache::TTL, function () {
            // Single round-trip for all 4 dashboard counters & location
            $summary = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM projects) AS total_project,
                    (SELECT COUNT(*) FROM skills) AS total_skill,
                    (SELECT COUNT(*) FROM experiences) AS total_experience,
                    (SELECT lokasi FROM profiles LIMIT 1) AS lokasi
            ");

            $projects = Project::select(['id', 'nama_project', 'slug', 'jenis', 'tahun', 'image', 'is_visible'])
                ->latest('id')
                ->take(5)
                ->get();

            return [
                'total_project' => (int) ($summary->total_project ?? 0),
                'skill'         => (int) ($summary->total_skill ?? 0),
                'pengalaman'    => (int) ($summary->total_experience ?? 0),
                'lokasi'        => $summary->lokasi ?? 'Indonesia',
                'projects'      => $projects,
            ];
        });

        return view('pages.admin.dashboard', $data);
    }
}
