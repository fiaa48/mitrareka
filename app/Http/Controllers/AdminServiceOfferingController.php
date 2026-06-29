<?php

namespace App\Http\Controllers;

use App\Models\ServiceOffering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminServiceOfferingController extends Controller
{
    public function index(): View
    {
        $services = ServiceOffering::query()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.services', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('service-offerings', 'public');
        }

        $data['items'] = $this->splitItems($data['items'] ?? '');
        $data['is_published'] = $request->boolean('is_published', true);

        unset($data['image']);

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

        if ($request->hasFile('image')) {
            if ($layanan->image_path) {
                Storage::disk('public')->delete($layanan->image_path);
            }

            $data['image_path'] = $request->file('image')->store('service-offerings', 'public');
            $data['legacy_image'] = null;
        }

        $data['items'] = $this->splitItems($data['items'] ?? '');
        $data['is_published'] = $request->boolean('is_published');

        unset($data['image']);

        $layanan->update($data);

        return redirect('/admin/layanan')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(ServiceOffering $layanan): RedirectResponse
    {
        if ($layanan->image_path) {
            Storage::disk('public')->delete($layanan->image_path);
        }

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
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);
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
