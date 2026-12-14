<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\ExperienceService;
use App\Models\Experience;
use App\Support\PortfolioCache;
use Illuminate\Http\Request;

class ExperiencesController extends Controller
{
    protected $experienceService;

    public function __construct(ExperienceService $experienceService)
    {
        $this->experienceService = $experienceService;
    }

    public function index()
    {
        $experiences = $this->experienceService->getAllExperiences();

        return view('pages.admin.experiences', compact('experiences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'period' => 'required|string|max:255',
            'deskripsi_tugas' => 'nullable|string',
        ]);

        $this->experienceService->storeExperience($validated);
        PortfolioCache::clear();
        return back()->with('success', 'Pengalaman berhasil ditambahkan ke urutan teratas!');
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'posisi' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'period' => 'required|string|max:255',
            'deskripsi_tugas' => 'nullable|string',
        ]);

        $this->experienceService->updateExperience($experience, $validated);
        PortfolioCache::clear();
        return back()->with('success', 'Pengalaman berhasil diperbarui!');
    }

    public function move(Experience $experience, string $direction)
    {
        if (!in_array($direction, ['up', 'down'], true)) {
            abort(400);
        }

        $this->experienceService->moveExperience($experience, $direction);
        PortfolioCache::clear();
        return back()->with('success', 'Urutan pengalaman diperbarui!');
    }

    public function destroy(Experience $experience)
    {
        $this->experienceService->deleteExperience($experience);
        PortfolioCache::clear();
        return back()->with('success', 'Pengalaman berhasil dihapus!');
    }
}
