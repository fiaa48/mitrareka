<?php

namespace App\Http\Controllers;

use App\Models\ServiceOffering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminServiceOfferingController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $categories = [
            'sipil-sda' => ['label' => 'Sipil SDA', 'codes' => ['RK002']],
            'sipil-transportasi' => ['label' => 'Sipil Transportasi', 'codes' => ['RK003']],
            'rekayasa-lainnya' => ['label' => 'Rekayasa Lainnya', 'codes' => ['RK001', 'RK005']],
            'pemanfaatan-ruang' => ['label' => 'Pemanfaatan Ruang', 'codes' => ['AL001']],
            'pengembangan-wilayah' => ['label' => 'Pengembangan Wilayah', 'codes' => ['AL002', 'AL003 / PR102']],
            'lingkungan-lansekap' => ['label' => 'Lingkungan & Lansekap', 'codes' => ['AL004 / PR103']],
        ];
        $selectedCategory = request('category');

        if (! $selectedCategory) {
            return redirect()->route('layanan.index', ['category' => 'sipil-sda']);
        }

        $services = ServiceOffering::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->when(isset($categories[$selectedCategory]), fn ($query) => $query->whereIn('code', $categories[$selectedCategory]['codes']))
            ->when(request('sort_by'), function ($query, $sortBy) {
                $sortDir = request('sort_dir', 'asc');
                if (in_array($sortBy, ['title', 'code', 'is_published'])) {
                    $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
                }
            }, function ($query) {
                $query->orderBy('type')->orderBy('sort_order')->latest();
            })
            ->get();

        return view('admin.services', compact('services', 'categories', 'selectedCategory'));
    }
    public function create(): View
    {
        return view('admin.services-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $paths = $this->storeUploadedImages($request);
            $data['image_path'] = $paths[0] ?? null;
            $data['image_paths'] = $paths;
        }

        // ─── PERBAIKAN: Simpan nama asli PDF ───
        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');
            $data['pdf_path'] = $file->store('service-documents', 'public');
            $data['pdf_original_name'] = $file->getClientOriginalName();
        }

        $data['items'] = $this->splitItems($data['items'] ?? '');
        $data['is_published'] = $request->boolean('is_published', true);

        unset($data['image'], $data['pdf'], $data['deleted_images']);

        ServiceOffering::query()->create($data);

        return redirect('/admin/layanan')->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function edit(ServiceOffering $layanan): View
    {
        return view('admin.services-edit', ['service' => $layanan]);
    }

    public function update(Request $request, ServiceOffering $layanan): RedirectResponse
    {
        $data = $this->validatedData($request);

        // Path gambar yang dicentang untuk dihapus dari form edit.
        $deletedImages = collect($request->input('deleted_images', []));

        // Sisa gambar lama setelah yang dihapus dibuang.
        $remainingPaths = collect($layanan->imagePaths())
            ->reject(fn (string $path) => $deletedImages->contains($path))
            ->values();

        $hasNewImages = $request->hasFile('image');

        if ($hasNewImages || $deletedImages->isNotEmpty()) {
            $newPaths = $hasNewImages ? $this->storeUploadedImages($request) : [];

            $paths = $remainingPaths
                ->concat($newPaths)
                ->unique()
                ->values()
                ->all();

            foreach ($deletedImages as $deletedPath) {
                if (! str_starts_with($deletedPath, 'http') && ! str_starts_with($deletedPath, 'images/')) {
                    Storage::disk('public')->delete($deletedPath);
                }
            }

            $data['image_path'] = $paths[0] ?? null;
            $data['image_paths'] = $paths;

            if (empty($paths)) {
                $data['legacy_image'] = null;
            }
        }

        // ─── PERBAIKAN: Update PDF dengan nama asli ───
        if ($request->hasFile('pdf')) {
            $this->deleteStoredPdf($layanan);

            $file = $request->file('pdf');
            $data['pdf_path'] = $file->store('service-documents', 'public');
            $data['pdf_original_name'] = $file->getClientOriginalName();
        }

        $data['items'] = $this->splitItems($data['items'] ?? '');
        $data['is_published'] = $request->boolean('is_published');

        unset($data['image'], $data['pdf'], $data['deleted_images']);

        $layanan->update($data);

        return redirect('/admin/layanan')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(ServiceOffering $layanan): RedirectResponse
    {
        $this->deleteStoredImages($layanan);
        $this->deleteStoredPdf($layanan);

        $layanan->delete();

        return redirect('/admin/layanan')->with('status', 'Layanan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:construction,non_construction'],
            'code' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['required', 'string', 'max:1200'],
            'items' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'array'],
            'image.*' => ['image', 'max:4096'],
            'deleted_images' => ['nullable', 'array'],
            'deleted_images.*' => ['string'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'masa_berlaku' => ['nullable', 'string', 'max:50'],
            'penerbit' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    private function storeUploadedImages(Request $request): array
    {
        return collect($request->file('image', []))
            ->filter()
            ->map(fn ($file) => $file->store('service-offerings', 'public'))
            ->values()
            ->all();
    }

    private function deleteStoredImages(ServiceOffering $service): void
    {
        foreach ($service->imagePaths() as $path) {
            if (! str_starts_with($path, 'http') && ! str_starts_with($path, 'images/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    private function deleteStoredPdf(ServiceOffering $service): void
    {
        if ($service->pdf_path && ! str_starts_with($service->pdf_path, 'http')) {
            Storage::disk('public')->delete($service->pdf_path);
        }
    }

    private function splitItems(string $items): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $items))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
