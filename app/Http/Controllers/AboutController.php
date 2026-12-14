<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Support\PortfolioCache;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;

class AboutController extends Controller
{
    public function index()
    {
        $cached = Cache::remember(PortfolioCache::ABOUT, PortfolioCache::TTL, function () {
            $stats = Project::visible()
                ->selectRaw('MIN(tahun) as tahun_terlama, COUNT(*) as total_project')
                ->first();

            $tahunTerlama = $stats->tahun_terlama;
            $tahunSekarang = (int) date('Y');

            return [
                'profile'       => Profile::first(),
                'tahun'         => $tahunTerlama ? ($tahunSekarang - $tahunTerlama) : 0,
                'total_project' => (int) ($stats->total_project ?? 0),
                'tech_stack'    => Skill::orderBy('order', 'asc')->get()->groupBy('category'),
                'experiences'   => Experience::orderBy('urutan', 'asc')->orderBy('id', 'desc')->get(),
            ];
        });

        $expertises = [
            [
                'title' => 'Database Excellence',
                'desc' => 'Designing fast, reliable, and well-structured data schemas for high integrity.'
            ],
            [
                'title' => 'Business Logic',
                'desc' => 'Translating complex organizational needs into simple, functional digital workflows.'
            ],
            [
                'title' => 'Security First',
                'desc' => 'Protecting sensitive information by implementing modern security standards and best practices.'
            ],
            [
                'title' => 'Scalable Architecture',
                'desc' => 'Building solid foundations that handle growth while maintaining peak performance.'
            ],
        ];

        return view('pages.aboutPages', [
            'profile'       => $cached['profile'],
            'experiences'   => $cached['experiences'],
            'total_project' => $cached['total_project'],
            'tech_stack'    => $cached['tech_stack'],
            'tahun'         => $cached['tahun'],
            'expertises'    => $expertises,
        ]);
    }
}
