<?php

namespace Tests\Feature;

use App\Models\ServiceOffering;
use App\Http\Controllers\SurveyServiceController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminServiceOfferingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_multiple_service_images(): void
    {
        Storage::fake('public');

        $this->withSession(['admin_authenticated' => true])
            ->post('/admin/layanan', [
                'type' => 'non_construction',
                'title' => 'Jasa Survey',
                'summary' => 'Dokumentasi survei teknis.',
                'items' => "Survei LHR\nSurvei Topografi",
                'image' => [
                    $this->fakePng('survei-1.png'),
                    $this->fakePng('survei-2.png'),
                    $this->fakePng('survei-3.png'),
                ],
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/layanan');

        $service = ServiceOffering::query()
            ->where('title', 'Jasa Survey')
            ->where('summary', 'Dokumentasi survei teknis.')
            ->firstOrFail();

        $this->assertCount(3, $service->image_paths);
        $this->assertSame($service->image_paths[0], $service->image_path);

        foreach ($service->image_paths as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_survey_service_page_uses_managed_gallery_images(): void
    {
        ServiceOffering::query()->create([
            'type' => 'non_construction',
            'title' => 'Jasa Survey',
            'summary' => 'Dokumentasi survei teknis.',
            'items' => ['Survei LHR'],
            'image_path' => 'service-offerings/survei-1.png',
            'image_paths' => [
                'service-offerings/survei-1.png',
                'service-offerings/survei-2.png',
                'service-offerings/survei-3.png',
                'service-offerings/survei-4.png',
                'service-offerings/survei-5.png',
                'service-offerings/survei-6.png',
            ],
            'is_published' => true,
        ]);

        $view = app(SurveyServiceController::class)();
        $surveyServices = $view->getData()['surveyServices'];
        $gallery = $surveyServices->first()['gallery'];

        $this->assertCount(6, $gallery);
        $this->assertStringContainsString('service-offerings/survei-1.png', $gallery[0]);
        $this->assertStringContainsString('service-offerings/survei-6.png', $gallery[5]);
    }

    public function test_admin_can_append_service_images_when_updating(): void
    {
        Storage::fake('public');

        $service = ServiceOffering::query()->create([
            'type' => 'non_construction',
            'title' => 'Jasa Survey',
            'summary' => 'Dokumentasi survei teknis.',
            'items' => ['Survei LHR'],
            'image_path' => 'service-offerings/lama-1.png',
            'image_paths' => [
                'service-offerings/lama-1.png',
                'service-offerings/lama-2.png',
            ],
            'is_published' => true,
        ]);

        $this->withSession(['admin_authenticated' => true])
            ->put('/admin/layanan/' . $service->id, [
                'type' => 'non_construction',
                'title' => 'Jasa Survey',
                'summary' => 'Dokumentasi survei teknis.',
                'items' => 'Survei LHR',
                'image' => [
                    $this->fakePng('baru-1.png'),
                    $this->fakePng('baru-2.png'),
                ],
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/layanan');

        $service->refresh();

        $this->assertCount(4, $service->image_paths);
        $this->assertSame('service-offerings/lama-1.png', $service->image_path);
        $this->assertSame('service-offerings/lama-1.png', $service->image_paths[0]);
        $this->assertSame('service-offerings/lama-2.png', $service->image_paths[1]);

        foreach (array_slice($service->image_paths, 2) as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_admin_can_upload_service_pdf_document(): void
    {
        Storage::fake('public');

        $this->withSession(['admin_authenticated' => true])
            ->post('/admin/layanan', [
                'type' => 'construction',
                'code' => 'RK001',
                'title' => 'Jasa Rekayasa Konstruksi Bangunan Gedung Hunian dan Non Hunian',
                'summary' => 'Dokumen legalitas layanan.',
                'items' => 'Sertifikat badan usaha',
                'pdf' => $this->fakePdf('sbu-rk001.pdf'),
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/layanan');

        $service = ServiceOffering::query()
            ->where('title', 'Jasa Rekayasa Konstruksi Bangunan Gedung Hunian dan Non Hunian')
            ->where('summary', 'Dokumen legalitas layanan.')
            ->firstOrFail();

        $this->assertNotNull($service->pdf_path);
        Storage::disk('public')->assertExists($service->pdf_path);
    }

    public function test_legalities_page_lists_service_pdf_documents(): void
    {
        ServiceOffering::query()->create([
            'type' => 'construction',
            'code' => 'RK001',
            'title' => 'Jasa Rekayasa Konstruksi Bangunan Gedung Hunian dan Non Hunian',
            'summary' => 'Dokumen legalitas layanan.',
            'items' => ['Sertifikat badan usaha'],
            'pdf_path' => 'service-documents/sbu-rk001.pdf',
            'is_published' => true,
        ]);

        $view = Route::getRoutes()
            ->getByName('legalities')
            ->getAction('uses')();

        $serviceDocuments = $view->getData()['serviceDocuments'];

        $this->assertCount(1, $serviceDocuments);
        $this->assertSame('service-documents/sbu-rk001.pdf', $serviceDocuments->first()->pdf_path);
    }

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function fakePdf(string $name): UploadedFile
    {
        return UploadedFile::fake()->create($name, 100, 'application/pdf');
    }
}
