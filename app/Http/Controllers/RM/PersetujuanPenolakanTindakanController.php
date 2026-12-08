<?php

namespace App\Http\Controllers\RM;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PersetujuanPenolakanTindakanController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function index(Request $request)
    {
        $tgl1 = $request->input('tgl1', date('Y-m-d'));
        $tgl2 = $request->input('tgl2', date('Y-m-d'));
        $cariNomor = $request->input('cariNomor');
        $cariTindakan = $request->input('cariTindakan');
        $kdPenjamin = $request->input('kdPenjamin') ? array_filter(explode(',', $request->input('kdPenjamin'))) : [];
        $kdPoli = $request->input('kd_poli');
        $statusLanjut = $request->input('status_lanjut', 'Ralan');
        if (!in_array($statusLanjut, ['Ralan', 'Ranap'], true)) {
            $statusLanjut = 'Ralan';
        }
        $jenisTanggal = $request->input('jenis_tanggal', 'tgl_masuk');
        if ($statusLanjut !== 'Ranap' || !in_array($jenisTanggal, ['tgl_masuk', 'tgl_pulang'], true)) {
            $jenisTanggal = 'tgl_masuk';
        }
        $statusBuat = $request->input('status_buat');
        $pernyataan = $request->input('pernyataan');

        $penjab = $this->cacheService->getPenjab();

        // Cache metadata & master agar tidak query INFORMATION_SCHEMA / master setiap request
        $poliklinikList = Cache::remember('ppt.poliklinik_list', 3600, function () {
            return DB::table('poliklinik')
                ->select('kd_poli', 'nm_poli')
                ->orderBy('nm_poli')
                ->get();
        });

        $schemaInfo = Cache::remember('ppt.schema_info', 3600, function () {
            $pptColumns = Schema::getColumnListing('persetujuan_penolakan_tindakan');
            return [
                'hasTanggal' => in_array('tanggal', $pptColumns, true),
                'hasNoPernyataan' => in_array('no_pernyataan', $pptColumns, true),
                'hasPernyataan' => in_array('pernyataan', $pptColumns, true),
                'hasKdDokter' => in_array('kd_dokter', $pptColumns, true),
                'hasPenerima' => in_array('penerima_informasi', $pptColumns, true),
                'hasFisioKunjungan' => Schema::hasTable('fisioterapi_kunjungan'),
            ];
        });

        $hasTanggal = $schemaInfo['hasTanggal'];
        $hasNoPernyataan = $schemaInfo['hasNoPernyataan'];
        $hasPernyataan = $schemaInfo['hasPernyataan'];
        $hasKdDokter = $schemaInfo['hasKdDokter'];
        $hasPenerima = $schemaInfo['hasPenerima'];
        $hasFisioKunjungan = $schemaInfo['hasFisioKunjungan'];

        // Pre-fetch kode tindakan yang dikecualikan (cached 1 jam) agar EXISTS tidak perlu JOIN + NOT LIKE
        $excludedCodes = Cache::remember('ppt.excluded_tindakan_codes_v1', 3600, function () {
            $patterns = [
                '%Jasa Periksa Dokter Spesialis%',
                '%Jasa Periksa Dokter Sub Spesialis%',
                '%Jasa Periksa Dokter Umum%',
            ];

            $ralanCodes = DB::table('jns_perawatan')
                ->where(function ($q) use ($patterns) {
                    foreach ($patterns as $p) {
                        $q->orWhere('nm_perawatan', 'like', $p);
                    }
                })
                ->pluck('kd_jenis_prw')
                ->all();

            $ranapCodes = DB::table('jns_perawatan_inap')
                ->where(function ($q) use ($patterns) {
                    foreach ($patterns as $p) {
                        $q->orWhere('nm_perawatan', 'like', $p);
                    }
                })
                ->pluck('kd_jenis_prw')
                ->all();

            return [
                'ralan' => $ralanCodes,
                'ranap' => $ranapCodes,
            ];
        });

        // Base dari reg_periksa + filter status_lanjut langsung (Ralan atau Ranap) agar jauh lebih cepat
        $baseQuery = DB::table('reg_periksa')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->leftJoin('persetujuan_penolakan_tindakan', 'reg_periksa.no_rawat', '=', 'persetujuan_penolakan_tindakan.no_rawat')
            ->leftJoin('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('poliklinik', 'reg_periksa.kd_poli', '=', 'poliklinik.kd_poli')
            ->leftJoin('dokter as dokter_reg', 'reg_periksa.kd_dokter', '=', 'dokter_reg.kd_dokter');

        if ($hasKdDokter) {
            $baseQuery->leftJoin('dokter as dokter_ppt', 'persetujuan_penolakan_tindakan.kd_dokter', '=', 'dokter_ppt.kd_dokter');
        }

        $baseQuery
            ->where('reg_periksa.stts', '!=', 'Batal')
            ->where('reg_periksa.status_lanjut', $statusLanjut);

        if ($statusLanjut === 'Ranap' && $jenisTanggal === 'tgl_pulang') {
            $baseQuery->whereExists(function ($ki) use ($tgl1, $tgl2) {
                $ki->select(DB::raw(1))
                    ->from('kamar_inap')
                    ->whereColumn('kamar_inap.no_rawat', 'reg_periksa.no_rawat')
                    ->where('kamar_inap.tgl_keluar', '!=', '0000-00-00')
                    ->whereBetween('kamar_inap.tgl_keluar', [$tgl1, $tgl2]);
            });
        } elseif ($statusLanjut === 'Ranap') {
            $baseQuery->whereExists(function ($ki) use ($tgl1, $tgl2) {
                $ki->select(DB::raw(1))
                    ->from('kamar_inap')
                    ->whereColumn('kamar_inap.no_rawat', 'reg_periksa.no_rawat')
                    ->whereBetween('kamar_inap.tgl_masuk', [$tgl1, $tgl2]);
            });
        } else {
            $baseQuery->whereBetween('reg_periksa.tgl_registrasi', [$tgl1, $tgl2]);
        }

        // Hanya cek 3 tabel tindakan sesuai status_lanjut (Ralan -> rawat_jl_*, Ranap -> rawat_inap_*)
        $isRanap = $statusLanjut === 'Ranap';
        $tindTables = $isRanap
            ? ['rawat_inap_dr', 'rawat_inap_pr', 'rawat_inap_drpr']
            : ['rawat_jl_dr', 'rawat_jl_pr', 'rawat_jl_drpr'];
        $jnsTable = $isRanap ? 'jns_perawatan_inap' : 'jns_perawatan';
        $excludedForMode = $isRanap ? $excludedCodes['ranap'] : $excludedCodes['ralan'];

        $baseQuery->where(function ($tind) use ($cariTindakan, $tindTables, $jnsTable, $excludedForMode) {
            if (empty($cariTindakan)) {
                $tind->whereNotNull('persetujuan_penolakan_tindakan.no_rawat');
                foreach ($tindTables as $tbl) {
                    $tind->orWhereExists(function ($s) use ($tbl, $excludedForMode) {
                        $s->select(DB::raw(1))
                            ->from($tbl)
                            ->whereColumn("{$tbl}.no_rawat", 'reg_periksa.no_rawat');
                        if (!empty($excludedForMode)) {
                            $s->whereNotIn("{$tbl}.kd_jenis_prw", $excludedForMode);
                        }
                    });
                }
            } else {
                $kw = "%{$cariTindakan}%";
                $tind->where('persetujuan_penolakan_tindakan.tindakan', 'like', $kw);
                foreach ($tindTables as $tbl) {
                    $tind->orWhereExists(function ($s) use ($tbl, $jnsTable, $kw) {
                        $s->select(DB::raw(1))
                            ->from("{$tbl} as t")
                            ->join("{$jnsTable} as jp", 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    });
                }
            }
        });

        // Syarat khusus Poliklinik Rehabilitasi Medik (hanya perlu dicek saat Ralan)
        if (!$isRanap && $hasFisioKunjungan) {
            $baseQuery->where(function ($q) {
                $q->where(function ($poli) {
                    $poli->where(function ($nm) {
                        $nm->whereNull('poliklinik.nm_poli')
                            ->orWhere('poliklinik.nm_poli', 'not like', '%Rehabilitasi Medik%');
                    })->whereNotIn('reg_periksa.kd_poli', ['FIS', 'FISI']);
                })->orWhereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('fisioterapi_kunjungan as fk')
                        ->whereColumn('fk.no_rkm_medis', 'reg_periksa.no_rkm_medis')
                        ->where('fk.kunjungan', 1)
                        ->where(function ($match) {
                            $match->whereRaw('DATE(fk.tanggal) = reg_periksa.tgl_registrasi')
                                ->orWhere(function ($fallback) {
                                    $fallback->whereNull('fk.tanggal')
                                        ->whereColumn('fk.no_rawat', 'reg_periksa.no_rawat');
                                });
                        });
                });
            });
        }

        if (!empty($kdPenjamin)) {
            $baseQuery->whereIn('reg_periksa.kd_pj', $kdPenjamin);
        }

        if (!empty($kdPoli)) {
            $baseQuery->where('reg_periksa.kd_poli', $kdPoli);
        }

        if ($hasPernyataan && !empty($pernyataan)) {
            $baseQuery->where('persetujuan_penolakan_tindakan.pernyataan', $pernyataan);
        }

        if (!empty($cariNomor)) {
            $baseQuery->where(function ($q) use ($cariNomor, $hasNoPernyataan, $hasKdDokter, $hasPenerima) {
                $q->where('reg_periksa.no_rawat', 'like', "{$cariNomor}%")
                    ->orWhere('reg_periksa.no_rkm_medis', 'like', "{$cariNomor}%")
                    ->orWhere('pasien.nm_pasien', 'like', "%{$cariNomor}%")
                    ->orWhere('poliklinik.nm_poli', 'like', "%{$cariNomor}%")
                    ->orWhere('dokter_reg.nm_dokter', 'like', "%{$cariNomor}%")
                    ->orWhere('persetujuan_penolakan_tindakan.diagnosa', 'like', "%{$cariNomor}%")
                    ->orWhere('persetujuan_penolakan_tindakan.tindakan', 'like', "%{$cariNomor}%")
                    ->orWhere('persetujuan_penolakan_tindakan.indikasi_tindakan', 'like', "%{$cariNomor}%")
                    ->orWhere('persetujuan_penolakan_tindakan.tata_cara', 'like', "%{$cariNomor}%")
                    ->orWhere('persetujuan_penolakan_tindakan.tujuan', 'like', "%{$cariNomor}%");

                if ($hasNoPernyataan) {
                    $q->orWhere('persetujuan_penolakan_tindakan.no_pernyataan', 'like', "%{$cariNomor}%");
                }
                if ($hasKdDokter) {
                    $q->orWhere('dokter_ppt.nm_dokter', 'like', "%{$cariNomor}%");
                }
                if ($hasPenerima) {
                    $q->orWhere('persetujuan_penolakan_tindakan.penerima_informasi', 'like', "%{$cariNomor}%");
                }
            });
        }

        // 1 query ringkasan saja (sekaligus dipakai sebagai total pagination agar tidak double COUNT)
        $summaryBuat = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total_scope,
                SUM(CASE WHEN persetujuan_penolakan_tindakan.no_rawat IS NOT NULL THEN 1 ELSE 0 END) as total_sudah,
                SUM(CASE WHEN persetujuan_penolakan_tindakan.no_rawat IS NULL THEN 1 ELSE 0 END) as total_belum
            ")
            ->first();

        $totalScope = (int) ($summaryBuat->total_scope ?? 0);
        $totalSudah = (int) ($summaryBuat->total_sudah ?? 0);
        $totalBelum = (int) ($summaryBuat->total_belum ?? 0);

        $selects = [
            'reg_periksa.no_rawat',
            'pasien.no_rkm_medis',
            'pasien.nm_pasien',
            'reg_periksa.tgl_registrasi',
            'reg_periksa.jam_reg',
            'reg_periksa.status_lanjut',
            'penjab.png_jawab',
            'poliklinik.nm_poli',
            $isRanap
                ? DB::raw("(
                    SELECT b.nm_bangsal
                    FROM kamar_inap ki
                    JOIN kamar k ON ki.kd_kamar = k.kd_kamar
                    JOIN bangsal b ON k.kd_bangsal = b.kd_bangsal
                    WHERE ki.no_rawat = reg_periksa.no_rawat
                    ORDER BY ki.tgl_masuk DESC, ki.jam_masuk DESC
                    LIMIT 1
                ) as nm_bangsal")
                : DB::raw("NULL as nm_bangsal"),
            $hasKdDokter
                ? DB::raw('COALESCE(dokter_ppt.nm_dokter, dokter_reg.nm_dokter) as nm_dokter')
                : 'dokter_reg.nm_dokter',
            DB::raw('CASE WHEN persetujuan_penolakan_tindakan.no_rawat IS NOT NULL THEN 1 ELSE 0 END as sudah_buat'),
            'persetujuan_penolakan_tindakan.diagnosa',
            'persetujuan_penolakan_tindakan.diagnosa_konfirmasi',
            'persetujuan_penolakan_tindakan.tindakan',
            'persetujuan_penolakan_tindakan.tindakan_konfirmasi',
            'persetujuan_penolakan_tindakan.indikasi_tindakan',
            'persetujuan_penolakan_tindakan.indikasi_tindakan_konfirmasi',
            'persetujuan_penolakan_tindakan.tata_cara',
            'persetujuan_penolakan_tindakan.tata_cara_konfirmasi',
            'persetujuan_penolakan_tindakan.tujuan',
            'persetujuan_penolakan_tindakan.tujuan_konfirmasi',
        ];

        $selects[] = $hasTanggal
            ? 'persetujuan_penolakan_tindakan.tanggal as tgl_pernyataan'
            : 'reg_periksa.tgl_registrasi as tgl_pernyataan';

        if ($hasNoPernyataan) {
            $selects[] = 'persetujuan_penolakan_tindakan.no_pernyataan';
        }
        if ($hasPernyataan) {
            $selects[] = 'persetujuan_penolakan_tindakan.pernyataan';
        }
        if ($hasPenerima) {
            $selects[] = 'persetujuan_penolakan_tindakan.penerima_informasi';
        }

        $query = (clone $baseQuery)->select($selects);

        if ($statusBuat === 'sudah') {
            $query->whereNotNull('persetujuan_penolakan_tindakan.no_rawat');
            $paginatorTotal = $totalSudah;
        } elseif ($statusBuat === 'belum') {
            $query->whereNull('persetujuan_penolakan_tindakan.no_rawat');
            $paginatorTotal = $totalBelum;
        } else {
            $paginatorTotal = $totalScope;
        }

        $perPage = 50;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $items = $query
            ->orderBy('reg_periksa.tgl_registrasi', 'desc')
            ->orderBy('reg_periksa.jam_reg', 'desc')
            ->forPage($currentPage, $perPage)
            ->get();

        $results = new LengthAwarePaginator(
            $items,
            $paginatorTotal,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Batch load daftar tindakan hanya dari 3 tabel sesuai status_lanjut
        $noRawatList = $items->pluck('no_rawat')->unique()->values()->all();
        $tindakanMap = [];
        $kamarInapMap = [];

        if (!empty($noRawatList)) {
            $unionQuery = null;
            foreach ($tindTables as $tbl) {
                $q = DB::table("{$tbl} as t")
                    ->join("{$jnsTable} as jp", 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                    ->whereIn('t.no_rawat', $noRawatList)
                    ->select('t.no_rawat', 'jp.nm_perawatan');

                $unionQuery = $unionQuery ? $unionQuery->unionAll($q) : $q;
            }

            foreach ($unionQuery->get() as $row) {
                $tindakanMap[$row->no_rawat][$row->nm_perawatan] = ($tindakanMap[$row->no_rawat][$row->nm_perawatan] ?? 0) + 1;
            }

            // Batch load tanggal masuk & tanggal pulang untuk Rawat Inap
            if ($isRanap) {
                $kamarRows = DB::table('kamar_inap')
                    ->whereIn('no_rawat', $noRawatList)
                    ->select(
                        'no_rawat',
                        DB::raw('MIN(tgl_masuk) as tgl_masuk'),
                        DB::raw("MAX(CASE WHEN tgl_keluar IS NOT NULL AND tgl_keluar != '0000-00-00' THEN tgl_keluar ELSE NULL END) as tgl_keluar"),
                        DB::raw("SUM(CASE WHEN tgl_keluar IS NULL OR tgl_keluar = '0000-00-00' THEN 1 ELSE 0 END) as masih_dirawat")
                    )
                    ->groupBy('no_rawat')
                    ->get();

                foreach ($kamarRows as $kr) {
                    $masihDirawat = (int) $kr->masih_dirawat > 0;
                    $kamarInapMap[$kr->no_rawat] = [
                        'tgl_masuk' => $kr->tgl_masuk,
                        'tgl_keluar' => $masihDirawat ? null : $kr->tgl_keluar,
                        'masih_dirawat' => $masihDirawat,
                    ];
                }
            }
        }

        return view('rm.persetujuan-penolakan-tindakan', [
            'results' => $results,
            'tindakanMap' => $tindakanMap,
            'kamarInapMap' => $kamarInapMap,
            'penjab' => $penjab,
            'poliklinikList' => $poliklinikList,
            'tgl1' => $tgl1,
            'tgl2' => $tgl2,
            'cariNomor' => $cariNomor,
            'cariTindakan' => $cariTindakan,
            'kdPenjamin' => $request->input('kdPenjamin', ''),
            'kdPoli' => $kdPoli,
            'statusLanjut' => $statusLanjut,
            'jenisTanggal' => $jenisTanggal,
            'statusBuat' => $statusBuat,
            'pernyataan' => $pernyataan,
            'hasPernyataan' => $hasPernyataan,
            'hasNoPernyataan' => $hasNoPernyataan,
            'hasPenerima' => $hasPenerima,
            'totalScope' => $totalScope,
            'totalSudah' => $totalSudah,
            'totalBelum' => $totalBelum,
        ]);
    }
}
