<?php

// namespace App\Http\Controllers;

// use App\Models\AttendanceQrToken;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\Http\Request;
// use Illuminate\Support\Carbon;
// use Illuminate\Support\Facades\Http;
// use Illuminate\Support\Str;
// use Illuminate\View\View;
// use Symfony\Component\HttpFoundation\Response;

// class AdminAttendanceQrController extends Controller
// {
//     public function index(): View
//     {
//         return view('admin.attendance-qr', ['token' => AttendanceQrToken::query()->where('is_active', true)->latest()->first()]);
//     }

//     public function generate(Request $request): RedirectResponse
//     {
//         AttendanceQrToken::query()->where('is_active', true)->update(['is_active' => false]);
//         AttendanceQrToken::query()->create([
//             'token' => 'MR-'.Str::upper(Str::random(12)),
//             'is_active' => true,
//             'expires_at' => null,
//         ]);
//         return redirect()->route('admin.attendance.qr.index')->with('status', 'QR Code baru telah aktif. QR Code sebelumnya otomatis dinonaktifkan.');
//     }

//     public function download(string $format): Response
//     {
//         abort_unless(in_array($format, ['png', 'pdf'], true), 404);
//         $token = AttendanceQrToken::query()->where('is_active', true)->latest()->firstOrFail();
//         $png = $this->qrPng($token->token);
//         $filename = 'qr-absensi-perusahaan-'.Str::lower($token->token);
//         if ($format === 'png') return response($png, 200, ['Content-Type' => 'image/png', 'Content-Disposition' => 'attachment; filename="'.$filename.'.png"']);
//         return response($this->qrPdf($png, $token), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="'.$filename.'.pdf"']);
//     }

//     private function qrPng(string $token): string
//     {
//         $response = Http::timeout(15)->get('https://api.qrserver.com/v1/create-qr-code/', ['size' => '1600x1600', 'format' => 'png', 'ecc' => 'M', 'data' => $token]);
//         abort_unless($response->successful() && str_starts_with((string) $response->header('Content-Type'), 'image/png'), 502, 'QR Code tidak dapat dibuat saat ini.');
//         return $response->body();
//     }

//     private function qrPdf(string $png, AttendanceQrToken $token): string
//     {
//         $image = @imagecreatefromstring($png); abort_unless($image, 502, 'QR Code tidak dapat diproses saat ini.');
//         $width = imagesx($image); $height = imagesy($image); ob_start(); imagejpeg($image, null, 95); $jpeg = (string) ob_get_clean(); imagedestroy($image);
//         $created = $token->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';
//         $content = '0.98 0.99 1 rg 0 0 595 842 re f 0.03 0.11 0.23 rg 0 700 595 142 re f '
//             .'BT /F2 24 Tf 42 790 Td 1 1 1 rg (QR CODE ABSENSI PERUSAHAAN) Tj ET '
//             .'BT /F1 11 Tf 42 766 Td 0.80 0.88 0.96 rg (PT Mitra Reka Infrastruktur - berlaku di seluruh cabang) Tj ET '
//             .'1 1 1 rg 117 240 360 360 re f q 330 0 0 330 132 255 cm /QR Do Q '
//             .'BT /F1 11 Tf 42 183 Td 0.31 0.40 0.49 rg (Kode: '.$token->token.') Tj ET '
//             .'BT /F1 10 Tf 42 163 Td 0.31 0.40 0.49 rg (Dibuat: '.$created.') Tj ET '
//             .'BT /F1 9 Tf 42 110 Td 0.31 0.40 0.49 rg (Tempelkan di setiap kantor. QR berlaku sampai diganti admin.) Tj ET ';
//         $imageObject = '<< /Type /XObject /Subtype /Image /Width '.$width.' /Height '.$height.' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($jpeg).' >>' . "\nstream\n" . $jpeg . "\nendstream";
//         $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>', 3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> /F2 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> >> /XObject << /QR 5 0 R >> >> /Contents 4 0 R >>', 4 => '<< /Length '.strlen($content).' >>' . "\nstream\n" . $content . "\nendstream", 5 => $imageObject];
//         $pdf = "%PDF-1.4\n"; $offsets = [0]; foreach ($objects as $id => $object) { $offsets[$id] = strlen($pdf); $pdf .= $id." 0 obj\n".$object."\nendobj\n"; }
//         $xref = strlen($pdf); $pdf .= "xref\n0 6\n0000000000 65535 f \n"; for ($id = 1; $id <= 5; $id++) $pdf .= sprintf('%010d 00000 n ', $offsets[$id])."\n";
//         return $pdf."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
//     }
// }

namespace App\Http\Controllers;

use App\Models\AttendanceQrToken;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminAttendanceQrController extends Controller
{
    public function index(): View
    {
        $token = AttendanceQrToken::query()
            ->with('workLocation')
            ->where('is_active', true)
            ->latest()
            ->first();

        $locations = WorkLocation::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.attendance-qr', compact('token', 'locations'));
    }

    /**
     * Membuat QR baru untuk lokasi kantor yang dipilih.
     */
    public function generate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'work_location_id' => [
                'required',
                'integer',
                'exists:work_locations,id',
            ],
        ]);

        // Nonaktifkan QR lama
        AttendanceQrToken::query()
            ->where('is_active', true)
            ->update([
                'is_active' => false,
            ]);

        // Buat QR baru
        AttendanceQrToken::query()->create([
            'token' => 'MR-' . Str::upper(Str::random(12)),
            'work_location_id' => $data['work_location_id'],
            'is_active' => true,
            'expires_at' => null,
        ]);

        return redirect()
            ->route('admin.attendance.qr.index')
            ->with(
                'status',
                'QR Code baru berhasil dibuat dan terhubung dengan lokasi kantor.'
            );
    }

    /**
     * Download QR dalam PNG / PDF.
     */
    public function download(string $format): Response
    {
        abort_unless(
            in_array($format, ['png', 'pdf'], true),
            404
        );

        $token = AttendanceQrToken::query()
            ->with('workLocation')
            ->where('is_active', true)
            ->latest()
            ->firstOrFail();

        $png = $this->qrPng($token->token);

        $filename = 'qr-absensi-' . Str::lower($token->token);

        if ($format === 'png') {
            return response($png, 200, [
                'Content-Type' => 'image/png',
                'Content-Disposition' =>
                    'attachment; filename="' . $filename . '.png"',
                'Content-Length' => (string) strlen($png),
            ]);
        }

        return response(
            $this->qrPdf($png, $token),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' =>
                    'attachment; filename="' . $filename . '.pdf"',
            ]
        );
    }

    /**
     * Generate QR PNG.
     */
    private function qrPng(string $token): string
    {
        $response = Http::timeout(15)->get(
            'https://api.qrserver.com/v1/create-qr-code/',
            [
                'size' => '1600x1600',
                'format' => 'png',
                'ecc' => 'M',
                'data' => $token,
            ]
        );

        abort_unless(
            $response->successful() &&
            str_starts_with(
                (string) $response->header('Content-Type'),
                'image/png'
            ),
            502,
            'QR Code tidak dapat dibuat saat ini.'
        );

        return $response->body();
    }

    /**
     * Generate PDF QR.
     */
    private function qrPdf(
        string $png,
        AttendanceQrToken $token
    ): string {
        $image = @imagecreatefromstring($png);

        abort_unless(
            $image,
            502,
            'QR Code tidak dapat diproses saat ini.'
        );

        $width = imagesx($image);
        $height = imagesy($image);

        ob_start();

        imagejpeg(
            $image,
            null,
            95
        );

        $jpeg = (string) ob_get_clean();

        imagedestroy($image);

        $location = $this->pdfEscape(
            $token->workLocation?->name ?? 'Kantor'
        );

        $code = $this->pdfEscape(
            $token->token
        );

        $created = $token->created_at
            ->timezone('Asia/Jakarta')
            ->format('d/m/Y H:i') . ' WIB';

        $content =
            '0.98 0.99 1 rg 0 0 595 842 re f ' .

            '0.03 0.11 0.23 rg 0 700 595 142 re f ' .

            'BT /F2 24 Tf 42 790 Td ' .
            '1 1 1 rg ' .
            '(QR CODE ABSENSI KANTOR) Tj ET ' .

            'BT /F1 11 Tf 42 766 Td ' .
            '0.80 0.88 0.96 rg ' .
            '(PT Mitra Reka Infrastruktur) Tj ET ' .

            '1 1 1 rg ' .
            '117 240 360 360 re f ' .

            'q 330 0 0 330 132 255 cm ' .
            '/QR Do Q ' .

            'BT /F2 14 Tf 42 205 Td ' .
            '0.03 0.11 0.23 rg ' .
            '(' . $location . ') Tj ET ' .

            'BT /F1 11 Tf 42 183 Td ' .
            '0.31 0.40 0.49 rg ' .
            '(Kode: ' . $code . ') Tj ET ' .

            'BT /F1 10 Tf 42 163 Td ' .
            '0.31 0.40 0.49 rg ' .
            '(Dibuat: ' . $created . ') Tj ET ' .

            'BT /F1 9 Tf 42 110 Td ' .
            '0.31 0.40 0.49 rg ' .
            '(QR aktif sampai diganti oleh admin.) Tj ET ';

        $imageObject =
            '<< /Type /XObject ' .
            '/Subtype /Image ' .
            '/Width ' . $width . ' ' .
            '/Height ' . $height . ' ' .
            '/ColorSpace /DeviceRGB ' .
            '/BitsPerComponent 8 ' .
            '/Filter /DCTDecode ' .
            '/Length ' . strlen($jpeg) .
            ' >>' .
            "\nstream\n" .
            $jpeg .
            "\nendstream";

        $objects = [
            1 =>
                '<< /Type /Catalog /Pages 2 0 R >>',

            2 =>
                '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',

            3 =>
                '<< /Type /Page ' .
                '/Parent 2 0 R ' .
                '/MediaBox [0 0 595 842] ' .
                '/Resources << ' .
                '/Font << ' .
                '/F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> ' .
                '/F2 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> ' .
                '>> ' .
                '/XObject << /QR 5 0 R >> ' .
                '>> ' .
                '/Contents 4 0 R >>',

            4 =>
                '<< /Length ' .
                strlen($content) .
                ' >>' .
                "\nstream\n" .
                $content .
                "\nendstream",

            5 => $imageObject,
        ];

        $pdf = "%PDF-1.4\n";

        $offsets = [0];

        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);

            $pdf .=
                $id .
                " 0 obj\n" .
                $object .
                "\nendobj\n";
        }

        $xref = strlen($pdf);

        $pdf .=
            "xref\n" .
            "0 6\n" .
            "0000000000 65535 f \n";

        for ($id = 1; $id <= 5; $id++) {
            $pdf .= sprintf(
                '%010d 00000 n ',
                $offsets[$id]
            ) . "\n";
        }

        return
            $pdf .
            "trailer << /Size 6 /Root 1 0 R >>\n" .
            "startxref\n" .
            $xref .
            "\n%%EOF";
    }

    private function pdfEscape(string $value): string
    {
        $encoded = iconv(
            'UTF-8',
            'Windows-1252//TRANSLIT',
            $value
        ) ?: $value;

        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            $encoded
        );
    }
}
