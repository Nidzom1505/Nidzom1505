<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\ProfileService;
use App\Models\Profile;
use App\Support\PortfolioCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileAdminController extends Controller
{
    protected $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function edit()
    {
        $profile = Profile::first();
        return view('pages.admin.profileEdit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $validated = $request->validate([
            'nickname'         => 'required|string|max:255',
            'headline'         => 'required|string',
            'biografi_pendek'  => 'required',
            'biografi_lengkap' => 'required',
            'lokasi'           => 'required',
            'is_available'     => 'nullable',
            'foto_profil'      => 'nullable|image|mimes:jpeg,png,jpg|max:6000',
            'resume_link'      => 'nullable|mimes:pdf|max:3072',
        ]);

        $this->profileService->updateProfile($profile, $validated);
        PortfolioCache::clear();

        return back()->with('success', 'Profile updated successfully!');
    }
}
