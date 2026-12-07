<?php

namespace App\Http\Controllers\RM;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\Request;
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
        $statusLanjut = $request->input('status_lanjut');
        $statusBuat = $request->input('status_buat');
        $pernyataan = $request->input('pernyataan');

        $penjab = $this->cacheService->getPenjab();
        $poliklinikList = DB::table('poliklinik')
            ->select('kd_poli', 'nm_poli')
            ->orderBy('nm_poli')
            ->get();

        // Cek kolom opsional di persetujuan_penolakan_tindakan agar kompatibel lintas versi Khanza
        $pptColumns = Schema::getColumnListing('persetujuan_penolakan_tindakan');
        $hasTanggal = in_array('tanggal', $pptColumns, true);
        $hasNoPernyataan = in_array('no_pernyataan', $pptColumns, true);
        $hasPernyataan = in_array('pernyataan', $pptColumns, true);
        $hasKdDokter = in_array('kd_dokter', $pptColumns, true);
        $hasPenerima = in_array('penerima_informasi', $pptColumns, true);

        // Base dari reg_periksa + LEFT JOIN persetujuan_penolakan_tindakan agar yang BELUM buat juga tampil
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
            ->whereBetween('reg_periksa.tgl_registrasi', [$tgl1, $tgl2])
            ->where('reg_periksa.stts', '!=', 'Batal');

        // Wajib memiliki tindakan (jns_perawatan / jns_perawatan_inap) atau sudah ada record persetujuan/penolakan
        $baseQuery->where(function ($tind) use ($cariTindakan) {
            if (empty($cariTindakan)) {
                $tind->whereNotNull('persetujuan_penolakan_tindakan.no_rawat')
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_jl_dr')->whereColumn('rawat_jl_dr.no_rawat', 'reg_periksa.no_rawat');
                    })
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_jl_pr')->whereColumn('rawat_jl_pr.no_rawat', 'reg_periksa.no_rawat');
                    })
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_jl_drpr')->whereColumn('rawat_jl_drpr.no_rawat', 'reg_periksa.no_rawat');
                    })
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_inap_dr')->whereColumn('rawat_inap_dr.no_rawat', 'reg_periksa.no_rawat');
                    })
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_inap_pr')->whereColumn('rawat_inap_pr.no_rawat', 'reg_periksa.no_rawat');
                    })
                    ->orWhereExists(function ($s) {
                        $s->select(DB::raw(1))->from('rawat_inap_drpr')->whereColumn('rawat_inap_drpr.no_rawat', 'reg_periksa.no_rawat');
                    });
            } else {
                $kw = "%{$cariTindakan}%";
                $tind->where('persetujuan_penolakan_tindakan.tindakan', 'like', $kw)
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_jl_dr as t')
                            ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    })
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_jl_pr as t')
                            ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    })
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_jl_drpr as t')
                            ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    })
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_inap_dr as t')
                            ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    })
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_inap_pr as t')
                            ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    })
                    ->orWhereExists(function ($s) use ($kw) {
                        $s->select(DB::raw(1))
                            ->from('rawat_inap_drpr as t')
                            ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                            ->whereColumn('t.no_rawat', 'reg_periksa.no_rawat')
                            ->where('jp.nm_perawatan', 'like', $kw);
                    });
            }
        });

        // Syarat khusus Poliklinik Rehabilitasi Medik (Ralan): hanya ambil kunjungan pertama yang ketemu dokter (fisioterapi_kunjungan.kunjungan = 1)
        if (Schema::hasTable('fisioterapi_kunjungan')) {
            $baseQuery->where(function ($q) {
                $q->where(function ($nonRehab) {
                    $nonRehab->where('reg_periksa.status_lanjut', 'Ranap')
                        ->orWhere(function ($poli) {
                            $poli->where(function ($nm) {
                                $nm->whereNull('poliklinik.nm_poli')
                                    ->orWhere('poliklinik.nm_poli', 'not like', '%Rehabilitasi Medik%');
                            })->whereNotIn('reg_periksa.kd_poli', ['FIS', 'FISI']);
                        });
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

        // Ringkasan Total, Ralan, Ranap
        $summaryRawat = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN reg_periksa.status_lanjut = 'Ralan' THEN 1 ELSE 0 END) as total_ralan,
                SUM(CASE WHEN reg_periksa.status_lanjut = 'Ranap' THEN 1 ELSE 0 END) as total_ranap
            ")
            ->first();

        // Ringkasan Sudah Buat vs Belum Buat (mengikuti filter status_lanjut jika dipilih)
        $summaryBuat = (clone $baseQuery)
            ->when(!empty($statusLanjut), fn($q) => $q->where('reg_periksa.status_lanjut', $statusLanjut))
            ->selectRaw("
                COUNT(*) as total_scope,
                SUM(CASE WHEN persetujuan_penolakan_tindakan.no_rawat IS NOT NULL THEN 1 ELSE 0 END) as total_sudah,
                SUM(CASE WHEN persetujuan_penolakan_tindakan.no_rawat IS NULL THEN 1 ELSE 0 END) as total_belum
            ")
            ->first();

        $selects = [
            'reg_periksa.no_rawat',
            'pasien.no_rkm_medis',
            'pasien.nm_pasien',
            'reg_periksa.tgl_registrasi',
            'reg_periksa.jam_reg',
            'reg_periksa.status_lanjut',
            'penjab.png_jawab',
            'poliklinik.nm_poli',
            DB::raw("(
                SELECT b.nm_bangsal
                FROM kamar_inap ki
                JOIN kamar k ON ki.kd_kamar = k.kd_kamar
                JOIN bangsal b ON k.kd_bangsal = b.kd_bangsal
                WHERE ki.no_rawat = reg_periksa.no_rawat
                ORDER BY ki.tgl_masuk DESC, ki.jam_masuk DESC
                LIMIT 1
            ) as nm_bangsal"),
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

        if (!empty($statusLanjut)) {
            $query->where('reg_periksa.status_lanjut', $statusLanjut);
        }

        if ($statusBuat === 'sudah') {
            $query->whereNotNull('persetujuan_penolakan_tindakan.no_rawat');
        } elseif ($statusBuat === 'belum') {
            $query->whereNull('persetujuan_penolakan_tindakan.no_rawat');
        }

        $results = $query
            ->orderBy('reg_periksa.tgl_registrasi', 'desc')
            ->orderBy('reg_periksa.jam_reg', 'desc')
            ->paginate(50)
            ->withQueryString();

        // Batch load daftar tindakan (jns_perawatan & jns_perawatan_inap) untuk baris yang tampil
        $noRawatList = $results->pluck('no_rawat')->unique()->values()->all();
        $tindakanMap = [];

        if (!empty($noRawatList)) {
            $ralanDr = DB::table('rawat_jl_dr as t')
                ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $ralanPr = DB::table('rawat_jl_pr as t')
                ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $ralanDrPr = DB::table('rawat_jl_drpr as t')
                ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $ranapDr = DB::table('rawat_inap_dr as t')
                ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $ranapPr = DB::table('rawat_inap_pr as t')
                ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $ranapDrPr = DB::table('rawat_inap_drpr as t')
                ->join('jns_perawatan_inap as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->whereIn('t.no_rawat', $noRawatList)
                ->select('t.no_rawat', 'jp.nm_perawatan');

            $allTindakan = $ralanDr
                ->unionAll($ralanPr)
                ->unionAll($ralanDrPr)
                ->unionAll($ranapDr)
                ->unionAll($ranapPr)
                ->unionAll($ranapDrPr)
                ->get();

            foreach ($allTindakan as $row) {
                $tindakanMap[$row->no_rawat][$row->nm_perawatan] = ($tindakanMap[$row->no_rawat][$row->nm_perawatan] ?? 0) + 1;
            }
        }

        return view('rm.persetujuan-penolakan-tindakan', [
            'results' => $results,
            'tindakanMap' => $tindakanMap,
            'penjab' => $penjab,
            'poliklinikList' => $poliklinikList,
            'tgl1' => $tgl1,
            'tgl2' => $tgl2,
            'cariNomor' => $cariNomor,
            'cariTindakan' => $cariTindakan,
            'kdPenjamin' => $request->input('kdPenjamin', ''),
            'kdPoli' => $kdPoli,
            'statusLanjut' => $statusLanjut,
            'statusBuat' => $statusBuat,
            'pernyataan' => $pernyataan,
            'hasPernyataan' => $hasPernyataan,
            'hasNoPernyataan' => $hasNoPernyataan,
            'hasPenerima' => $hasPenerima,
            'totalAll' => (int) ($summaryRawat->total_all ?? 0),
            'totalRalan' => (int) ($summaryRawat->total_ralan ?? 0),
            'totalRanap' => (int) ($summaryRawat->total_ranap ?? 0),
            'totalScope' => (int) ($summaryBuat->total_scope ?? 0),
            'totalSudah' => (int) ($summaryBuat->total_sudah ?? 0),
            'totalBelum' => (int) ($summaryBuat->total_belum ?? 0),
        ]);
    }
}
