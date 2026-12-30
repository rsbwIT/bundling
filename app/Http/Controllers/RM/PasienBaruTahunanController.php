<?php

namespace App\Http\Controllers\RM;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PasienBaruTahunanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildData($request);
        return view('rm.pasien-baru-tahunan', $data);
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildData($request);

        $headers = [
            'No',
            'Bulan',
            'Laki-Laki',
            'Perempuan',
            'Rawat Jalan (RJ)',
            'Rawat Inap (RI)',
            'Total Pasien Baru',
            'Persentase (%)',
        ];

        $sheetRows = [$headers];
        $grandTotal = $data['grandTotal'];
        foreach ($data['bulanan'] as $b) {
            $pct = $grandTotal > 0 ? round(($b['total'] / $grandTotal) * 100, 1) : 0;
            $sheetRows[] = [
                $b['no'],
                $b['nama'],
                $b['laki'],
                $b['perempuan'],
                $b['ralan'],
                $b['ranap'],
                $b['total'],
                $pct,
            ];
        }
        $sheetRows[] = [
            '',
            'TOTAL',
            $data['grandLaki'],
            $data['grandPerempuan'],
            $data['grandRalan'],
            $data['grandRanap'],
            $data['grandTotal'],
            100,
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'pasien_baru_') . '.xlsx';
        $this->buildSimpleXlsx($tmpFile, [
            ['name' => 'Pasien Baru Per Bulan', 'rows' => $sheetRows],
        ]);

        $fileName = 'Rekap_Pasien_Baru_' . $data['tgl1'] . '_sd_' . $data['tgl2'] . '.xlsx';
        return response()->download($tmpFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function buildData(Request $request): array
    {
        $defaultTgl1 = date('Y-01-01');
        $defaultTgl2 = date('Y-12-31');

        $tgl1 = $request->input('tgl1') ?: $defaultTgl1;
        $tgl2 = $request->input('tgl2') ?: $defaultTgl2;

        try {
            $start = Carbon::parse($tgl1)->startOfDay();
            $end = Carbon::parse($tgl2)->endOfDay();
        } catch (\Throwable $e) {
            $start = Carbon::parse($defaultTgl1)->startOfDay();
            $end = Carbon::parse($defaultTgl2)->endOfDay();
        }

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $tgl1 = $start->format('Y-m-d');
        $tgl2 = $end->format('Y-m-d');

        $sumber = $request->input('sumber', 'pasien');
        if (!in_array($sumber, ['pasien', 'reg_periksa'], true)) {
            $sumber = 'pasien';
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        if ($sumber === 'reg_periksa') {
            $raw = DB::table('reg_periksa')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->whereBetween('reg_periksa.tgl_registrasi', [$tgl1, $tgl2])
                ->where('reg_periksa.stts_daftar', 'Baru')
                ->where('reg_periksa.stts', '!=', 'Batal')
                ->select(
                    DB::raw("DATE_FORMAT(reg_periksa.tgl_registrasi, '%Y-%m') as ym"),
                    DB::raw("SUM(CASE WHEN pasien.jk = 'L' THEN 1 ELSE 0 END) as laki"),
                    DB::raw("SUM(CASE WHEN pasien.jk = 'P' THEN 1 ELSE 0 END) as perempuan"),
                    DB::raw("SUM(CASE WHEN reg_periksa.status_lanjut = 'Ralan' THEN 1 ELSE 0 END) as ralan"),
                    DB::raw("SUM(CASE WHEN reg_periksa.status_lanjut = 'Ranap' THEN 1 ELSE 0 END) as ranap"),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(DB::raw("DATE_FORMAT(reg_periksa.tgl_registrasi, '%Y-%m')"))
                ->get()
                ->keyBy('ym');
        } else {
            // Master pasien.tgl_daftar + status RJ/RI dari kunjungan pertamanya di reg_periksa
            $firstRegSub = DB::table('reg_periksa')
                ->select('no_rkm_medis', DB::raw("MAX(CASE WHEN status_lanjut = 'Ranap' THEN 1 ELSE 0 END) as is_ranap"))
                ->whereBetween('tgl_registrasi', [$tgl1, $tgl2])
                ->where('stts', '!=', 'Batal')
                ->groupBy('no_rkm_medis');

            $raw = DB::table('pasien')
                ->leftJoinSub($firstRegSub, 'fr', function ($join) {
                    $join->on('pasien.no_rkm_medis', '=', 'fr.no_rkm_medis');
                })
                ->whereBetween('pasien.tgl_daftar', [$tgl1, $tgl2])
                ->select(
                    DB::raw("DATE_FORMAT(pasien.tgl_daftar, '%Y-%m') as ym"),
                    DB::raw("SUM(CASE WHEN pasien.jk = 'L' THEN 1 ELSE 0 END) as laki"),
                    DB::raw("SUM(CASE WHEN pasien.jk = 'P' THEN 1 ELSE 0 END) as perempuan"),
                    DB::raw("SUM(CASE WHEN IFNULL(fr.is_ranap, 0) = 0 THEN 1 ELSE 0 END) as ralan"),
                    DB::raw("SUM(CASE WHEN IFNULL(fr.is_ranap, 0) = 1 THEN 1 ELSE 0 END) as ranap"),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(DB::raw("DATE_FORMAT(pasien.tgl_daftar, '%Y-%m')"))
                ->get()
                ->keyBy('ym');
        }

        $bulanan = [];
        $grandTotal = 0;
        $grandLaki = 0;
        $grandPerempuan = 0;
        $grandRalan = 0;
        $grandRanap = 0;
        $bulanTertinggi = ['nama' => '-', 'total' => 0];
        $bulanAktif = 0;

        $cursor = $start->copy()->startOfMonth();
        $endMonth = $end->copy()->startOfMonth();
        $no = 1;
        while ($cursor->lte($endMonth)) {
            $ym = $cursor->format('Y-m');
            $m = (int) $cursor->format('n');
            $y = $cursor->format('Y');
            $label = ($namaBulan[$m] ?? $m) . ' ' . $y;

            $row = $raw->get($ym);
            $laki = $row ? (int) $row->laki : 0;
            $perempuan = $row ? (int) $row->perempuan : 0;
            $ralan = $row ? (int) $row->ralan : 0;
            $ranap = $row ? (int) $row->ranap : 0;
            $total = $row ? (int) $row->total : 0;

            $bulanan[] = [
                'no'        => $no++,
                'ym'        => $ym,
                'nama'      => $label,
                'laki'      => $laki,
                'perempuan' => $perempuan,
                'ralan'     => $ralan,
                'ranap'     => $ranap,
                'total'     => $total,
            ];

            $grandTotal += $total;
            $grandLaki += $laki;
            $grandPerempuan += $perempuan;
            $grandRalan += $ralan;
            $grandRanap += $ranap;

            if ($total > 0) {
                $bulanAktif++;
            }
            if ($total > $bulanTertinggi['total']) {
                $bulanTertinggi = ['nama' => $label, 'total' => $total];
            }

            $cursor->addMonth();
        }

        $rataRata = $bulanAktif > 0 ? round($grandTotal / $bulanAktif, 1) : 0;

        return [
            'tgl1'           => $tgl1,
            'tgl2'           => $tgl2,
            'sumber'         => $sumber,
            'bulanan'        => $bulanan,
            'grandTotal'     => $grandTotal,
            'grandLaki'      => $grandLaki,
            'grandPerempuan' => $grandPerempuan,
            'grandRalan'     => $grandRalan,
            'grandRanap'     => $grandRanap,
            'bulanTertinggi' => $bulanTertinggi,
            'rataRata'       => $rataRata,
        ];
    }

    private function buildSimpleXlsx(string $path, array $sheets): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $esc = fn($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $contentTypesOverrides = '';
        $workbookSheets = '';
        $workbookRels = '';

        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $rId = 'rId' . $sheetNum;
            $contentTypesOverrides .= '<Override PartName="/xl/worksheets/sheet' . $sheetNum . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheets .= '<sheet name="' . $esc($sheet['name']) . '" sheetId="' . $sheetNum . '" r:id="' . $rId . '"/>';
            $workbookRels .= '<Relationship Id="' . $rId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetNum . '.xml"/>';

            $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

            $lastRowIdx = count($sheet['rows']) - 1;
            foreach ($sheet['rows'] as $rIdx => $row) {
                $rowNum = $rIdx + 1;
                $xml .= '<row r="' . $rowNum . '">';
                foreach ($row as $cIdx => $val) {
                    $col = chr(65 + $cIdx);
                    $ref = $col . $rowNum;
                    $style = ($rIdx === 0 || $rIdx === $lastRowIdx) ? ' s="1"' : '';
                    if ($rIdx > 0 && (is_int($val) || is_float($val))) {
                        $xml .= '<c r="' . $ref . '"' . $style . '><v>' . $val . '</v></c>';
                    } else {
                        $xml .= '<c r="' . $ref . '" t="inlineStr"' . $style . '><is><t>' . $esc($val) . '</t></is></c>';
                    }
                }
                $xml .= '</row>';
            }

            $xml .= '</sheetData></worksheet>';
            $zip->addFromString('xl/worksheets/sheet' . $sheetNum . '.xml', $xml);
        }

        $stylesId = 'rId' . (count($sheets) + 1);
        $workbookRels .= '<Relationship Id="' . $stylesId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $contentTypesOverrides
            . '</Types>'
        );
        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>'
        );
        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $workbookSheets . '</sheets>'
            . '</workbook>'
        );
        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $workbookRels
            . '</Relationships>'
        );
        $zip->addFromString('xl/styles.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE2E8F0"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            . '</styleSheet>'
        );
        $zip->close();
    }
}
