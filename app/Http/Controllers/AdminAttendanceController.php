<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceQrToken;
use App\Models\Employee;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\View\View;

class AdminAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
            'location' => ['nullable', 'integer', 'exists:work_locations,id'],
            'month' => ['nullable', 'string'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
        ]);

        $selectedDate = Carbon::parse($data['date'] ?? today())->startOfDay();
        $attendancePeriod = $data['month'] ?? now('Asia/Jakarta')->format('Y-m');
        $employees = Employee::query()->where('is_active', true)->orderBy('name')->get();
        $employeesCount = $employees->count();
        
        $attendancesQuery = Attendance::query()
            ->with(['employee', 'workLocation'])
            ->when($data['employee_id'] ?? null, fn ($query, $employeeId) => $query->where('employee_id', $employeeId))
            ->whereHas('employee', fn ($query) => $query->where('is_active', true));

        if ($attendancePeriod && $attendancePeriod !== 'all-all') {
            $parts = explode('-', $attendancePeriod);
            if (count($parts) === 2) {
                if ($parts[0] !== 'all') $attendancesQuery->whereYear('attendance_date', $parts[0]);
                if ($parts[1] !== 'all') $attendancesQuery->whereMonth('attendance_date', $parts[1]);
            } else {
                $attendancesQuery->where('attendance_date', 'like', $attendancePeriod.'%');
            }
        }
        $attendances = $attendancesQuery->get();

        $locations = WorkLocation::query()
            ->where('is_active', true)
            ->with(['qrTokens' => fn ($query) => $query->latest()])
            ->get();

        $activeToken = AttendanceQrToken::query()->with('workLocation')->where('is_active', true)->latest()->first();
        $selectedLocation = $locations->firstWhere('id', (int) ($data['location'] ?? 0)) ?? $locations->first();
        $attendanceRows = $employees->map(function (Employee $employee) use ($attendances) {
            $attendance = $attendances->firstWhere('employee_id', $employee->id);

            return [
                'employee' => $employee,
                'attendance' => $attendance,
                'workLocation' => $attendance?->workLocation,
                'check_in_at' => $attendance?->check_in_at,
                'check_out_at' => $attendance?->check_out_at,
                'status' => $attendance
                    ? ($attendance->check_out_at ? 'checked_out' : $attendance->status)
                    : 'missing',
            ];
        });

        $stats = [
            'present' => $attendances->whereIn('status', ['present', 'late'])->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'checked_out' => $attendances->whereNotNull('check_out_at')->count(),
            'missing' => max($employeesCount - $attendances->count(), 0),
        ];

        return view('admin.attendance', compact('attendances', 'attendanceRows', 'locations', 'selectedLocation', 'activeToken', 'stats', 'employees', 'employeesCount', 'selectedDate'));
    }

    public function refreshToken(Request $request): RedirectResponse
    {
        AttendanceQrToken::query()->where('is_active', true)->update(['is_active' => false]);
        $this->createQrToken();

        return redirect()->route('admin.attendance.qr.index')->with('status', 'QR Code baru aktif dan siap diunduh untuk dicetak. QR Code sebelumnya tidak dapat digunakan lagi.');
    }

    public function downloadQr(Request $request, string $format): Response
    {
        abort_unless(in_array($format, ['png', 'pdf'], true), 404);
        $token = AttendanceQrToken::query()->with('workLocation')->where('is_active', true)->latest()->firstOrFail();
        $png = $this->qrPng($token->token);
        $filename = 'qr-absensi-'.Str::lower($token->token);

        if ($format === 'png') {
            return response($png, 200, [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="'.$filename.'.png"',
                'Content-Length' => (string) strlen($png),
            ]);
        }

        return response($this->qrPdf($png, $token), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'.pdf"',
        ]);
    }

    public function employeeDetail(Request $request, Employee $employee): View
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now('Asia/Jakarta')->format('Y-m');
        $records = Attendance::query()
            ->with('workLocation')
            ->where('employee_id', $employee->id)
            ->where('attendance_date', 'like', $month.'%')
            ->orderBy('attendance_date')
            ->get();
        $summary = [
            'days' => $records->count(),
            'present' => $records->where('status', 'present')->count(),
            'late' => $records->where('status', 'late')->count(),
            'office' => $records->where('check_in_method', '!=', 'field')->count(),
            'field' => $records->where('check_in_method', 'field')->count(),
            'absent' => $records->where('status', 'absent')->count(),
        ];
        $period = Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y');

        return view('admin.attendance-detail', compact('employee', 'records', 'summary', 'period', 'month'));
    }

    public function recordDetail(Attendance $attendance): View
    {
        $attendance->load(['employee', 'workLocation']);

        return view('admin.attendance-record-detail', compact('attendance'));
    }

    public function export(Request $request, string $format)
    {
        abort_unless(in_array($format, ['excel', 'pdf'], true), 404);
        $month = $request->validate(['month' => ['required', 'string']])['month'];
        
        $parts = explode('-', $month);
        $y = $parts[0] ?? 'all';
        $m = $parts[1] ?? 'all';
        
        if ($month === 'all-all') {
            $title = 'Rekap Absensi Semua Periode';
        } elseif ($y !== 'all' && $m !== 'all') {
            $title = 'Rekap Absensi '.Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y');
        } elseif ($y !== 'all') {
            $title = 'Rekap Absensi Tahun '.$y;
        } else {
            $title = 'Rekap Absensi Bulan '.Carbon::create()->month((int)$m)->translatedFormat('F');
        }

        $query = Attendance::query()->with(['employee', 'workLocation'])
            ->whereHas('employee', fn ($query) => $query->where('is_active', true))
            ->orderBy('attendance_date')->orderBy(Employee::select('name')->whereColumn('employees.id', 'attendances.employee_id'));
            
        if ($month !== 'all-all' && count($parts) === 2) {
            if ($y !== 'all') $query->whereYear('attendance_date', $y);
            if ($m !== 'all') $query->whereMonth('attendance_date', $m);
        } elseif ($month !== 'all-all') {
            $query->where('attendance_date', 'like', $month.'%');
        }
        $rows = $query->get();
        if ($format === 'excel') {
            $html = view('admin.attendance-export', compact('rows', 'title'))->render();

            return response($html, 200, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="rekap-absensi-'.$month.'.xls"']);
        }

        $printedBy = (string) $request->session()->get('admin_username', 'Admin');

        return response($this->simplePdf($title, $rows, $printedBy), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="rekap-absensi-'.$month.'.pdf"']);
    }

    private function simplePdf(string $title, $rows, string $printedBy = 'Admin'): string
    {
        $records = $rows->values();
        $summary = [
            'employees' => $records->pluck('employee_id')->filter()->unique()->count(),
            'days' => $records->pluck('attendance_date')->filter()->unique(fn ($date) => $date->format('Y-m-d'))->count(),
            'present' => $records->whereIn('status', ['present', 'late'])->count(),
            'late' => $records->where('status', 'late')->count(),
            'office' => $records->where('check_in_method', '!=', 'field')->count(),
            'field' => $records->where('check_in_method', 'field')->count(),
            // Query export hanya mengambil catatan absensi yang ada. Nilai ini
            // tetap ditampilkan agar format laporan siap mendukung status absen.
            'absent' => $records->where('status', 'absent')->count(),
        ];
        $printedAt = now('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB';
        $pages = [];
        $pages[] = ['type' => 'recap', 'rows' => $records->take(12)];
        $tableChunks = $records->slice(12)->chunk(18)->values();
        foreach ($tableChunks as $chunk) {
            $pages[] = ['type' => 'table', 'rows' => $chunk];
        }
        foreach ($records->where('check_in_method', 'field') as $item) {
            $pages[] = ['type' => 'field', 'item' => $item, 'image' => $this->pdfSelfie($item->check_out_selfie_path ?: $item->check_in_selfie_path)];
        }

        $count = count($pages);
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>'];
        $pageIds = range(3, 2 + $count);
        $contentStart = 3 + $count;
        $imageStart = $contentStart + $count;
        $logo = $this->pdfImage(public_path('images/mireka/logo.png'));
        $logoObjectId = $logo ? $imageStart : null;
        $nextImageId = $imageStart + ($logo ? 1 : 0);

        foreach ($pages as $index => $page) {
            $resources = '/Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> /F2 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> >>';
            $xObjects = [];
            if ($logoObjectId) {
                $xObjects[] = '/Logo '.$logoObjectId.' 0 R';
            }
            if (($page['image'] ?? null) !== null) {
                $pages[$index]['imageObjectId'] = $nextImageId;
                $xObjects[] = '/Photo '.$nextImageId.' 0 R';
                $nextImageId++;
            }
            if ($xObjects) {
                $resources .= ' /XObject << '.implode(' ', $xObjects).' >>';
            }
            $objects[3 + $index] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << '.$resources.' >> /Contents '.($contentStart + $index).' 0 R >>';
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', array_map(fn ($id) => $id.' 0 R', $pageIds)).'] /Count '.$count.' >>';

        foreach ($pages as $index => $page) {
            $pageNumber = $index + 1;
            $objects[$contentStart + $index] = match ($page['type']) {
                'recap' => $this->pdfRecapContent($title, $summary, $page['rows'], $printedAt, $printedBy, $pageNumber, $count, $logo),
                'table' => $this->pdfTableContent($title, $page['rows'], $printedAt, $pageNumber, $count, $logo),
                'field' => $this->pdfFieldContent($title, $page['item'], $page['image'], $printedAt, $pageNumber, $count, $logo),
            };
            if (($page['image'] ?? null) !== null) {
                $objects[$page['imageObjectId']] = $this->pdfImageObject($page['image']);
            }
        }
        if ($logo && $logoObjectId) $objects[$logoObjectId] = $this->pdfImageObject($logo);

        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $size = max(array_keys($objects)) + 1;
        $pdf .= 'xref'."\n0 ".$size."\n0000000000 65535 f \n";
        for ($id = 1; $id < $size; $id++) {
            $pdf .= isset($offsets[$id])
                ? sprintf('%010d 00000 n ', $offsets[$id])."\n"
                : "0000000000 65535 f \n";
        }

        return $pdf.'trailer << /Size '.$size.' /Root 1 0 R >>'."\nstartxref\n".$xref."\n%%EOF";
    }

    private function pdfRecapContent(string $title, array $summary, $rows, string $printedAt, string $printedBy, int $page, int $total, ?array $logo): string
    {
        $text = $this->pdfReportHeader($title, $printedAt, $printedBy, $logo);
        $text .= 'BT /F2 12 Tf 42 650 Td 0.05 0.16 0.27 rg (RINGKASAN STATISTIK) Tj ET ';
        
        // Draw Header Box
        $text .= '0.05 0.16 0.27 rg 42 620 510 20 re f ';
        $text .= 'BT /F2 8.5 Tf 52 626 Td 1 1 1 rg (DATA KEHADIRAN KESELURUHAN) Tj ET ';

        // Draw Body Box
        $text .= '0.98 0.99 1 rg 42 540 510 80 re f 0.86 0.90 0.94 RG 0.5 w 42 540 510 80 re S ';

        // Vertical separators
        $text .= '0.86 0.90 0.94 RG 0.5 w 212 550 m 212 610 l S ';
        $text .= '0.86 0.90 0.94 RG 0.5 w 382 550 m 382 610 l S ';
        
        $groups = [
            [
                ['Total Karyawan', $summary['employees']],
                ['Total Hari Kerja', $summary['days']],
            ],
            [
                ['Total Hadir', $summary['present']],
                ['Terlambat', $summary['late']],
                ['Tidak Hadir', $summary['absent']],
            ],
            [
                ['Absen Kantor', $summary['office']],
                ['Absen Lapangan', $summary['field']],
            ]
        ];
        
        $xOffsets = [52, 222, 392];
        foreach ($groups as $colIndex => $group) {
            $y = 600;
            foreach ($group as [$label, $value]) {
                $text .= 'BT /F1 9 Tf '.$xOffsets[$colIndex].' '.$y.' Td 0.28 0.39 0.49 rg ('.$label.') Tj ET ';
                $text .= 'BT /F2 9.5 Tf '.($xOffsets[$colIndex] + 90).' '.$y.' Td 0.05 0.16 0.27 rg (:   '.$value.') Tj ET ';
                $y -= 22;
            }
        }
        
        $text .= 'BT /F2 12 Tf 42 495 Td 0.05 0.16 0.27 rg (TABEL REKAP SELURUH KARYAWAN) Tj ET ';
        $text .= 'BT /F1 8 Tf 42 483 Td 0.38 0.46 0.54 rg (Menampilkan data rincian absensi per karyawan) Tj ET ';
        $text .= $this->pdfTable($rows, 470);
        $text .= $this->pdfFooter($printedAt, $page, $total);

        return '<< /Length '.strlen($text).' >>'."\nstream\n".$text."\nendstream";
    }

    private function pdfTableContent(string $title, $rows, string $printedAt, int $page, int $total, ?array $logo): string
    {
        $text = $this->pdfReportHeader($title, $printedAt, null, $logo);
        $text .= 'BT /F2 12 Tf 42 642 Td 0.05 0.16 0.27 rg (TABEL REKAP SELURUH KARYAWAN - LANJUTAN) Tj ET ';
        $text .= $this->pdfTable($rows, 615);
        $text .= $this->pdfFooter($printedAt, $page, $total);

        return '<< /Length '.strlen($text).' >>'."\nstream\n".$text."\nendstream";
    }

    private function pdfFieldContent(string $title, Attendance $item, ?array $image, string $printedAt, int $page, int $total, ?array $logo): string
    {
        $text = $this->pdfReportHeader($title, $printedAt, null, $logo);
        $text .= 'BT /F2 14 Tf 42 642 Td 0.05 0.16 0.27 rg (DETAIL ABSENSI LAPANGAN) Tj ET ';
        $text .= 'BT /F2 11 Tf 42 618 Td 0.05 0.16 0.27 rg (Nama: '.$this->pdfEscape($item->employee->name).') Tj ET ';
        
        $text .= '0.86 0.90 0.94 RG 0.5 w 42 605 m 553 605 l S '; // Separator line

        $details = [
            ['TANGGAL', $item->attendance_date->translatedFormat('d F Y')],
            ['JAM MASUK', ($item->check_in_at?->format('H:i') ?? '-').' WIB'],
            ['JAM PULANG', ($item->check_out_at?->format('H:i') ?? '-').' WIB'],
            ['LOKASI', $item->check_in_address ?: '-'],
            ['KOORDINAT', trim(($item->check_in_latitude ?? '-').', '.($item->check_in_longitude ?? '-'))],
            ['KETERANGAN', $item->check_out_activity ?: $item->check_in_activity ?: $item->note ?: '-'],
            ['STATUS', $this->pdfStatus($item)],
        ];
        
        // Left Column: Details
        $y = 590;
        foreach ($details as [$label, $value]) {
            // Label
            $text .= 'BT /F2 8 Tf 42 '.$y.' Td 0.38 0.46 0.54 rg ('.$label.') Tj ET ';
            
            // Colon
            $text .= 'BT /F1 9.5 Tf 125 '.$y.' Td 0.05 0.16 0.27 rg (:) Tj ET ';
            
            // Value Lines
            $wrapped = explode("\n", wordwrap($this->pdfEscape($value), 35, "\n", true));
            foreach ($wrapped as $i => $line) {
                $text .= 'BT /F1 9.5 Tf 135 '.($y - ($i * 14)).' Td 0.05 0.16 0.27 rg ('.$line.') Tj ET ';
            }
            
            $lineY = $y - ((count($wrapped) - 1) * 14) - 12;
            $text .= '0.93 0.95 0.97 RG 0.4 w 42 '.$lineY.' m 330 '.$lineY.' l S ';
            $y = $lineY - 16;
        }

        // Right Column: Photo Selfie Box
        $photoX = 350;
        $photoW = 203;
        $photoH = 250;
        $photoY = 605 - $photoH; // Top aligns with separator line at 605
        
        $text .= '0.98 0.99 1 rg '.$photoX.' '.$photoY.' '.$photoW.' '.$photoH.' re f 0.86 0.90 0.94 RG 0.5 w '.$photoX.' '.$photoY.' '.$photoW.' '.$photoH.' re S ';
        $text .= '0.05 0.16 0.27 rg '.$photoX.' '.($photoY + $photoH - 24).' '.$photoW.' 24 re f ';
        $text .= 'BT /F2 8.5 Tf '.($photoX + 12).' '.($photoY + $photoH - 16).' Td 1 1 1 rg (FOTO BUKTI KEHADIRAN) Tj ET ';

        if ($image) {
            $scale = min(($photoW - 20) / $image['width'], ($photoH - 44) / $image['height']);
            $width = round($image['width'] * $scale, 2);
            $height = round($image['height'] * $scale, 2);
            $x = round($photoX + ($photoW - $width) / 2, 2);
            $y = round($photoY + (($photoH - 24) - $height) / 2, 2);
            $text .= 'q '.$width.' 0 0 '.$height.' '.$x.' '.$y.' cm /Photo Do Q ';
        } else {
            $text .= 'BT /F1 9 Tf '.($photoX + 65).' '.($photoY + 110).' Td 0.38 0.46 0.54 rg (Tidak ada foto) Tj ET ';
        }

        $text .= $this->pdfFooter($printedAt, $page, $total);

        return '<< /Length '.strlen($text).' >>'."\nstream\n".$text."\nendstream";
    }

    private function pdfReportHeader(string $title, string $printedAt, ?string $printedBy, ?array $logo): string
    {
        $text = "1 1 1 rg 0 0 595 842 re f ";
        
        if ($logo) {
            // Allow larger Kop Surat logo (max 300 width, max 60 height)
            $scale = min(300 / $logo['width'], 60 / $logo['height']);
            $scaledWidth = round($logo['width'] * $scale, 2);
            $scaledHeight = round($logo['height'] * $scale, 2);
            
            // Place logo at top left
            $yPos = 810 - $scaledHeight;
            $text .= 'q '.$scaledWidth.' 0 0 '.$scaledHeight.' 42 '.$yPos.' cm /Logo Do Q ';
        }

        // Tanggal cetak at top right with a nice sub-header
        $text .= 'BT /F2 8 Tf 400 798 Td 0.05 0.16 0.27 rg (INFORMASI DOKUMEN) Tj ET ';
        $text .= 'BT /F1 8 Tf 400 786 Td 0.38 0.46 0.54 rg (Tanggal  : '.$this->pdfEscape($printedAt).') Tj ET ';
        if ($printedBy !== null) $text .= 'BT /F1 8 Tf 400 774 Td 0.38 0.46 0.54 rg (Dicetak   : '.$this->pdfEscape($printedBy).') Tj ET ';

        // Horizontal line separator
        $text .= '0.86 0.90 0.94 RG 1 w 42 735 m 553 735 l S ';

        // Document Title below the line
        $text .= 'BT /F2 16 Tf 42 710 Td 0.05 0.16 0.27 rg (REKAP ABSENSI KARYAWAN) Tj ET ';
        $period = str_replace('Rekap Absensi ', '', $title);
        $text .= 'BT /F1 9 Tf 42 694 Td 0.38 0.46 0.54 rg (Periode laporan: '.$this->pdfEscape($period).') Tj ET ';
        
        return $text;
    }

    private function pdfTable($rows, int $top): string
    {
        $columns = [
            ['No', 42, 20], ['Nama Karyawan', 62, 92], ['Tanggal', 154, 55], ['Hari', 209, 45],
            ['Masuk', 254, 38], ['Pulang', 292, 38], ['Jenis', 330, 48], ['Lokasi', 378, 94], ['Status', 472, 80],
        ];
        $text = '0.05 0.16 0.27 rg 42 '.($top - 24).' 510 24 re f ';
        foreach ($columns as [$label, $x]) $text .= 'BT /F2 7.5 Tf '.($x + 5).' '.($top - 16).' Td 1 1 1 rg ('.$label.') Tj ET ';
        $y = $top - 46;
        foreach ($rows as $index => $item) {
            $background = $index % 2 === 0 ? '1 1 1' : '0.97 0.98 0.99';
            $status = $this->pdfStatus($item);
            $statusColor = $item->status === 'late' ? '0.93 0.54 0.12' : ($item->status === 'absent' ? '0.82 0.18 0.18' : '0.08 0.51 0.32');
            $location = $item->check_in_method === 'field' ? ($item->check_in_address ?: 'Koordinat lapangan') : ($item->workLocation?->name ?? 'Kantor');
            $values = [
                (string) ($index + 1), $this->pdfTruncate($item->employee->name, 19), $item->attendance_date->format('d/m/Y'),
                $this->pdfTruncate($item->attendance_date->translatedFormat('l'), 8), $item->check_in_at?->format('H:i') ?? '-',
                $item->check_out_at?->format('H:i') ?? '-', $item->check_in_method === 'field' ? 'Lapangan' : 'Kantor',
                $this->pdfTruncate($location, 18), $status,
            ];
            $text .= $background.' rg 42 '.($y - 4).' 510 22 re f 0.86 0.90 0.94 RG 0.4 w 42 '.($y - 4).' 510 22 re S ';
            $text .= $statusColor.' rg 476 '.($y - 1).' 68 16 re f ';
            foreach ($columns as $columnIndex => [, $x]) {
                if ($columnIndex === 8) continue;
                $text .= 'BT /F1 7.5 Tf '.($x + 5).' '.($y + 4).' Td 0.05 0.16 0.27 rg ('.$this->pdfEscape($values[$columnIndex]).') Tj ET ';
            }
            $text .= 'BT /F2 7.5 Tf 482 '.($y + 4).' Td 1 1 1 rg ('.$this->pdfEscape($status).') Tj ET ';
            $y -= 22;
        }
        if (count($rows) === 0) $text .= 'BT /F1 9 Tf 214 '.($top - 48).' Td 0.38 0.46 0.54 rg (Tidak ada data absensi pada periode ini.) Tj ET ';
        return $text;
    }

    private function pdfFooter(string $printedAt, int $page, int $total): string
    {
        return '0.80 0.85 0.90 RG 0.5 w 42 58 m 553 58 l S '
            .'BT /F1 7 Tf 42 42 Td 0.34 0.42 0.50 rg (PT Mitra Reka Infrastruktur  |  Dokumen internal) Tj ET '
            .'BT /F1 7 Tf 385 42 Td 0.34 0.42 0.50 rg (Halaman '.$page.' dari '.$total.'  |  '.$this->pdfEscape($printedAt).') Tj ET ';
    }

    private function pdfStatus(Attendance $item): string
    {
        return $item->status === 'late' ? 'Terlambat' : ($item->status === 'absent' ? 'Tidak Hadir' : 'Hadir');
    }

    private function pdfTruncate(string $value, int $length): string
    {
        return mb_strlen($value) > $length ? mb_substr($value, 0, $length - 1).'...' : $value;
    }

    private function pdfImageObject(array $image): string
    {
        return '<< /Type /XObject /Subtype /Image /Width '.$image['width'].' /Height '.$image['height'].' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($image['data']).' >>'."\nstream\n".$image['data']."\nendstream";
    }

    private function pdfSelfie(?string $path): ?array
    {
        return $path ? $this->pdfImage(storage_path('app/public/'.$path)) : null;
    }

    private function pdfImage(string $path): ?array
    {
        if (! is_file($path)) return null;
        if (! function_exists('imagecreatefromstring')) {
            $size = @getimagesize($path);

            if (($size['mime'] ?? null) === 'image/jpeg') {
                return [
                    'data' => (string) file_get_contents($path),
                    'width' => (int) $size[0],
                    'height' => (int) $size[1],
                ];
            }

            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($path));
        if (! $source) return null;
        $width = imagesx($source); $height = imagesy($source); 
        $scale = min(1600 / max($width, 1), 1600 / max($height, 1), 1);
        $target = imagecreatetruecolor((int) round($width * $scale), (int) round($height * $scale));
        
        // Fix transparency by filling with white first
        $white = imagecolorallocate($target, 255, 255, 255);
        imagefilledrectangle($target, 0, 0, imagesx($target), imagesy($target), $white);
        
        // Use highest quality resampling
        imagecopyresampled($target, $source, 0, 0, 0, 0, imagesx($target), imagesy($target), $width, $height);
        
        // Output as maximum quality JPEG
        ob_start(); imagejpeg($target, null, 100); $data = (string) ob_get_clean();
        imagedestroy($source); imagedestroy($target);
        return ['data' => $data, 'width' => (int) round($width * $scale), 'height' => (int) round($height * $scale)];
    }

    private function pdfEscape(string $value): string
    {
        $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $value) ?: $value;
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $encoded);
    }

    private function createQrToken(): AttendanceQrToken
    {
        return AttendanceQrToken::query()->create([
            'token' => 'MR-'.Str::upper(Str::random(10)),
            'is_active' => true,
            'expires_at' => null,
        ]);
    }

    private function qrPng(string $token): string
    {
        $response = Http::timeout(15)->get('https://api.qrserver.com/v1/create-qr-code/', [
            'size' => '1600x1600', 'format' => 'png', 'ecc' => 'M', 'data' => $token,
        ]);
        abort_unless($response->successful() && str_starts_with((string) $response->header('Content-Type'), 'image/png'), 502, 'QR Code tidak dapat dibuat saat ini.');

        return $response->body();
    }

    private function qrPdf(string $png, AttendanceQrToken $token): string
    {
        $image = @imagecreatefromstring($png);
        abort_unless($image, 502, 'QR Code tidak dapat diproses saat ini.');
        $width = imagesx($image); $height = imagesy($image);
        ob_start(); imagejpeg($image, null, 95); $jpeg = (string) ob_get_clean(); imagedestroy($image);
        $location = $this->pdfEscape($token->workLocation?->name ?? 'Kantor');
        $code = $this->pdfEscape($token->token);
        $created = $token->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';
        $content = '0.98 0.99 1 rg 0 0 595 842 re f 0.03 0.11 0.23 rg 0 700 595 142 re f '
            .'BT /F2 24 Tf 42 790 Td 1 1 1 rg (QR CODE ABSENSI KANTOR) Tj ET '
            .'BT /F1 11 Tf 42 766 Td 0.80 0.88 0.96 rg (PT Mitra Reka Infrastruktur) Tj ET '
            .'1 1 1 rg 117 240 360 360 re f q 330 0 0 330 132 255 cm /QR Do Q '
            .'BT /F2 14 Tf 42 205 Td 0.03 0.11 0.23 rg ('.$location.') Tj ET '
            .'BT /F1 11 Tf 42 183 Td 0.31 0.40 0.49 rg (Kode: '.$code.') Tj ET '
            .'BT /F1 10 Tf 42 163 Td 0.31 0.40 0.49 rg (Dibuat: '.$created.') Tj ET '
            .'BT /F1 9 Tf 42 110 Td 0.31 0.40 0.49 rg (Tempelkan QR Code ini di area kantor. QR aktif sampai diganti oleh admin.) Tj ET ';
        $imageObject = '<< /Type /XObject /Subtype /Image /Width '.$width.' /Height '.$height.' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($jpeg).' >>' . "\nstream\n" . $jpeg . "\nendstream";
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> /F2 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> >> /XObject << /QR 5 0 R >> >> /Contents 4 0 R >>',
            4 => '<< /Length '.strlen($content).' >>' . "\nstream\n" . $content . "\nendstream",
            5 => $imageObject,
        ];
        $pdf = "%PDF-1.4\n"; $offsets = [0];
        foreach ($objects as $id => $object) { $offsets[$id] = strlen($pdf); $pdf .= $id." 0 obj\n".$object."\nendobj\n"; }
        $xref = strlen($pdf); $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($id = 1; $id <= 5; $id++) $pdf .= sprintf('%010d 00000 n ', $offsets[$id])."\n";
        return $pdf."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
    }
}
