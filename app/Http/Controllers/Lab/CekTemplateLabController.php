<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CekTemplateLabController extends Controller
{
    public const DEFAULT_KD_PJ = [
        'D91', 'A86', 'IAK', 'R21', 'A11',
        'P03', 'S77', 'B55', 'KAI', 'F03',
    ];

    public function index(Request $request)
    {
        $penjabList = DB::table('penjab')
            ->select('kd_pj', 'png_jawab')
            ->orderBy('png_jawab')
            ->get();

        // Default pakai 10 asuransi sesuai query jika belum ada parameter filter
        if ($request->has('submitted')) {
            $selectedPj = array_values(array_filter((array) $request->input('kd_pj', [])));
        } else {
            $selectedPj = self::DEFAULT_KD_PJ;
        }

        $cari = trim((string) $request->input('cari', ''));
        $kategori = (string) $request->input('kategori', '');
        $kelas = (string) $request->input('kelas', '');
        $statusTemplate = (string) $request->input('status_template', 'ada'); // ada | kosong | semua
        $perPageParam = (string) $request->input('per_page', '200');

        $query = DB::table('jns_perawatan_lab')
            ->leftJoin('penjab', 'jns_perawatan_lab.kd_pj', '=', 'penjab.kd_pj')
            ->where('jns_perawatan_lab.status', '1');

        if ($statusTemplate === 'ada') {
            $query->join('template_laboratorium', 'jns_perawatan_lab.kd_jenis_prw', '=', 'template_laboratorium.kd_jenis_prw');
        } else {
            $query->leftJoin('template_laboratorium', 'jns_perawatan_lab.kd_jenis_prw', '=', 'template_laboratorium.kd_jenis_prw');
            if ($statusTemplate === 'kosong') {
                $query->whereNull('template_laboratorium.id_template');
            }
        }

        $query->select(
            'jns_perawatan_lab.kd_jenis_prw',
            'jns_perawatan_lab.nm_perawatan',
            'jns_perawatan_lab.kd_pj',
            'jns_perawatan_lab.kelas',
            'jns_perawatan_lab.kategori',
            'jns_perawatan_lab.status as status_prw',
            'jns_perawatan_lab.total_byr',
            'penjab.png_jawab as nama_asuransi',
            'template_laboratorium.id_template',
            'template_laboratorium.Pemeriksaan',
            'template_laboratorium.satuan',
            'template_laboratorium.nilai_rujukan_ld',
            'template_laboratorium.nilai_rujukan_la',
            'template_laboratorium.nilai_rujukan_pd',
            'template_laboratorium.nilai_rujukan_pa',
            'template_laboratorium.method',
            'template_laboratorium.biaya_item',
            'template_laboratorium.urut'
        );

        if (!empty($selectedPj)) {
            $query->whereIn('jns_perawatan_lab.kd_pj', $selectedPj);
        }

        if ($kategori !== '') {
            $query->where('jns_perawatan_lab.kategori', $kategori);
        }

        if ($kelas !== '') {
            $query->where('jns_perawatan_lab.kelas', $kelas);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('jns_perawatan_lab.kd_jenis_prw', 'like', "%{$cari}%")
                    ->orWhere('jns_perawatan_lab.nm_perawatan', 'like', "%{$cari}%")
                    ->orWhere('template_laboratorium.Pemeriksaan', 'like', "%{$cari}%")
                    ->orWhere('penjab.png_jawab', 'like', "%{$cari}%");
            });
        }

        $query->orderBy('penjab.png_jawab', 'asc')
            ->orderBy('jns_perawatan_lab.nm_perawatan', 'asc')
            ->orderBy('template_laboratorium.urut', 'asc');

        if ($perPageParam === 'all') {
            $perPage = 'all';
            $allRows = $query->get();
            $rows = new LengthAwarePaginator(
                $allRows,
                $allRows->count(),
                max(1, $allRows->count()),
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $perPage = (int) $perPageParam;
            if (!in_array($perPage, [100, 200, 500, 1000], true)) {
                $perPage = 200;
            }
            $rows = $query->paginate($perPage)->withQueryString();
        }

        // Hitung ringkasan jenis perawatan unik yang tampil di halaman / total
        $totalBaris = $rows->total();

        return view('lab.cek-template-lab', [
            'rows'           => $rows,
            'penjabList'     => $penjabList,
            'selectedPj'     => $selectedPj,
            'cari'           => $cari,
            'kategori'       => $kategori,
            'kelas'          => $kelas,
            'statusTemplate' => $statusTemplate,
            'perPage'        => $perPage,
            'totalBaris'     => $totalBaris,
        ]);
    }

    /**
     * Export Excel (.xlsx) multi-sheet — 1 sheet per Jenis Bayar (nama_asuransi)
     */
    public function exportExcel(Request $request)
    {
        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        if ($request->has('submitted')) {
            $selectedPj = array_values(array_filter((array) $request->input('kd_pj', [])));
        } else {
            $selectedPj = self::DEFAULT_KD_PJ;
        }

        $cari = trim((string) $request->input('cari', ''));
        $kategori = (string) $request->input('kategori', '');
        $kelas = (string) $request->input('kelas', '');
        $statusTemplate = (string) $request->input('status_template', 'ada');

        $query = DB::table('jns_perawatan_lab')
            ->leftJoin('penjab', 'jns_perawatan_lab.kd_pj', '=', 'penjab.kd_pj')
            ->where('jns_perawatan_lab.status', '1');

        if ($statusTemplate === 'ada') {
            $query->join('template_laboratorium', 'jns_perawatan_lab.kd_jenis_prw', '=', 'template_laboratorium.kd_jenis_prw');
        } else {
            $query->leftJoin('template_laboratorium', 'jns_perawatan_lab.kd_jenis_prw', '=', 'template_laboratorium.kd_jenis_prw');
            if ($statusTemplate === 'kosong') {
                $query->whereNull('template_laboratorium.id_template');
            }
        }

        $query->select(
            'jns_perawatan_lab.kd_jenis_prw',
            'jns_perawatan_lab.nm_perawatan',
            'jns_perawatan_lab.kd_pj',
            'jns_perawatan_lab.kelas',
            'jns_perawatan_lab.kategori',
            'jns_perawatan_lab.total_byr',
            'penjab.png_jawab as nama_asuransi',
            'template_laboratorium.id_template',
            'template_laboratorium.Pemeriksaan',
            'template_laboratorium.satuan',
            'template_laboratorium.nilai_rujukan_ld',
            'template_laboratorium.nilai_rujukan_la',
            'template_laboratorium.nilai_rujukan_pd',
            'template_laboratorium.nilai_rujukan_pa',
            'template_laboratorium.method',
            'template_laboratorium.biaya_item',
            'template_laboratorium.urut'
        );

        if (!empty($selectedPj)) {
            $query->whereIn('jns_perawatan_lab.kd_pj', $selectedPj);
        }
        if ($kategori !== '') {
            $query->where('jns_perawatan_lab.kategori', $kategori);
        }
        if ($kelas !== '') {
            $query->where('jns_perawatan_lab.kelas', $kelas);
        }
        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('jns_perawatan_lab.kd_jenis_prw', 'like', "%{$cari}%")
                    ->orWhere('jns_perawatan_lab.nm_perawatan', 'like', "%{$cari}%")
                    ->orWhere('template_laboratorium.Pemeriksaan', 'like', "%{$cari}%")
                    ->orWhere('penjab.png_jawab', 'like', "%{$cari}%");
            });
        }

        $allRows = $query->orderBy('penjab.png_jawab', 'asc')
            ->orderBy('jns_perawatan_lab.nm_perawatan', 'asc')
            ->orderBy('template_laboratorium.urut', 'asc')
            ->get();

        // Kelompokkan per Jenis Bayar (kd_pj + nama_asuransi)
        $grouped = $allRows->groupBy(function ($r) {
            return trim((string) ($r->nama_asuransi ?: $r->kd_pj ?: 'Tanpa Penjamin'));
        });

        if ($grouped->isEmpty()) {
            $grouped = collect(['Kosong' => collect()]);
        }

        $headers = [
            'No', 'Kode PJ', 'Nama Asuransi', 'Kode Jenis', 'Nama Perawatan Lab',
            'Kategori', 'Urut', 'ID Template',
            'Pemeriksaan (Template)', 'Satuan', 'Rujukan LD', 'Rujukan LA',
            'Rujukan PD', 'Rujukan PA',
        ];

        $sheets = [];
        $usedNames = [];
        foreach ($grouped as $sheetRawName => $items) {
            // Excel sheet name rules: max 31 chars, no \ / ? * [ ] :
            $cleanName = preg_replace('/[\\\\\\/\\?\\*\\[\\]\\:]/', ' ', $sheetRawName);
            $cleanName = trim(preg_replace('/\s+/', ' ', $cleanName)) ?: 'Sheet';
            $baseName = mb_substr($cleanName, 0, 31);
            $finalName = $baseName;
            $suffix = 2;
            while (in_array(mb_strtolower($finalName), $usedNames, true)) {
                $sfx = ' ' . $suffix++;
                $finalName = mb_substr($baseName, 0, 31 - mb_strlen($sfx)) . $sfx;
            }
            $usedNames[] = mb_strtolower($finalName);

            $sheetRows = [$headers];
            $no = 0;
            $prevKdJenis = null;
            foreach ($items as $r) {
                $isFirstOfGroup = ($r->kd_jenis_prw !== $prevKdJenis);
                if ($isFirstOfGroup) {
                    $no++;
                    $prevKdJenis = $r->kd_jenis_prw;
                }
                $sheetRows[] = [
                    $isFirstOfGroup ? $no : '',
                    $isFirstOfGroup ? (string) ($r->kd_pj ?? '') : '',
                    $isFirstOfGroup ? (string) ($r->nama_asuransi ?? '') : '',
                    $isFirstOfGroup ? (string) ($r->kd_jenis_prw ?? '') : '',
                    $isFirstOfGroup ? (string) ($r->nm_perawatan ?? '') : '',
                    $isFirstOfGroup ? (string) ($r->kategori ?? '') : '',
                    $r->urut !== null ? (int) $r->urut : '',
                    $r->id_template !== null ? (int) $r->id_template : '',
                    (string) ($r->Pemeriksaan ?? ''),
                    (string) ($r->satuan ?? ''),
                    (string) ($r->nilai_rujukan_ld ?? ''),
                    (string) ($r->nilai_rujukan_la ?? ''),
                    (string) ($r->nilai_rujukan_pd ?? ''),
                    (string) ($r->nilai_rujukan_pa ?? ''),
                ];
            }
            $sheets[] = ['name' => $finalName, 'rows' => $sheetRows];
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'tmpl_lab_') . '.xlsx';
        $this->buildSimpleXlsx($tmpFile, $sheets);

        $fileName = 'Template_Lab_Per_Jenis_Bayar_' . date('Ymd_His') . '.xlsx';
        return response()->download($tmpFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Generator .xlsx multi-sheet native (ZipArchive, kompatibel penuh PHP 8 & Excel)
     */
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

            foreach ($sheet['rows'] as $rIdx => $row) {
                $rowNum = $rIdx + 1;
                $xml .= '<row r="' . $rowNum . '">';
                foreach ($row as $cIdx => $val) {
                    $col = $this->colLetter($cIdx);
                    $ref = $col . $rowNum;
                    $style = $rIdx === 0 ? ' s="1"' : '';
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

    private function colLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }
        return $letter;
    }
}
