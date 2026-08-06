<?php

namespace App\Http\Controllers;

use App\Models\SurveyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminSurveyServiceController extends Controller
{
    public function index(): View { 
        $services = SurveyService::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->when(request('sort_by'), function ($query, $sortBy) {
                $sortDir = request('sort_dir', 'asc');
                if (in_array($sortBy, ['title', 'is_published'])) {
                    $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
                }
            }, function ($query) {
                $query->orderBy('sort_order')->orderBy('title');
            })
            ->get();
        return view('admin.survey-services.index', ['services' => $services]); 
    }
    public function create(): View { return view('admin.survey-services.form', ['service' => new SurveyService(), 'action' => route('admin.survey-services.store'), 'method' => 'POST']); }
    public function store(Request $request): RedirectResponse { $service = SurveyService::create($this->payload($request)); return redirect()->route('admin.survey-services.edit', $service)->with('status', 'Jasa survei berhasil ditambahkan.'); }
    public function edit(SurveyService $surveyService): View { return view('admin.survey-services.form', ['service' => $surveyService, 'action' => route('admin.survey-services.update', $surveyService), 'method' => 'PUT']); }
    public function update(Request $request, SurveyService $surveyService): RedirectResponse { $surveyService->update($this->payload($request, $surveyService)); return back()->with('status', 'Jasa survei berhasil diperbarui.'); }
    public function destroy(SurveyService $surveyService): RedirectResponse { $this->deleteImages($surveyService->image_paths ?: []); $surveyService->delete(); return redirect()->route('admin.survey-services.index')->with('status', 'Jasa survei berhasil dihapus.'); }

    private function payload(Request $request, ?SurveyService $service = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'], 'description' => ['nullable', 'string', 'max:5000'],
            'objectives' => ['nullable', 'string', 'max:3000'], 'benefits' => ['nullable', 'string', 'max:3000'],
            'applications' => ['nullable', 'string', 'max:3000'], 'deliverables' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'], 'is_published' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:5'], 'images.*' => ['image', 'max:4096'],
            'deleted_images' => ['nullable', 'array'], 'deleted_images.*' => ['string'],
        ]);
        $paths = collect($service?->image_paths ?: [])->reject(fn ($path) => collect($data['deleted_images'] ?? [])->contains($path))->values();
        $newImages = collect($request->file('images', []))->filter();
        if ($paths->count() + $newImages->count() > 5) abort(422, 'Setiap jasa survei maksimal memiliki 5 foto.');
        $deleted = collect($service?->image_paths ?: [])->diff($paths);
        $this->deleteImages($deleted->all());
        $paths = $paths->concat($newImages->map(fn ($file) => $file->store('survey-services', 'public')))->values()->all();
        foreach (['objectives', 'benefits', 'applications', 'deliverables'] as $field) $data[$field] = $this->lines($data[$field] ?? '');
        $data['image_paths'] = $paths;
        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = $this->uniqueSlug($data['title'], $service);
        unset($data['images'], $data['deleted_images']);
        return $data;
    }
    private function lines(string $value): array { return collect(preg_split('/\r\n|\r|\n/', $value))->map(fn ($line) => trim($line))->filter()->values()->all(); }
    private function uniqueSlug(string $title, ?SurveyService $service): string { $base = Str::slug($title) ?: 'jasa-survei'; $slug = $base; $i = 2; while (SurveyService::query()->where('slug', $slug)->when($service, fn ($q) => $q->whereKeyNot($service->id))->exists()) $slug = $base . '-' . $i++; return $slug; }
    private function deleteImages(array $paths): void { foreach ($paths as $path) Storage::disk('public')->delete($path); }
}
