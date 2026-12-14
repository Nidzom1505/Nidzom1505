<?php

namespace App\Http\Services;

use App\Models\Project;
use App\Support\PortfolioCache;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function getDashboardData(): array
    {
        return Cache::remember(PortfolioCache::DASHBOARD, PortfolioCache::TTL, function () {
            $stats = Project::visible()
                ->selectRaw('MIN(tahun) as tahun_terlama, COUNT(*) as total_project')
                ->first();

            $tahunTerlama = $stats->tahun_terlama;
            $tahunSekarang = (int) date('Y');
            $pengalamanTahun = $tahunTerlama ? ($tahunSekarang - $tahunTerlama) : 0;

            $recentProjects = Project::visible()
                ->select(['id', 'nama_project', 'slug', 'jenis', 'tahun', 'image', 'link_github', 'link_project'])
                ->latest('id')
                ->take(2)
                ->get();

            return [
                'pengalaman'      => $pengalamanTahun,
                'total_project'   => (int) ($stats->total_project ?? 0),
                'recent_projects' => $recentProjects,
                'tahun_mulai'     => $tahunTerlama ?? $tahunSekarang,
            ];
        });
    }
}
