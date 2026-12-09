<?php

namespace App\Http\Controllers\RM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CacheService;

class LaporanOperasiController extends Controller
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
        $kdPenjamin = $request->input('kdPenjamin') ? array_filter(explode(',', $request->input('kdPenjamin'))) : [];
        $statusLanjut = $request->input('status_lanjut', 'Ranap');
        if (!in_array($statusLanjut, ['Ralan', 'Ranap'], true)) {
            $statusLanjut = 'Ranap';
        }
        $jenisTanggal = $request->input('jenis_tanggal', 'tgl_booking');
        if ($statusLanjut !== 'Ranap' || !in_array($jenisTanggal, ['tgl_booking', 'tgl_masuk', 'tgl_pulang'], true)) {
            $jenisTanggal = 'tgl_booking';
        }
        $statusLaporan = $request->input('status_laporan');
        $statusBooking = $request->input('status_booking');

        $penjab = $this->cacheService->getPenjab();

        $baseQuery = DB::table('booking_operasi')
            ->join('reg_periksa', 'booking_operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->leftJoin('laporan_operasi', 'booking_operasi.no_rawat', '=', 'laporan_operasi.no_rawat')
            ->leftJoin('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('paket_operasi', 'booking_operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('ruang_ok', 'booking_operasi.kd_ruang_ok', '=', 'ruang_ok.kd_ruang_ok')
            ->leftJoin('operasi', function ($join) {
                $join->on('laporan_operasi.no_rawat', '=', 'operasi.no_rawat')
                    ->on('laporan_operasi.tanggal', '=', 'operasi.tgl_operasi')
                    ->on('booking_operasi.kode_paket', '=', 'operasi.kode_paket');
            })
            ->leftJoin('dokter as dokter_op', 'operasi.operator1', '=', 'dokter_op.kd_dokter')
            ->leftJoin('dokter as dokter_bo', 'booking_operasi.kd_dokter', '=', 'dokter_bo.kd_dokter')
            ->leftJoin('dokter as dokter_reg', 'reg_periksa.kd_dokter', '=', 'dokter_reg.kd_dokter');

        if ($statusLanjut === 'Ranap' && $jenisTanggal === 'tgl_masuk') {
            $baseQuery->whereExists(function ($ki) use ($tgl1, $tgl2) {
                $ki->select(DB::raw(1))
                    ->from('kamar_inap')
                    ->whereColumn('kamar_inap.no_rawat', 'booking_operasi.no_rawat')
                    ->whereBetween('kamar_inap.tgl_masuk', [$tgl1, $tgl2]);
            });
        } elseif ($statusLanjut === 'Ranap' && $jenisTanggal === 'tgl_pulang') {
            $baseQuery->whereExists(function ($ki) use ($tgl1, $tgl2) {
                $ki->select(DB::raw(1))
                    ->from('kamar_inap')
                    ->whereColumn('kamar_inap.no_rawat', 'booking_operasi.no_rawat')
                    ->where('kamar_inap.tgl_keluar', '!=', '0000-00-00')
                    ->whereBetween('kamar_inap.tgl_keluar', [$tgl1, $tgl2]);
            });
        } else {
            $baseQuery->whereBetween('booking_operasi.tanggal', [$tgl1, $tgl2]);
        }

        if (!empty($kdPenjamin)) {
            $baseQuery->whereIn('reg_periksa.kd_pj', $kdPenjamin);
        }

        if (!empty($statusLanjut)) {
            $baseQuery->where('reg_periksa.status_lanjut', $statusLanjut);
        }

        if (!empty($statusBooking)) {
            $baseQuery->where('booking_operasi.status', $statusBooking);
        }

        if (!empty($cariNomor)) {
            $baseQuery->where(function ($q) use ($cariNomor) {
                $q->where('booking_operasi.no_rawat', 'like', "{$cariNomor}%")
                    ->orWhere('reg_periksa.no_rkm_medis', 'like', "{$cariNomor}%")
                    ->orWhere('pasien.nm_pasien', 'like', "%{$cariNomor}%")
                    ->orWhere('dokter_bo.nm_dokter', 'like', "%{$cariNomor}%")
                    ->orWhere('dokter_op.nm_dokter', 'like', "%{$cariNomor}%")
                    ->orWhere('paket_operasi.nm_perawatan', 'like', "%{$cariNomor}%")
                    ->orWhere('laporan_operasi.laporan_operasi', 'like', "%{$cariNomor}%")
                    ->orWhere('laporan_operasi.diagnosa_preop', 'like', "%{$cariNomor}%")
                    ->orWhere('laporan_operasi.diagnosa_postop', 'like', "%{$cariNomor}%");
            });
        }

        // Hitung ringkasan status pengisian template sebelum filter status_laporan diterapkan
        $summary = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE WHEN laporan_operasi.no_rawat IS NOT NULL AND TRIM(COALESCE(laporan_operasi.laporan_operasi, '')) NOT IN ('', '-') THEN 1 ELSE 0 END) as total_sudah,
                SUM(CASE WHEN laporan_operasi.no_rawat IS NULL OR TRIM(COALESCE(laporan_operasi.laporan_operasi, '')) IN ('', '-') THEN 1 ELSE 0 END) as total_belum
            ")
            ->first();

        $query = (clone $baseQuery)->select([
            'booking_operasi.no_rawat',
            'booking_operasi.tanggal as tgl_booking',
            'booking_operasi.jam_mulai',
            'booking_operasi.jam_selesai',
            'booking_operasi.status as status_booking',
            'booking_operasi.kode_paket',
            'paket_operasi.nm_perawatan as nm_paket',
            'ruang_ok.nm_ruang_ok',
            'pasien.no_rkm_medis',
            'pasien.nm_pasien',
            'reg_periksa.tgl_registrasi',
            'reg_periksa.status_lanjut',
            'penjab.png_jawab',
            DB::raw('COALESCE(dokter_op.nm_dokter, dokter_bo.nm_dokter, dokter_reg.nm_dokter) as nm_dokter'),
            'operasi.jenis_anasthesi',
            'operasi.kategori as kategori_operasi',
            'laporan_operasi.tanggal as tgl_operasi',
            'laporan_operasi.selesaioperasi',
            'laporan_operasi.diagnosa_preop',
            'laporan_operasi.diagnosa_postop',
            'laporan_operasi.jaringan_dieksekusi',
            'laporan_operasi.permintaan_pa',
            'laporan_operasi.nomor_implan',
            'laporan_operasi.laporan_operasi',
            DB::raw("CASE WHEN laporan_operasi.no_rawat IS NOT NULL THEN 1 ELSE 0 END as has_laporan_row"),
            DB::raw("CASE WHEN laporan_operasi.no_rawat IS NOT NULL AND TRIM(COALESCE(laporan_operasi.laporan_operasi, '')) NOT IN ('', '-') THEN 1 ELSE 0 END as is_template_filled"),
        ]);

        if ($statusLaporan === 'belum') {
            $query->where(function ($q) {
                $q->whereNull('laporan_operasi.no_rawat')
                    ->orWhereRaw("TRIM(COALESCE(laporan_operasi.laporan_operasi, '')) IN ('', '-')");
            });
        } elseif ($statusLaporan === 'sudah') {
            $query->whereNotNull('laporan_operasi.no_rawat')
                ->whereRaw("TRIM(COALESCE(laporan_operasi.laporan_operasi, '')) NOT IN ('', '-')");
        }

        $results = $query
            ->orderBy('booking_operasi.tanggal', 'desc')
            ->orderBy('booking_operasi.jam_mulai', 'desc')
            ->paginate(50)
            ->withQueryString();

        // Daftar 14 berkas kelengkapan OK / Anestesi
        $berkasOkList = [
            'penilaian_pre_induksi'            => ['short' => 'Pre Induksi', 'label' => 'Pengkajian Pre Induksi'],
            'checklist_pre_operasi'            => ['short' => 'CL Pre Op', 'label' => 'Check List Pre Operasi'],
            'signin_sebelum_anestesi'          => ['short' => 'Sign-In', 'label' => 'Sign-In Sebelum Anestesi'],
            'timeout_sebelum_insisi'           => ['short' => 'Time-Out', 'label' => 'Time-Out Sebelum Insisi'],
            'signout_sebelum_menutup_luka'     => ['short' => 'Sign-Out', 'label' => 'Sign-Out Sebelum Menutup Luka'],
            'penilaian_pre_operasi'            => ['short' => 'Pre Operasi', 'label' => 'Pengkajian Pre Operasi'],
            'catatan_anestesi_sedasi'          => ['short' => 'Anestesi-Sedasi', 'label' => 'Catatan Anestesi-Sedasi'],
            'penilaian_pre_anestesi'           => ['short' => 'Pre Anestesi', 'label' => 'Pengkajian Pre Anestesi'],
            'checklist_kesiapan_anestesi'      => ['short' => 'Kesiapan Anestesi', 'label' => 'Check List Kesiapan Anestesi'],
            'skor_aldrette_pasca_anestesi'     => ['short' => 'Aldrette', 'label' => 'Skor Aldrette Pasca Anestesi'],
            'skor_steward_pasca_anestesi'      => ['short' => 'Steward', 'label' => 'Skor Steward Pasca Anestesi'],
            'skor_bromage_pasca_anestesi'      => ['short' => 'Bromage', 'label' => 'Skor Bromage Pasca Anestesi'],
            'catatan_pengkajian_paska_operasi' => ['short' => 'Paska Operasi', 'label' => 'Catatan Pengkajian Paska Operasi'],
            'catatan_observasi_ruang_ok'       => ['short' => 'Obs Ruang OK', 'label' => 'Catatan Observasi Ruang Operasi'],
        ];

        // Batch load tanggal masuk & tanggal pulang dari kamar_inap + kelengkapan 14 berkas OK
        $noRawatList = $results->pluck('no_rawat')->unique()->values()->all();
        $kamarInapMap = [];
        $kelengkapanOkMap = [];

        if (!empty($noRawatList)) {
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

            // 1 query UNION ALL untuk cek keberadaan 14 berkas OK sekaligus
            $unionOk = null;
            foreach (array_keys($berkasOkList) as $tbl) {
                $q = DB::table($tbl)
                    ->whereIn('no_rawat', $noRawatList)
                    ->select('no_rawat', DB::raw("'{$tbl}' as form_key"))
                    ->distinct();
                $unionOk = $unionOk ? $unionOk->unionAll($q) : $q;
            }

            if ($unionOk) {
                foreach ($unionOk->get() as $okRow) {
                    $kelengkapanOkMap[$okRow->no_rawat][$okRow->form_key] = true;
                }
            }
        }

        return view('rm.laporan-operasi', [
            'results' => $results,
            'kamarInapMap' => $kamarInapMap,
            'berkasOkList' => $berkasOkList,
            'kelengkapanOkMap' => $kelengkapanOkMap,
            'penjab' => $penjab,
            'tgl1' => $tgl1,
            'tgl2' => $tgl2,
            'cariNomor' => $cariNomor,
            'kdPenjamin' => $request->input('kdPenjamin', ''),
            'statusLanjut' => $statusLanjut,
            'jenisTanggal' => $jenisTanggal,
            'statusLaporan' => $statusLaporan,
            'statusBooking' => $statusBooking,
            'totalBooking' => (int) ($summary->total_booking ?? 0),
            'totalSudah' => (int) ($summary->total_sudah ?? 0),
            'totalBelum' => (int) ($summary->total_belum ?? 0),
        ]);
    }
}
