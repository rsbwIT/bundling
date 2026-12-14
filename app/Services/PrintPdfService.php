<?php

namespace App\Services;

use PDF;
use App\Services\CacheService;
use App\Services\QueryResumeDll;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class PrintPdfService
{

    public static function printPdf($no_rawat, $no_sep)
    {
        $cacheService = new CacheService();
        $getSetting = $cacheService->getSetting();
        $cariNoSep = $no_sep;
        $noRawat = $no_rawat;
        $cekNorawat = DB::table('reg_periksa')
            ->select('reg_periksa.status_lanjut', 'pasien.nm_pasien', 'reg_periksa.no_rkm_medis', 'reg_periksa.kd_poli', 'reg_periksa.tgl_registrasi')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->where('no_rawat', '=', $noRawat);
        $jumlahData = $cekNorawat->count();
        $statusLanjut = $cekNorawat->first();
        $getpasien = $cekNorawat->first();

        $settingBundling = DB::table('bw_setting_bundling')
            ->select('bw_setting_bundling.nama_berkas', 'bw_setting_bundling.urutan')
            ->where('bw_setting_bundling.status', '1')
            ->orderBy('bw_setting_bundling.urutan', 'asc')
            ->get();


        if ($jumlahData > 0) {

            // INITIAL DATA
            $resume_ralan = '';

            // 1 BERKAS SEP
            $getSEP = QueryResumeDll::getSEP($noRawat, $cariNoSep);

            // 2 BERKAS RESUME
            $suhuTubuh = DB::table('pemeriksaan_ralan')->where('no_rawat', $noRawat)->value('suhu_tubuh');
            $isFisio = SettingFisioService::isFisio($suhuTubuh);

            if ($isFisio) {
                $resume_ralan = QueryResumeDll::getResumeRalan($noRawat);
                $getResume = QueryResumeDll::getResumeFiso($noRawat) ?: $resume_ralan;
                $getKamarInap = '';
                
            } else {
                if ($statusLanjut->status_lanjut === 'Ranap') {
                    $getResume = QueryResumeDll::getResumeRanap($noRawat);
                    if ($getResume) {
                        $getKamarInap = DB::table('kamar_inap')
                            ->select([
                                'kamar_inap.tgl_keluar',
                                'kamar_inap.jam_keluar',
                                'kamar_inap.kd_kamar',
                                'bangsal.nm_bangsal'
                            ])
                            ->join('kamar', 'kamar_inap.kd_kamar', '=', 'kamar.kd_kamar')
                            ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
                            ->whereIn('kamar_inap.no_rawat', [$getResume->no_rawat])
                            ->orderByDesc('tgl_keluar')
                            ->orderByDesc('jam_keluar')
                            ->limit(1)
                            ->first();
                    } else {
                        $getKamarInap = '';
                    }
                } else if (!$isFisio) {
                    // 5 BERKAS RESUME RALAN
                    $getResume = QueryResumeDll::getResumeRalan($noRawat);
                    $getKamarInap = '';
                    $cekPasienKmrInap = '';
                }
            }

            // SELALU CEK DATA KUNJUNGAN FISIO UNTUK LEMBAR FISIOTERAPI (tanpa bergantung pada suhu_tubuh)
            // Cari lembar berdasarkan tanggal registrasi dan nomor RM
            $lembarFisio = DB::table('fisioterapi_kunjungan')
                ->where('no_rkm_medis', $statusLanjut->no_rkm_medis)
                ->whereDate('tanggal', $statusLanjut->tgl_registrasi)
                ->value('lembar');

            $dataFisio = DB::table('fisioterapi_kunjungan as fk')
                ->join('fisioterapi_form as ff', function ($join) {
                    $join->on('fk.no_rkm_medis', '=', 'ff.no_rkm_medis')
                            ->on('fk.lembar', '=', 'ff.lembar');
                })
                ->join('pasien as p', 'fk.no_rkm_medis', '=', 'p.no_rkm_medis')
                ->select(
                    'p.nm_pasien',
                    'fk.no_rawat',
                    'fk.no_rkm_medis',
                    'fk.kunjungan',
                    'fk.program',
                    'fk.tanggal',
                    'fk.ttd_pasien',
                    'fk.ttd_dokter',
                    'fk.ttd_terapis',
                    'fk.lembar',
                    'ff.diagnosa',
                    'ff.ft',
                    'ff.st'
                )
                ->where('fk.no_rkm_medis', $statusLanjut->no_rkm_medis)
                ->where('fk.lembar', $lembarFisio)
                ->whereDate('fk.tanggal', '<=', $statusLanjut->tgl_registrasi)
                ->orderBy('fk.kunjungan', 'ASC')
                ->get();

            if ($dataFisio->isNotEmpty()) {
                $firstFisio = $dataFisio->first();
                $dokterPJFisio = DB::table('reg_periksa')
                    ->join('dokter', 'reg_periksa.kd_dokter', '=', 'dokter.kd_dokter')
                    ->where('reg_periksa.no_rawat', $firstFisio->no_rawat)
                    ->select('dokter.nm_dokter', 'dokter.kd_dokter')
                    ->first();
                $tanggalPertamaFisio = $firstFisio->tanggal;
                
                $getFisioData = [
                    'data' => $dataFisio,
                    'first' => $firstFisio,
                    'dokterPJ' => $dokterPJFisio,
                    'tanggalPertama' => $tanggalPertamaFisio
                ];
            } else {
                $getFisioData = null;
            }


            // RIANCIAN BIAYA
            $bilingRalan = QueryResumeDll::getBiling($noRawat);

            // BERKAS LABORAT
            $getLaborat = QueryResumeDll::getLaborat($noRawat);


            // BERKAS RADIOLOGI
            $getRadiologi = QueryResumeDll::getRadiologi($noRawat);

            // AWAL MEDIS
            $awalMedis = QueryResumeDll::getAwalMedis($noRawat);

            // SURAT KEMATIAN
            $getSudartKematian = QueryResumeDll::getSuratKematian($noRawat);

            // LAPORAN OPERASI
            $getLaporanOprasi = QueryResumeDll::getLaporanOprasi($noRawat, $statusLanjut->status_lanjut);

            // 12 SOAPIE PASIEN
            if ($statusLanjut->status_lanjut === 'Ranap') {
                $getSoapie = QueryResumeDll::getSoapieRanap($noRawat);
            } else {
                $getSoapie = QueryResumeDll::getSoapieRalan($noRawat);
            }

            // 13 TRIASE PASIEN
            $getTriaseIGD = QueryResumeDll::getTriaseIGD($noRawat);

            // 14 SURAT PRI BPJS
            $getSuratPriBpjs = QueryResumeDll::suratPriBpjs($noRawat);

            // 15 CATATAN OBSERVASI & PEMASANGAN VENTILATOR
            $getVentilatorData = null;
            if ($settingBundling->contains('nama_berkas', 'berkas-ventilator')) {
                $ventilatorRows = DB::table('catatan_observasi_ventilator')
                    ->leftJoin('petugas', 'catatan_observasi_ventilator.nip', '=', 'petugas.nip')
                    ->where('catatan_observasi_ventilator.no_rawat', $noRawat)
                    ->select('catatan_observasi_ventilator.*', 'petugas.nama as nama_petugas')
                    ->orderBy('catatan_observasi_ventilator.tgl_perawatan', 'asc')
                    ->orderBy('catatan_observasi_ventilator.jam_rawat', 'asc')
                    ->get();

                if ($ventilatorRows->isNotEmpty()) {
                    $ventPasien = DB::table('reg_periksa')
                        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                        ->leftJoin('dokter', 'reg_periksa.kd_dokter', '=', 'dokter.kd_dokter')
                        ->where('reg_periksa.no_rawat', $noRawat)
                        ->select('pasien.no_rkm_medis', 'pasien.nm_pasien', 'pasien.jk', 'pasien.tgl_lahir',
                            'reg_periksa.tgl_registrasi', 'reg_periksa.jam_reg', 'dokter.nm_dokter')
                        ->first();
                    $ventKamarAwal = DB::table('kamar_inap')
                        ->where('no_rawat', $noRawat)
                        ->orderBy('tgl_masuk', 'asc')
                        ->orderBy('jam_masuk', 'asc')
                        ->first();
                    $ventDpjp = DB::table('dpjp_ranap')
                        ->join('dokter', 'dpjp_ranap.kd_dokter', '=', 'dokter.kd_dokter')
                        ->where('dpjp_ranap.no_rawat', $noRawat)
                        ->value('dokter.nm_dokter');

                    $getVentilatorData = [
                        'pasien' => $ventPasien,
                        'rows' => $ventilatorRows,
                        'tgl_masuk' => $ventKamarAwal->tgl_masuk ?? ($ventPasien->tgl_registrasi ?? null),
                        'jam_masuk' => $ventKamarAwal->jam_masuk ?? ($ventPasien->jam_reg ?? null),
                        'nm_dokter' => $ventDpjp ?: ($ventPasien->nm_dokter ?? '-'),
                    ];
                }
            }

        } else {
            $settingBundling = '';
            $getSetting = '';
            $jumlahData = '';
            $getSEP = '';
            $statusLanjut = '';
            $getResume = '';
            $$getKamarInap = '';
            $bilingRalan = '';
            $getLaborat = '';
            $getRadiologi = '';
            $awalMedis = '';
            $getSudartKematian = '';
            $getLaporanOprasi = '';
            $getSoapie = '';
            $getTriaseIGD = '';
            $getSuratPriBpjs = '';
            $resume_ralan = '';
            $getFisioData = null;
            $getVentilatorData = null;
        }


        // VIEW
        $pdf = PDF::loadView('bpjs.printcasemix', [
            'settingBundling' => $settingBundling,
            'getSetting' => $getSetting,
            'jumlahData' => $jumlahData,
            'getSEP' => $getSEP,
            'statusLanjut' => $statusLanjut,
            'getResume' => $getResume,
            'getKamarInap' => $getKamarInap,
            'bilingRalan' => $bilingRalan,
            'getLaborat' => $getLaborat,
            'getRadiologi' => $getRadiologi,
            'awalMedis' => $awalMedis,
            'getSudartKematian' => $getSudartKematian,
            'getLaporanOprasi' => $getLaporanOprasi,
            'getSoapie' => $getSoapie,
            'getTriaseIGD' => $getTriaseIGD,
            'getSuratPriBpjs' => $getSuratPriBpjs,
            'resume_ralan' => $resume_ralan,
            'getFisioData' => $getFisioData ?? null,
            'getVentilatorData' => $getVentilatorData ?? null,
        ]);

        $no_rawatSTR = str_replace('/', '', $noRawat);
        $pdfFilename = 'RESUMEDLL-' . $no_rawatSTR . '.pdf';
        Storage::disk('public')->put('resume_dll/' . $pdfFilename, $pdf->output());
        $cekBerkas = DB::table('bw_file_casemix_remusedll')->where('no_rawat', $noRawat)
            ->exists();
        if (!$cekBerkas) {
            DB::table('bw_file_casemix_remusedll')->insert([
                'no_rkm_medis' => $getpasien->no_rkm_medis,
                'no_rawat' => $noRawat,
                'file' => $pdfFilename,
            ]);
        }
    }

    public static function printPdfResep($no_rawat, $no_sep)
    {
        $cacheService = new CacheService();
        $getSetting = $cacheService->getSetting();
        $noRawat = $no_rawat;
        $noSep = $no_sep;

        $cekNorawat = DB::table('reg_periksa')
            ->select('reg_periksa.status_lanjut', 'pasien.nm_pasien', 'reg_periksa.no_rkm_medis', 'reg_periksa.kd_poli')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->where('no_rawat', '=', $noRawat);
        $jumlahData = $cekNorawat->count();
        $getpasien = $cekNorawat->first();

        if ($jumlahData > 0) {
            // 1 BERKAS SEP
            $getSEP = QueryResumeDll::getSEP($noRawat, $noSep);
            if ($getSEP) {
                $getSEP->getResep = QueryResumeDll::getResepObat($getSEP->no_rawat);
            }
        } else {
            $getSetting = '';
            $jumlahData = '';
            $getSEP = '';
        }
        $pdf = PDF::loadView('farmasi.print-berkas-sep-resep2', [
            'getSetting' => $getSetting,
            'jumlahData' => $jumlahData,
            'getSEP' => $getSEP,
        ]);

        $no_rawatSTR = str_replace('/', '', $noRawat);
        $pdfFilename = 'RESEP2-' . $no_rawatSTR . '.pdf';
        Storage::disk('public')->put('resep_sep_farmasi/' . $pdfFilename, $pdf->output());
        $cekBerkas = DB::table('file_farmasi')->where('no_rawat', $noRawat)
            ->where('jenis_berkas', 'HASIL-FARMASI2')
            ->exists();
        if (!$cekBerkas) {
            DB::table('file_farmasi')->insert([
                'no_rkm_medis' => $getpasien->no_rkm_medis,
                'no_rawat' => $noRawat,
                'nama_pasein' => $getpasien->nm_pasien,
                'jenis_berkas' => 'HASIL-FARMASI2',
                'file' => $pdfFilename,
            ]);
        }
    }
}
