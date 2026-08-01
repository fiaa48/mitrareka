<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.company-profile', ['profile' => CompanyProfile::singleton()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'about_title' => ['required', 'string', 'max:255'],
            'about_subtitle' => ['nullable', 'string', 'max:2000'],
            'history_title' => ['nullable', 'string', 'max:255'],
            'history' => ['nullable', 'string', 'max:5000'],
            'vision' => ['nullable', 'string', 'max:3000'],
            'missions' => ['nullable', 'string', 'max:3000'],
            'management' => ['nullable', 'array', 'max:50'],
            'management.*.name' => ['nullable', 'string', 'max:255'],
            'management.*.role' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'array', 'max:100'],
            'organization.*.unit' => ['nullable', 'string', 'max:255'],
            'organization.*.function' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'team_images' => ['nullable', 'array', 'max:3'],
            'team_images.*' => ['image', 'max:5120'],
            'deleted_team_images' => ['nullable', 'array'],
            'deleted_team_images.*' => ['string'],
        ]);

        $profile = CompanyProfile::singleton();
        $data['missions'] = collect(preg_split('/\r\n|\r|\n/', $data['missions'] ?? ''))->map(fn ($value) => trim($value))->filter()->values()->all();
        $data['management'] = collect($data['management'] ?? [])
            ->map(fn ($item) => ['name' => trim($item['name'] ?? ''), 'role' => trim($item['role'] ?? '')])
            ->filter(fn ($item) => filled($item['name']))
            ->map(fn ($item) => $item['name'] . ' | ' . $item['role'])
            ->implode("\n");
        $data['organization'] = collect($data['organization'] ?? [])
            ->map(fn ($item) => ['unit' => trim($item['unit'] ?? ''), 'function' => trim($item['function'] ?? '')])
            ->filter(fn ($item) => filled($item['unit']))
            ->map(fn ($item) => $item['unit'] . ' | ' . $item['function'])
            ->implode("\n");

        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image_path) Storage::disk('public')->delete($profile->hero_image_path);
            $data['hero_image_path'] = $request->file('hero_image')->store('company-profile', 'public');
        }

        $paths = collect($profile->team_image_paths ?: []);
        foreach ($request->input('deleted_team_images', []) as $path) {
            if ($paths->contains($path)) {
                Storage::disk('public')->delete($path);
                $paths = $paths->reject(fn ($item) => $item === $path);
            }
        }

        $new = collect($request->file('team_images', []));
        if ($paths->count() + $new->count() > 3) return back()->withErrors(['team_images' => 'Foto tim maksimal 3 foto.'])->withInput();
        if ($new->isNotEmpty() || $request->filled('deleted_team_images')) $data['team_image_paths'] = $paths->concat($new->map(fn ($image) => $image->store('company-profile/team', 'public')))->values()->all();

        unset($data['hero_image'], $data['team_images'], $data['deleted_team_images']);
        $profile->update($data);

        return back()->with('status', 'Profil perusahaan berhasil diperbarui.');
    }

    public function editLegalities(): View
    {
        return view('admin.legalities', ['profile' => CompanyProfile::singleton()]);
    }

    public function updateLegalities(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'legal_documents' => ['nullable', 'array', 'max:50'],
            'legal_documents.*.title' => ['nullable', 'string', 'max:255'],
            'legal_documents.*.value' => ['nullable', 'string', 'max:255'],
            'legal_documents.*.detail' => ['nullable', 'string', 'max:2000'],
            'sbu_documents' => ['nullable', 'array', 'max:100'],
            'sbu_documents.*.code' => ['nullable', 'string', 'max:100'],
            'sbu_documents.*.title' => ['nullable', 'string', 'max:1000'],
            'sbu_documents.*.valid' => ['nullable', 'string', 'max:255'],
            'sbu_documents.*.issuer' => ['nullable', 'string', 'max:255'],
            'non_construction_legalities' => ['nullable', 'array', 'max:50'],
            'non_construction_legalities.*.title' => ['nullable', 'string', 'max:255'],
        ]);

        $documents = collect($data['legal_documents'] ?? [])->map(fn ($item) => ['title' => trim($item['title'] ?? ''), 'value' => trim($item['value'] ?? ''), 'detail' => trim($item['detail'] ?? '')])->filter(fn ($item) => filled($item['title']))->values()->all();
        $sbu = collect($data['sbu_documents'] ?? [])->map(fn ($item) => ['code' => trim($item['code'] ?? ''), 'title' => trim($item['title'] ?? ''), 'valid' => trim($item['valid'] ?? ''), 'issuer' => trim($item['issuer'] ?? '')])->filter(fn ($item) => filled($item['code']) || filled($item['title']))->values()->all();
        $nonConstruction = collect($data['non_construction_legalities'] ?? [])->map(fn ($item) => trim($item['title'] ?? ''))->filter()->values()->all();

        CompanyProfile::singleton()->update(['legal_documents' => $documents, 'sbu_documents' => $sbu, 'non_construction_legalities' => $nonConstruction]);

        return back()->with('status', 'Data legalitas berhasil diperbarui.');
    }
}
