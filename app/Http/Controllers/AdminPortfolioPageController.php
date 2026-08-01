<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPortfolioPageController extends Controller
{
    public function edit(): View
    {
        return view('admin.portfolio-page', ['profile' => CompanyProfile::singleton()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'portfolio_hero_eyebrow' => ['required', 'string', 'max:80'],
            'portfolio_hero_title' => ['required', 'string', 'max:255'],
            'portfolio_hero_subtitle' => ['nullable', 'string', 'max:2000'],
            'portfolio_hero_image' => ['nullable', 'image', 'max:5120'],
            'remove_portfolio_hero_image' => ['nullable', 'boolean'],
        ]);
        $profile = CompanyProfile::singleton();
        if ($request->boolean('remove_portfolio_hero_image') && $profile->portfolio_hero_image_path) {
            Storage::disk('public')->delete($profile->portfolio_hero_image_path);
            $data['portfolio_hero_image_path'] = null;
        }
        if ($request->hasFile('portfolio_hero_image')) {
            if ($profile->portfolio_hero_image_path) Storage::disk('public')->delete($profile->portfolio_hero_image_path);
            $data['portfolio_hero_image_path'] = $request->file('portfolio_hero_image')->store('portfolio-page', 'public');
        }
        unset($data['portfolio_hero_image'], $data['remove_portfolio_hero_image']);
        $profile->update($data);
        return back()->with('status', 'Tampilan halaman Portofolio berhasil diperbarui.');
    }
}
