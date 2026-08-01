<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPortfolioProjectController extends Controller
{
public function index(): View
{
    $projects = PortfolioProject::query()
        ->when(request('search'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('client', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        })
        ->when(request('category'), fn ($query, $category) => $query->where('category', $category))
        ->latest()
        ->get();

    return view('admin.portfolio', ['projects' => $projects, 'portfolioPage' => CompanyProfile::singleton()]);
}
    public function create(): View
    {
        return view('admin.portfolio-create', ['provinces' => PortfolioProject::provinceOptions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $paths = collect($request->file('images', []))->filter()->map(fn ($file) => $file->store('portfolio-projects', 'public'))->values()->all();
        $data['image_paths'] = $paths;
        $data['image_path'] = $paths[0] ?? null;
        $data['cover_image_path'] = $request->hasFile('cover_image') ? $request->file('cover_image')->store('portfolio-covers', 'public') : null;
        unset($data['images'], $data['deleted_images'], $data['cover_image'], $data['remove_cover_image']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published', true);

        PortfolioProject::query()->create($data);

        return redirect('/admin/portfolio')->with('status', 'Project portfolio berhasil ditambahkan.');
    }

    public function edit(PortfolioProject $portfolioProject): View
    {
        return view('admin.portfolio-edit', [
            'portfolioProject' => $portfolioProject,
            'project' => $portfolioProject,
            'provinces' => PortfolioProject::provinceOptions([$portfolioProject]),
        ]);
    }

    public function update(Request $request, PortfolioProject $portfolioProject): RedirectResponse
    {
        $data = $this->validatedData($request, false);

        $paths = collect($portfolioProject->imagePaths())->reject(fn ($path) => collect($data['deleted_images'] ?? [])->contains($path))->values();
        $newImages = collect($request->file('images', []))->filter();
        if ($paths->count() + $newImages->count() > 5) return back()->withErrors(['images' => 'Setiap portofolio maksimal memiliki 5 gambar.'])->withInput();
        $deleted = collect($portfolioProject->imagePaths())->diff($paths);
        foreach ($deleted as $path) Storage::disk('public')->delete($path);
        $paths = $paths->concat($newImages->map(fn ($file) => $file->store('portfolio-projects', 'public')))->values()->all();
        $data['image_paths'] = $paths;
        $data['image_path'] = $paths[0] ?? null;
        if ($request->boolean('remove_cover_image') && $portfolioProject->cover_image_path) {
            Storage::disk('public')->delete($portfolioProject->cover_image_path);
            $data['cover_image_path'] = null;
        }
        if ($request->hasFile('cover_image')) {
            if ($portfolioProject->cover_image_path) Storage::disk('public')->delete($portfolioProject->cover_image_path);
            $data['cover_image_path'] = $request->file('cover_image')->store('portfolio-covers', 'public');
        }
        unset($data['images'], $data['deleted_images'], $data['cover_image'], $data['remove_cover_image']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        $portfolioProject->update($data);

        return redirect('/admin/portfolio')->with('status', 'Project portfolio berhasil diperbarui.');
    }

    public function destroy(PortfolioProject $portfolioProject): RedirectResponse
    {
        foreach ($portfolioProject->imagePaths() as $path) Storage::disk('public')->delete($path);
        if ($portfolioProject->cover_image_path) Storage::disk('public')->delete($portfolioProject->cover_image_path);

        $portfolioProject->delete();

        return redirect('/admin/portfolio')->with('status', 'Project portfolio berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'client' => ['nullable', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'province' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'string', 'max:20'],
            'description' => ['required', 'string', 'max:1200'],
            'images' => [$imageRequired ? 'required' : 'nullable', 'array', 'max:5', ...($imageRequired ? ['min:1'] : [])],
            'images.*' => ['image', 'max:4096'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'remove_cover_image' => ['nullable', 'boolean'],
            'deleted_images' => ['nullable', 'array'],
            'deleted_images.*' => ['string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }
}
