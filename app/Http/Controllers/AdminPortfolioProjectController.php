<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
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

    return view('admin.portfolio', compact('projects'));
}
    public function create(): View
    {
        return view('admin.portfolio-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio-projects', 'public');
        }

        unset($data['image']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published', true);

        PortfolioProject::query()->create($data);

        return redirect('/admin/portfolio')->with('status', 'Project portfolio berhasil ditambahkan.');
    }

    public function edit(PortfolioProject $portfolioProject): View
    {
        return view('admin.portfolio-edit', compact('portfolioProject'));
    }

    public function update(Request $request, PortfolioProject $portfolioProject): RedirectResponse
    {
        $data = $this->validatedData($request, false);

        if ($request->hasFile('image')) {
            if ($portfolioProject->image_path) {
                Storage::disk('public')->delete($portfolioProject->image_path);
            }

            $data['image_path'] = $request->file('image')->store('portfolio-projects', 'public');
        }

        unset($data['image']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        $portfolioProject->update($data);

        return redirect('/admin/portfolio')->with('status', 'Project portfolio berhasil diperbarui.');
    }

    public function destroy(PortfolioProject $portfolioProject): RedirectResponse
    {
        if ($portfolioProject->image_path) {
            Storage::disk('public')->delete($portfolioProject->image_path);
        }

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
            'year' => ['nullable', 'string', 'max:20'],
            'description' => ['required', 'string', 'max:1200'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }
}
