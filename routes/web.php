<?php

use App\Http\Controllers\RM\Borlos;
use App\Http\Controllers\RM\BerkasRM;
use App\Http\Controllers\RM\PasienRawatJalan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Bpjs\DataInacbg;
use App\Http\Controllers\Bpjs\HomeCasemix;
use App\Http\Controllers\Bpjs\SettingBpjs;
use App\Http\Controllers\Bpjs\GabungBerkas;
use App\Http\Controllers\Laporan\BayarUmum;
use App\Http\Controllers\Laporan\CobHarian;
use App\Http\Controllers\Bpjs\BpjsController;
use App\Http\Controllers\Bpjs\MonitoringBridgingController;
use App\Http\Controllers\Bpjs\MonitoringSignalController;
use App\Http\Controllers\InfoKamar\InfoKamar;
use App\Http\Controllers\Test\TestController;
use App\Http\Controllers\Test\PdfTindakanController;
use App\Http\Controllers\Test\JasdokController;
use App\Http\Controllers\JM\JMUmumController;
use App\Http\Controllers\JM\JMBpjsController;
use App\Http\Controllers\JM\JMAsuransiController;
use App\Http\Controllers\JM\JMPiutangAsuransiController;
// use App\Http\Controllers\JM\JmOkController;
use App\Http\Controllers\Bpjs\ListPasienRalan;
use App\Http\Controllers\Bpjs\ListPasienRanap;
use App\Http\Controllers\Bpjs\ListPasienRanap2;
use App\Http\Controllers\Laporan\BayarPiutang;
use App\Http\Controllers\Laporan\PiutangRalan;
use App\Http\Controllers\Laporan\PiutangRanap;
use App\Http\Controllers\Bpjs\CesmikController;
use App\Http\Controllers\Bpjs\ListPasienRalan2;
use App\Http\Controllers\Regperiksa\Listpasien;
use App\Http\Controllers\Lab\BridgingalatlatLis;
use App\Http\Controllers\Lab\MappingLisController;
use App\Http\Controllers\Lab\CekTemplateLabController;
use App\Http\Controllers\AntrianPoli\AntrianPoli;
use App\Http\Controllers\Farmasi\BundlingFarmasi;
use App\Http\Controllers\Laporan\CobBayarPiutang;
use App\Http\Controllers\Laporan\InvoiceAsuransi;
use App\Http\Controllers\Laporan\PembayaranRalan;
use App\Http\Controllers\BriggingBpjs\KirimTaskId;
use App\Http\Controllers\Laporan\PasienController;
use App\Http\Controllers\AntrianPoli\BwJadwaldokter;
use App\Http\Controllers\Bpjs\PrintCesmikController;
use App\Http\Controllers\DetailTindakan\RalanDokter;
use App\Http\Controllers\DetailTindakanBulanan\RalanDokter2;
use App\Http\Controllers\DetailTindakan\RanapDokter;
use App\Http\Controllers\DetailTindakanBulanan\RanapDokter4;
use App\Http\Controllers\Farmasi\BundlingResepobat2;
use App\Http\Controllers\Farmasi\SepResepController;
use App\Http\Controllers\Keperawatan\LaporanLogBook;
use App\Http\Controllers\Laporan\BayarPiutangKhanza;
use App\Http\Controllers\Regperiksa\AnjunganMandiri;
use App\Http\Controllers\DetailTindakan\OperasiAndVK;
use App\Http\Controllers\DetailTindakan\OperasiAndVKKSO;
use App\Http\Controllers\DetailTindakanBulanan\OperasiAndVK1;
use App\Http\Controllers\DetailTindakan\RanapDokter2;
use App\Http\Controllers\DetailTindakan\RanapDokter3;
use App\Http\Controllers\Keperawatan\HomeKeperawatan;
use App\Http\Controllers\Keperawatan\LaporanLogBook2;
use App\Http\Controllers\Laporan\BayarPiutangKaryawan;
use App\Http\Controllers\Keuangan\PiutangBelumLunasController;
use App\Http\Controllers\Keuangan\PiutangObatBelumLunasController;
use App\Http\Controllers\DetailTindakan\RalanParamedis;
use App\Http\Controllers\DetailTindakanBulanan\RalanParamedis2;
use App\Http\Controllers\DetailTindakan\RanapParamedis;
use App\Http\Controllers\DetailTindakanBulanan\RanapParamedis2;
use App\Http\Controllers\Farmasi\MinimalStokController;
use App\Http\Controllers\Keperawatan\LaporanLogbokKaru;
use App\Http\Controllers\Returobat\ReturObatController;
use App\Http\Controllers\Farmasi\ViewSepResepController;
use App\Http\Controllers\DetailTindakan\PeriksaRadiologi;
use App\Http\Controllers\DetailTindakanBulanan\PeriksaRadiologi2;
use App\Http\Controllers\Farmasi\ViewSepResepController2;
use App\Http\Controllers\Keperawatan\PengawasKeperawatan;
use App\Http\Controllers\DetailTindakanUmum\RalanDokterUm;
use App\Http\Controllers\DetailTindakanUmum\RanapDokterUm;
use App\Http\Controllers\DetailTindakanUmum\OperasiAndVKUm;
use App\Http\Controllers\DetailTindakan\RalanDokterParamedis;
use App\Http\Controllers\DetailTindakanBulanan\RalanDokterParamedis2;
use App\Http\Controllers\DetailTindakan\RanapDokterParamedis;
use App\Http\Controllers\DetailTindakanBulanan\RanapDokterParamedis2;
use App\Http\Controllers\DetailTindakanUmum\RalanParamedisUm;
use App\Http\Controllers\DetailTindakanUmum\RanapParamedisUm;
use App\Http\Controllers\AntrianPendaftaran\AntrianPendaftaran;
use App\Http\Controllers\DetailTindakanUmum\PeriksaRadiologiUm;
use App\Http\Controllers\DetailTindakanUmum\RalanDokterParamedisUm;
use App\Http\Controllers\DetailTindakanUmum\RanapDokterParamedisUm;
use App\Http\Controllers\RM\KunjunganRalan;
use App\Http\Controllers\RM\PasienPulangRanap;
use App\Http\Controllers\RM\StatusDataRm;
use App\Http\Controllers\RM\JumlahPasien;
use App\Http\Controllers\RM\PasienPerEpisode;
use App\Http\Controllers\RM\PasienRanapIgd;
use App\Http\Controllers\RM\PasienMeninggal;
use App\Http\Controllers\RM\TabulasiIGD;
use App\Http\Controllers\RM\SkriningIspa;
use App\Http\Controllers\RM\KodinganRmController;
// use App\Http\Controllers\AntrianFarmasi\AntrianFarmasiController;
use App\Http\Controllers\AntrianFarmasi\DisplayController;
use App\Http\Controllers\AntrianFarmasi\AntrianFarmasiController;
use App\Http\Controllers\AntrianFarmasi\PanggilanAntrianController;
use App\Http\Controllers\AntrianFarmasi\PanggilPasien;
use App\Http\Controllers\AntrianFarmasi\AntrianFarmasi1;
use App\Http\Controllers\AI\ChatController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\AI\AIChat;
use App\Http\Controllers\Gizi\GiziController;
use App\Http\Controllers\AI\AIChatController;
use App\Http\Controllers\PasienKamarInap\RawatInap;
use App\Http\Controllers\PasienKamarInap\InfoKamarInap;
use App\Http\Controllers\Regperiksa\RegPeriksaBillingController;
use App\Http\Livewire\AntrianFarmasi\PanggilAntrianFarmasi;
use App\Http\Controllers\PasienKamarInap\SirsBridgingController;
use App\Http\Controllers\PasienKamarInap\SdmController;
use App\Http\Controllers\Regperiksa\BpjsMJKN;
// use App\Http\Controllers\PasienKamarInap\DataInventaris;
use App\Http\Controllers\PasienKamarInap\DataInventaris;
use App\Http\Controllers\PasienKamarInap\Laboratorium;
use App\Http\Controllers\BriggingBpjs\Faceid;
use App\Http\Controllers\SuratBiometrik\BiometrikRajal;
use App\Http\Controllers\SuratBiometrik\Formulir\FormulirBiometrikRajal;
use App\Http\Controllers\SuratBiometrik\BiometrikRanap;
use App\Http\Controllers\SuratBiometrik\Formulir\FormulirBiometrikRanap;
use App\Http\Controllers\SuratBiometrik\Formulir\InputSepBiometrikRajal;
use App\Http\Controllers\SuratBiometrik\Formulir\InputSepBiometrikRanap;
use App\Http\Controllers\SuratBiometrik\Formulir\Sep_TTD;
use App\Http\Controllers\AntrianPendaftaran\AntrianPendaftaranBaru;
use App\Http\Controllers\PasienKamarInap\RanapController;
use App\Http\Livewire\AntrianFarmasi\PanggilanFarmasiBaru;
use App\Http\Livewire\AntrianFarmasi\DisplayFarmasiBaru;
use App\Http\Controllers\Operasi\JadwalOperasi;
use App\Http\Controllers\Regperiksa\KroscekPasien;
use App\Http\Controllers\Regperiksa\KroscekGeneralConsent;
use App\Http\Livewire\AntrianFarmasi\LaporanFarmasi;
use App\Http\Livewire\InfoKamar\InfoKamarbaru;
use App\Http\Controllers\Fisioterapi\Fisioterapi;
use App\Http\Controllers\Urologi\Urologi;
use App\Http\Controllers\SkriningTBC\SkriningTBC;
use App\Http\Controllers\SkriningTBC\SkriningDataTBC;
// use App\Http\Controllers\SkriningISPA\SkriningISPA;
use App\Http\Controllers\LaporanLAB\LaporanLab;
use App\Http\Controllers\Bpjs\CroscekPasienPulang;
use App\Http\Controllers\AntrianFarmasi\AntrianFarmasi2026;
use App\Http\Controllers\Lan\Lan;
use App\Http\Controllers\Pemesanan\PemesananFarmasi;
use App\Http\Controllers\RM\Diagnosa;
use App\Http\Controllers\DetailTindakan\PeriksaLabPA;
use App\Http\Controllers\DetailTindakanBulanan\PeriksaLabPABulanan;
use App\Http\Controllers\DetailTindakanUmum\PeriksaLabPAUmum;
use App\Http\Controllers\DetailTindakanBPJS\RalanDokterBpjs;
use App\Http\Controllers\DetailTindakanBPJS\RalanParamedisBpjs;
use App\Http\Controllers\DetailTindakanBPJS\RalanDokterParamedisBpjs;
use App\Http\Controllers\DetailTindakanBPJS\RanapDokterBpjs;
use App\Http\Controllers\DetailTindakanBPJS\RanapParamedisBpjs;
use App\Http\Controllers\DetailTindakanBPJS\RanapDokterParamedisBpjs;
use App\Http\Controllers\DetailTindakanBPJS\OperasiAndVKBpjs;
use App\Http\Controllers\DetailTindakanBPJS\PeriksaRadiologiBpjs;
use App\Http\Controllers\DetailTindakanBPJS\PeriksaLabPABpjs;
use App\Http\Controllers\Laporan\RekapPendapatanBulanan;
use App\Http\Controllers\Laporan\RekapPendapatanHarianController;
use App\Http\Controllers\Laporan\RekapPendapatanAsuransiController;
use App\Http\Controllers\Laporan\RekapPendapatanAsuransiBelumBayarController;
use App\Http\Controllers\Laporan\RekapPendapatanBpjsController;
use App\Http\Controllers\Laporan\PendapatanAlatDokterController;
use App\Http\Controllers\BerkasPegawai\BerkasPegawaiController;
use App\Http\Controllers\Pkpa\MonitoringPkpaController;
use App\Http\Controllers\PasienKamarInap\PasienLebihDari1;
use App\Http\Controllers\Laporan\PiutangHarian;
use App\Http\Controllers\AI\User;
use App\Http\Controllers\Belanja\belanja;
use App\Http\Controllers\Bpjs\bridginginacbg2;
use App\Http\Controllers\Bpjs\LaporanKlaimIndividual;
use App\Http\Controllers\Bpjs\BpjsFingerprintController;
use App\Http\Controllers\Bpjs\MJKNController;
use App\Http\Controllers\Bpjs\MJKNController1;
use App\Http\Controllers\Surat\Listnama;
use App\Http\Controllers\Rinciankasir\rincian;
use App\Http\Controllers\Rinciankasir\listnamakasir;
use App\Http\Controllers\Rinciankasir\MappingPenjaminKasirController;
use App\Http\Controllers\Farmasi\waktutunggufarmasi;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/update', [AuthController::class, 'Maintance']);
Route::group(['middleware' => 'default'], function () {
    Route::get('/login', [AuthController::class, 'Login'])->name('login');
    Route::get('/refresh-captcha', [AuthController::class, 'refreshCaptcha']);
    Route::post('/mesinlogin', [AuthController::class, 'mesinLogin']);

    Route::group(['middleware' => 'auth-rsbw'], function () {
        Route::get('/monitoring-performa', [\App\Http\Controllers\LogPerformaController::class, 'index']);
        Route::get('/test', [TestController::class, 'Test']);
        Route::get('/jm-umum', [JMUmumController::class, 'index']);
        Route::get('/jm-umum/detail', [JMUmumController::class, 'detail']);
        Route::get('/jm-bpjs', [JMBpjsController::class, 'index']);
        Route::get('/jm-bpjs/detail', [JMBpjsController::class, 'detail']);
        Route::get('/jm-asuransi', [JMAsuransiController::class, 'index']);
        Route::get('/jm-asuransi/detail', [JMAsuransiController::class, 'detail']);
        Route::get('/jm-piutang-asuransi', [JMPiutangAsuransiController::class, 'index']);
        Route::get('/jm-piutang-asuransi/detail', [JMPiutangAsuransiController::class, 'detail']);
        // Route::get('/jm-ok', [JmOkController::class, 'index']);
        Route::get('/test-delte', [TestController::class, 'TestDelete']);
        Route::get('/test-cari', [TestController::class, 'TestCari']);
        Route::get('/pdf-tindakan', [PdfTindakanController::class, 'index'])->name('pdf-tindakan');
        Route::get('/pdf-tindakan/jasdok', [JasdokController::class, 'index'])->name('pdf-tindakan.jasdok');
        Route::get('/logout', [AuthController::class, 'Logout'])->name('logout');
        
        Route::get('/hospital-logo', function() {
            $logo = \Illuminate\Support\Facades\DB::table('setting')->value('logo');
            return response($logo)->header('Content-Type', 'image/jpeg');
        })->name('hospital.logo');
        Route::get('/laporan-pasien', [PasienController::class, 'Pasien']);

        // Profile photo upload
        Route::post('/profile/upload-photo', [App\Http\Controllers\ProfileController::class, 'uploadPhoto'])->name('profile.upload');
        // Admin: upload photo for a specific pegawai (by NIK)
        Route::post('/pegawai/{nik}/upload-photo', [App\Http\Controllers\ProfileController::class, 'uploadPhotoForNik'])->name('pegawai.upload.photo');

        // LIST PASIEN (Diubah menjadi Bridging LIS)
        Route::get('/bridging-lis', [Listpasien::class, 'Listpasien']);

        // PANTAU UGD
        Route::get('/pantau-ugd', function () {
            return view('ugd.pantau-ugd');
        });
        Route::get('/pantau-ugd/export', [\App\Http\Controllers\PantauUgdExportController::class, 'export'])->name('pantau-ugd.export');

        // DASHBOARD UTAMA (Home diganti ke Monitoring Signal)
        Route::get('/', [App\Http\Controllers\Bpjs\MonitoringSignalController::class, 'index']);

        // MONITORING SIGNAL BPJS - Log Gangguan
        Route::post('/bpjs/monitoring-signal/check', [MonitoringSignalController::class, 'checkSignal'])->name('bpjs.monitoring.check');
        Route::get('/bpjs/monitoring-signal/logs', [MonitoringSignalController::class, 'getLogs'])->name('bpjs.monitoring.logs');
        Route::get('/bpjs/monitoring-signal/pdf', [MonitoringSignalController::class, 'exportPdf'])->name('bpjs.monitoring.pdf');

        // CHAT
        Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/messages/{id}', [App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.fetch');
        Route::post('/chat/messages', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
        Route::get('/chat/poll', [App\Http\Controllers\ChatController::class, 'poll'])->name('chat.poll');

        // SURAT
        Route::get('/surat/listnama', [Listnama::class, 'index'])->name('surat.listnama');
        Route::get('/surat/ket-dokter', [Listnama::class, 'suratKeteranganDokter'])->name('surat.ket_dokter');
        Route::get('/surat/ket-vaksin', [Listnama::class, 'suratKeteranganVaksin'])->name('surat.ket_vaksin');
        Route::post('/surat/simpan-isi', [Listnama::class, 'simpanIsiSurat'])->name('surat.simpan_isi');
        Route::get('/surat/terisi', [Listnama::class, 'suratTerisi'])->name('surat.terisi');
        Route::delete('/surat/terisi/{id}', [Listnama::class, 'hapusSuratTerisi'])->name('surat.hapus');

        // OBAT
        Route::get('/returObat', [ReturObatController::class, 'Obat'])->middleware('permision-rsbw:penyakit');
        Route::get('/cariNorm', [ReturObatController::class, 'Obat']);
        Route::get('/print/{id}', [ReturObatController::class, 'Print']);

        // CASEMIX
        Route::get('/list-pasein-ralan', [ListPasienRalan::class, 'lisPaseinRalan']);
        Route::get('/cari-list-pasein-ralan', [ListPasienRalan::class, 'cariListPaseinRalan']);
        Route::get('/list-pasein-ralan2', [ListPasienRalan2::class, 'lisPaseinRalan2']);
        Route::get('/list-pasein-ranap', [ListPasienRanap::class, 'lisPaseinRanap']);
        Route::get('/list-pasein-ranap2', [ListPasienRanap2::class, 'lisPaseinRanap2']);
        Route::get('/cari-list-pasein-ranap', [ListPasienRanap::class, 'cariListPaseinRanap']);
        Route::get('/casemix-home', [HomeCasemix::class, 'casemixHome']);
        Route::get('/casemix-home-cari', [HomeCasemix::class, 'casemixHomeCari']);
        Route::get('/cariNorawat-ClaimBpjs', [BpjsController::class, 'claimBpjs']);
        Route::post('/upload-berkas', [BpjsController::class, 'inputClaimBpjs']);
        Route::get('/carinorawat-casemix', [CesmikController::class, 'Casemix']);
        Route::get('/print-casemix', [PrintCesmikController::class, 'printCasemix']);
        Route::post('/gabung-berkas-casemix', [GabungBerkas::class, 'gabungBerkas']);
        Route::get('/data-inacbg', [DataInacbg::class, 'Inacbg']);
        Route::get('/setting-bpjs-casemix', [SettingBpjs::class, 'settingBpjsCasemix']);
        Route::get('/setting-kunjungan-fisio', function () {
            return view('bpjs.setting-kunjungan-fisio');
        })->name('setting.kunjungan.fisio');
        Route::get('/croscheck-coding', [HomeCasemix::class, 'crosCheckCoding']);
        Route::get('/bpjs/croscek-pasien-pulang', [CroscekPasienPulang::class, 'index'])
            ->name('bpjs.croscekpasienpulang');
        // Route::get('/bpjs/inacbg/{norawat}', [bridginginacbg2::class, 'index'])
        //     ->name('bpjs.inacbg');
        // Route::post('/bpjs/inacbg/{norawat}', [bridginginacbg2::class, 'simpan'])
        //     ->name('bpjs.inacbg.simpan');

        Route::get('/bpjs/inacbg/triase-modal/{norawat?}', [bridginginacbg2::class, 'getTriaseModalHtml'])
            ->where('norawat', '.*')
            ->name('inacbg.triaseModalHtml');
            
        Route::get('/bpjs/inacbg/resume-modal/{norawat?}', [bridginginacbg2::class, 'getResumeModalHtml'])
            ->where('norawat', '.*')
            ->name('inacbg.resumeModalHtml');

        Route::get(
            '/bpjs/inacbg/{norawat}',
            [bridginginacbg2::class, 'index']
        )
            ->where('norawat', '.*')
            ->name('bpjs.inacbg');


        // Route Utama (Tombol Simpan & Final Otomatis)
        Route::any('/bpjs/inacbg/simpan', [bridginginacbg2::class, 'simpan'])
            ->name('bpjs.inacbg.simpan');

        Route::post('/bpjs/inacbg/sitb-validate', [bridginginacbg2::class, 'sitbValidate'])
            ->name('bpjs.inacbg.sitbValidate');

        Route::post('/bpjs/inacbg/sitb-invalidate', [bridginginacbg2::class, 'sitbInvalidate'])
            ->name('bpjs.inacbg.sitbInvalidate');

        Route::post('/bpjs/inacbg/delete-claim', [bridginginacbg2::class, 'deleteClaim'])
            ->name('bpjs.inacbg.deleteClaim');

        Route::get('/bpjs/inacbg/get-claim-data', [bridginginacbg2::class, 'getClaimData'])
            ->name('bpjs.inacbg.getClaimData');


        // Tambahkan Route Baru untuk Tombol Grouper Saja
        Route::post('/bpjs/inacbg/grouper', [bridginginacbg2::class, 'grouper'])
            ->name('bpjs.inacbg.grouper');

        // Tambahkan Route Baru untuk Tombol Final Klaim Saja
        Route::post('/bpjs/inacbg/final', [bridginginacbg2::class, 'finalKlaim'])
            ->name('bpjs.inacbg.final');

        Route::post('/bpjs/inacbg/final', [bridginginacbg2::class, 'finalKlaimInacbg'])
            ->name('bpjs.inacbg.final');


        Route::get(
            '/inacbg/print/{nosep}',
            [bridginginacbg2::class, 'printClaim']
        );

        Route::post('/inacbg/update-diagnosa', [bridginginacbg2::class, 'updateDiagnosa']);


        // Route::get('/laporan-klaim-individual', [LaporanKlaimIndividual::class, 'index']);


        Route::get('/laporan-klaim-individual', [LaporanKlaimIndividual::class, 'index']);
        Route::post('/laporan-klaim-individual/data', [LaporanKlaimIndividual::class, 'data']);


        Route::get('/laporan/klaim', [\App\Http\Controllers\Bpjs\RekapKlaimInacbgController::class, 'index'])->name('klaim.index');
        Route::get('/bpjs/rekap-klaim-inacbg', [\App\Http\Controllers\Bpjs\RekapKlaimInacbgController::class, 'index'])->name('bpjs.rekap-klaim-inacbg');
        Route::post('/bpjs/rekap-klaim-inacbg/sync-single', [\App\Http\Controllers\Bpjs\RekapKlaimInacbgController::class, 'syncSingle'])->name('bpjs.rekap-klaim-inacbg.sync-single');
        Route::post('/bpjs/rekap-klaim-inacbg/sync-batch', [\App\Http\Controllers\Bpjs\RekapKlaimInacbgController::class, 'syncBatch'])->name('bpjs.rekap-klaim-inacbg.sync-batch');
                  Route::get(
              '/bpjs/inacbg/{norawat}',
              [bridginginacbg2::class, 'index']
          )
              ->where('norawat', '.*')
              ->name('bpjs.inacbg');

          Route::post('/bpjs/inacbg/update-diagnosa', [bridginginacbg2::class, 'updateDiagnosa'])
            ->name('inacbg.updateDiagnosa');

        Route::post('/bpjs/inacbg/update-resume', [bridginginacbg2::class, 'updateResumeData'])
            ->name('inacbg.updateResumeData');

        Route::post('/bpjs/inacbg/update-triase', [bridginginacbg2::class, 'updateTriaseData'])
            ->name('inacbg.updateTriaseData');
            
        Route::post('/bpjs/update-diagnosa', [bridginginacbg2::class, 'updateDiagnosa'])
            ->name('bpjs.updateDiagnosa');

        Route::get('/bpjs/fingerprint', [BpjsFingerprintController::class, 'index']);
        Route::get('/bpjs/fingerprint/check-device', [BpjsFingerprintController::class, 'checkDevice']);
        Route::post('/bpjs/fingerprint/verifikasi', [BpjsFingerprintController::class, 'verifikasi']);


        //MJKN API
        Route::get('/mjkn', [MJKNController::class, 'index']);
        Route::post('/mjkn/token', [MJKNController::class, 'token']);
        Route::get('/mjkn/pasien', [MJKNController::class, 'pasien']);
        Route::get('/mjkn/cari-peserta', [MJKNController::class, 'cariPeserta']);

        Route::post('/mjkn/statusantrean', [MJKNController::class, 'statusAntrean']);
        Route::post('/mjkn/ambilantrean', [MJKNController::class, 'ambilAntrean']);
        Route::post('/mjkn/checkinantrean', [MJKNController::class, 'checkin']);
        Route::post('/mjkn/batalantrean', [MJKNController::class, 'batal']);
        Route::post('/mjkn/sisaantrean', [MJKNController::class, 'sisa']);

        Route::post(
            '/cariantrean',
            [MJKNController::class,'cariAntrean']
        );


        Route::get('/mjkn', [MJKNController::class,'index']);

        Route::prefix('mjkn')->group(function () {

            Route::get(
                '/token',
                [MJKNController::class,'token']
            );

            Route::post(
                '/ambilantrean',
                [MJKNController::class,'ambilAntrean']
            );
        });

        Route::get('/mjkn', [MJKNController::class,'index']);
        Route::get('/mjkn/token', [MJKNController::class,'token']);
        Route::post('/mjkn/caripasien', [MJKNController::class,'cariPasien']);
        Route::post('/mjkn/ambilantrean', [MJKNController::class,'ambilAntrean']);

        Route::prefix('mjkn')->group(function () {
            Route::get('/', [MJKNController::class,'index']);
            Route::post('/caripasien', [MJKNController::class,'cariPasien']);
            Route::post('/ambilantrean', [MJKNController::class,'ambilAntrean']);
            Route::post('/checkin', [MJKNController::class,'checkinAntrean']);
            Route::post('/sisa', [MJKNController::class,'sisaAntrean']);
            Route::post('/batal', [MJKNController::class,'batalAntrean']);
            Route::post('/updatetask', [MJKNController::class,'updateTask']);
        });

        // versi baru
        Route::get('/mjkn/ambil-antrian', [MJKNController1::class, 'index']);
        Route::post('/mjkn/ambil-antrian', [MJKNController1::class, 'ambilAntrian'])
            ->name('mjkn.ambil-antrian');
        
        // Task ID Mobile JKN
        Route::get('/mjkn/taskid', [App\Http\Controllers\Bpjs\TaskIDController::class, 'index'])->name('mjkn.taskid');
        Route::post('/mjkn/taskid/search', [App\Http\Controllers\Bpjs\TaskIDController::class, 'search'])->name('mjkn.taskid.search');
        Route::post('/mjkn/taskid/getlisttask', [App\Http\Controllers\Bpjs\TaskIDController::class, 'getListTask'])->name('mjkn.taskid.getlisttask');
        Route::post('/mjkn/taskid/batal', [App\Http\Controllers\Bpjs\TaskIDController::class, 'batalAntrean'])->name('mjkn.taskid.batal');
        Route::get('/mjkn/status', [MJKNController1::class,'statusAntrean']);

        // FARMASI
        Route::get('/list-pasien-farmasi', [SepResepController::class, 'ListPasienFarmasi']);
        Route::get('/cari-list-pasien-farmasi', [SepResepController::class, 'CariListPasienFarmasi']);
        Route::get('/view-sep-resep', [ViewSepResepController::class, 'ViewBerkasSepResep']);
        Route::post('/upload-berkas-farmasi', [ViewSepResepController::class, 'UploadBerkasFarmasi']);
        Route::get('/download-sepresep-farmasi', [ViewSepResepController::class, 'DonwloadSEPResep']);
        Route::get('/download-hasilgabungberks', [ViewSepResepController::class, 'DonwloadHasilGabung']);
        Route::get('/print-sep-resep', [BundlingFarmasi::class, 'PrintBerkasSepResep']);
        // Route::get('/gabung-berkas-farmasi', [BundlingFarmasi::class, 'GabungBergkas']);
        Route::post('/gabung-berkas-farmasi', [BundlingFarmasi::class, 'gabungBerkas'])
            ->name('gabung-berkas-farmasi');
        Route::get('/minimal-stok-obat', [MinimalStokController::class, 'MinimalStokObat']);
        Route::get('/list-pasien-farmasi2', [BundlingResepobat2::class, 'Listpasien2']);
        Route::get('/view-sep-resep2', [ViewSepResepController2::class, 'ViewSepResepController2']);

        // LAPORAN / KEUANGAN
        Route::get('/pembayaran-ralan', [PembayaranRalan::class, 'PembayaranRanal']);
        Route::get('/cari-pembayaran-ralan', [PembayaranRalan::class, 'CariPembayaranRanal']);
        Route::get('/cari-piutang-ralan', [PiutangRalan::class, 'CariPiutangRalan']);
        Route::get('/cari-piutang-ranap', [PiutangRanap::class, 'CariPiutangRanap']);
        Route::get('/cari-bayar-piutang', [BayarPiutang::class, 'CariBayarPiutang']);
        // Route::get('/bayar-piutang-khanza', [BayarPiutangKhanza::class, 'BayarPiutangKhanza']);
        Route::get('/bayar-piutang-khanza', [BayarPiutangKhanza::class, 'BayarPiutangKhanza'])
            ->name('bayar.piutang.khanza');
        Route::get('/keuangan-piutang-belum-lunas', [PiutangBelumLunasController::class, 'index'])
            ->name('keuangan.piutang.belum-lunas');
        Route::post('/keuangan-piutang-belum-lunas/simpan', [PiutangBelumLunasController::class, 'simpanBayar'])
            ->name('keuangan.piutang.simpan-bayar');
        Route::post('/keuangan-piutang-belum-lunas/batal-bayar', [PiutangBelumLunasController::class, 'batalBayarHariIni'])
            ->name('keuangan.piutang.batal-bayar');
        Route::get('/keuangan-piutang-obat-belum-lunas', [PiutangObatBelumLunasController::class, 'index'])
            ->name('keuangan.piutang-obat.belum-lunas');
        Route::post('/keuangan-piutang-obat-belum-lunas/simpan', [PiutangObatBelumLunasController::class, 'simpanBayar'])
            ->name('keuangan.piutang-obat.simpan-bayar');
        Route::post('/keuangan-piutang-obat-belum-lunas/batal-bayar', [PiutangObatBelumLunasController::class, 'batalBayarHariIni'])
            ->name('keuangan.piutang-obat.batal-bayar');
        Route::get('/bayar-piutang-karyawan', [BayarPiutangKaryawan::class, 'bayarPiutangKaryawan']);
        Route::get('/cari-cob-bayar-piutang', [CobBayarPiutang::class, 'CobBayarPiutang']);
        Route::get('/cari-bayar-umum', [BayarUmum::class, 'CariBayarUmum']);
        Route::get('/invoice-asuransi', [InvoiceAsuransi::class, 'InvoiceAsuransi']);
        Route::match(['get', 'post'], '/simpan-invoice-asuransi', [InvoiceAsuransi::class, 'simpanNomor']);
        Route::get('/cetak-invoice-asuransi/{nomor_tagihan}/{template}', [InvoiceAsuransi::class, 'cetakInvoice']);
        Route::get('/export-excel-single-invoice', [InvoiceAsuransi::class, 'exportExcelSingleInvoice']);
        Route::get('/export-excel-invoice-asuransi/{nomor_tagihan?}', [InvoiceAsuransi::class, 'exportExcelSingleInvoice'])->where('nomor_tagihan', '.*');
        Route::get('/export-rekap-invoice-asuransi', [InvoiceAsuransi::class, 'exportExcelRekap']);
        Route::get('/cob-harian', [CobHarian::class, 'CobHarian']);
        Route::post('/simpan-cob', [CobHarian::class, 'simpanCob']);
        Route::get('/piutang-harian', [PiutangHarian::class, 'index']);
        Route::post('/piutang-harian/simpan', [PiutangHarian::class, 'simpanCob']);
        Route::post('simpan-cob', [PiutangHarian::class, 'simpanCob'])->name('simpan-cob');

        Route::get('/rekap-pendapatan-bulanan', [RekapPendapatanBulanan::class, 'index']);
        Route::get('/rekap-pendapatan-harian', [RekapPendapatanHarianController::class, 'index']);
        Route::get('/rekap-pendapatan-harian/cetak-pdf', [RekapPendapatanHarianController::class, 'printPdf']);
        Route::get('/rekap-pendapatan-asuransi', [RekapPendapatanAsuransiController::class, 'index']);
        Route::get('/rekap-pendapatan-asuransi/detail', [RekapPendapatanAsuransiController::class, 'detailTindakan']);
        Route::get('/rekap-pendapatan-asuransi-belum-bayar', [RekapPendapatanAsuransiBelumBayarController::class, 'index']);
        Route::get('/rekap-pendapatan-asuransi-belum-bayar/detail', [RekapPendapatanAsuransiBelumBayarController::class, 'detailTindakan']);
        Route::get('/rekap-pendapatan-asuransi-belum-dibayar', [RekapPendapatanAsuransiBelumBayarController::class, 'index']);
        Route::get('/rekap-pendapatan-asuransi-belum-dibayar/detail', [RekapPendapatanAsuransiBelumBayarController::class, 'detailTindakan']);
        Route::get('/rekap-pendapatan-bpjs', [RekapPendapatanBpjsController::class, 'index']);
        Route::get('/rekap-pendapatan-bpjs/detail', [RekapPendapatanBpjsController::class, 'detailTindakan']);
        
        Route::get('/pendapatan-alat-dokter', [PendapatanAlatDokterController::class, 'index']);
        Route::get('/pendapatan-alat-dokter/pdf', [PendapatanAlatDokterController::class, 'printPdf']);

        //user
        Route::get('/ai/user', [User::class, 'index'])
            ->name('ai.user');

        Route::get('/ai/user/akses/{id}', [User::class, 'getAkses'])
            ->name('ai.user.akses');

        Route::post('/ai/user/akses/update', [User::class, 'updateAkses'])
            ->name('ai.user.akses.update');
        Route::post('/ai/user/perbaiki-spasi', [User::class, 'perbaikiSpasi'])
            ->name('ai.user.perbaiki_spasi');
        Route::post(
            '/ai/user/verifikasi-password',
            [User::class, 'verifikasiPassword']
        );

        Route::get('/ai/user/akses/{id}', [User::class, 'getAkses']);
        Route::post('/ai/user/akses/update', [User::class, 'updateAkses']);

        Route::get('/ai/user/akses/{id}', [User::class, 'getAkses']);
        Route::post('/ai/user/akses/update', [User::class, 'updateAkses']);

        Route::get('/ai/user/search-pegawai', [User::class, 'searchPegawai']);
        Route::post('/ai/user/store', [User::class, 'store']);
        Route::post('/ai/user/update-password', [User::class, 'updatePassword']);
        Route::get('/ai/user/list', [User::class, 'getList']);
        Route::post('/ai/user/akses/copy', [User::class, 'copyAkses']);
        Route::post('/ai/user/destroy', [User::class, 'destroy']);

        // HAK AKSES BUNDLING
        Route::get('/akses-bundling', [App\Http\Controllers\AI\UserAksesBundlingController::class, 'index'])->name('akses.bundling');
        Route::get('/akses-bundling/{username}', [App\Http\Controllers\AI\UserAksesBundlingController::class, 'getAkses']);
        Route::post('/akses-bundling/update', [App\Http\Controllers\AI\UserAksesBundlingController::class, 'updateAkses']);

        // belanja
        Route::get('/belanja', [belanja::class, 'index'])->name('belanja.index');
        Route::post('/belanja/toggle-bangsal', [belanja::class, 'toggleBangsal'])
            ->name('belanja.toggleBangsal');
        Route::get('/belanja/pengeluaran-detail', [belanja::class, 'getPengeluaranDetail'])
            ->name('belanja.pengeluaranDetail');


        // DETAIL TINDAKAN Asuransi
        Route::get('/ralan-dokter', [RalanDokter::class, 'RalanDokter']);
        Route::get('/ralan-dokter2', [RalanDokter2::class, 'RalanDokter2']);
        Route::get('/ralan-paramedis', [RalanParamedis::class, 'RalanParamedis']);
        Route::get('/ralan-paramedis2', [RalanParamedis2::class, 'RalanParamedis2']);
        Route::get('/ralan-dokter-paramedis', [RalanDokterParamedis::class, 'RalanDokterParamedis']);
        Route::get('/ralan-dokter-paramedis2', [RalanDokterParamedis2::class, 'RalanDokterParamedis2']);
        Route::get('/operasi-and-vk', [OperasiAndVK::class, 'OperasiAndVK']);
        Route::get('/operasi-and-vk1', [OperasiAndVK1::class, 'OperasiAndVK1']);
        Route::get('/operasi-and-vk-kso', [OperasiAndVKKSO::class, 'OperasiAndVKKSO']);
        Route::get('/ranap-dokter', [RanapDokter::class, 'RanapDokter']);
        Route::get('/ranap-dokter4', [RanapDokter4::class, 'RanapDokter4']);
        Route::get('/ranap-dokter2', [RanapDokter2::class, 'RanapDokter2']);
        Route::get('/ranap-dokter3', [RanapDokter3::class, 'RanapDokter3']);
        Route::get('/ranap-paramedis', [RanapParamedis::class, 'RanapParamedis']);
        Route::get('/ranap-paramedis2', [RanapParamedis2::class, 'RanapParamedis2']);
        Route::get('/ranap-dokter-paramedis', [RanapDokterParamedis::class, 'RanapDokterParamedis']);
        Route::get('/ranap-dokter-paramedis2', [RanapDokterParamedis2::class, 'RanapDokterParamedis2']);
        Route::get('/periksa-radiologi', [PeriksaRadiologi::class, 'PeriksaRadiologi']);
        Route::get('/periksa-radiologi2', [PeriksaRadiologi2::class, 'PeriksaRadiologi2']);
        Route::get('/periksalabpa', [PeriksaLabPA::class, 'index']);
        Route::get('/periksalabpabulanan', [PeriksaLabPABulanan::class, 'index']);
        Route::get('/periksalabpaumum', [PeriksaLabPAUmum::class, 'index']);

        // DETAIL TINDAKAN Umum
        Route::get('/ralan-dokter-umum', [RalanDokterUm::class, 'RalanDokterUm']);
        Route::get('/ralan-paramedis-umum', [RalanParamedisUm::class, 'RalanParamedisUm']);
        Route::get('/ralan-dokter-paramedis-umum', [RalanDokterParamedisUm::class, 'RalanDokterParamedisUm']);
        Route::get('/operasi-and-vk-umum', [OperasiAndVKUm::class, 'OperasiAndVKUm']);
        Route::get('/ranap-dokter-umum', [RanapDokterUm::class, 'RanapDokterUm']);
        Route::get('/ranap-paramedis-umum', [RanapParamedisUm::class, 'RanapParamedisUm']);
        Route::get('/ranap-dokter-paramedis-umum', [RanapDokterParamedisUm::class, 'RanapDokterParamedisUm']);
        Route::get('/periksa-radiologi-umum', [PeriksaRadiologiUm::class, 'PeriksaRadiologiUm']);

        // DETAIL TINDAKAN BPJS
        Route::get('/ralan-dokter-bpjs', [RalanDokterBpjs::class, 'RalanDokterBpjs']);
        Route::get('/ralan-paramedis-bpjs', [RalanParamedisBpjs::class, 'RalanParamedisBpjs']);
        Route::get('/ralan-dokter-paramedis-bpjs', [RalanDokterParamedisBpjs::class, 'RalanDokterParamedisBpjs']);
        Route::get('/operasi-and-vk-bpjs', [OperasiAndVKBpjs::class, 'OperasiAndVKBpjs']);
        Route::get('/ranap-dokter-bpjs', [RanapDokterBpjs::class, 'RanapDokterBpjs']);
        Route::get('/ranap-paramedis-bpjs', [RanapParamedisBpjs::class, 'RanapParamedisBpjs']);
        Route::get('/ranap-dokter-paramedis-bpjs', [RanapDokterParamedisBpjs::class, 'RanapDokterParamedisBpjs']);
        Route::get('/periksa-radiologi-bpjs', [PeriksaRadiologiBpjs::class, 'PeriksaRadiologiBpjs']);
        Route::get('/periksalabpabpjs', [PeriksaLabPABpjs::class, 'index']);

        // ANTRIAN PENDAFTARAN
        Route::get('/antrian-pendaftaran', [AntrianPendaftaran::class, 'AntrianPendaftaran']);
        Route::get('/cari-loket', [AntrianPendaftaran::class, 'DisplayAntrian']);
        Route::get('/setting-antrian', [AntrianPendaftaran::class, 'SetingAntrian']);

        // ANTRIAN POLI
        Route::get('/antrian-poli', [AntrianPoli::class, 'AntrianPoli']);
        Route::get('/antrian-poli-download', [AntrianPoli::class, 'downloadAutorun']);
        Route::get('/panggil-poli', [AntrianPoli::class, 'panggilpoli']);
        Route::get('/setting-antrian-poli', [AntrianPoli::class, 'settingPoli']);
        Route::get('/jadwal-dokter', [BwJadwaldokter::class, 'BwJadwaldokter']);

        //tes farmasi
        Route::get('/antrian-farmasi1', [AntrianFarmasi1::class, 'AntrianFarmasi1']);
        Route::get('/antrian-farmasi-download', [AntrianFarmasi1::class, 'downloadAutorunfarmasi']);
        Route::get('/panggil-farmasi1', [AntrianFarmasi1::class, 'panggilfarmasi']);
        Route::get('/tes', [AntrianFarmasi1::class, 'PanggilFarmasi1']);

        // FARMASI TERBARU
        Route::get('/farmasi/antrian', PanggilanFarmasiBaru::class)->name('farmasi.antrian');
        Route::post('/farmasi/antrian/update-status/{nomor}', [PanggilanFarmasiBaru::class, 'updateStatus'])
            ->name('farmasi.antrian.update-status');
        Route::post('/farmasi/antrian/validasi/{nomor}', [PanggilanFarmasiBaru::class, 'validasiAntrian'])
            ->name('farmasi.antrian.validasi');
        Route::get('/display-farmasi', DisplayFarmasiBaru::class)->name('display.farmasi');

        //display farmasi
        Route::get('/antrian-farmasi/api-tv', [PanggilanFarmasiBaru::class, 'apiTv'])
            ->name('antrian.farmasi.data');

        //Tampilan layar TV untuk display farmasi
        Route::get('/displayfarmasi', function () {
            return view('livewire.antrian-farmasi.displayfarmasibaru');
        })->name('antrian.farmasi.display');

        // Laporan Farmasi
        Route::get('/laporanfarmasi', LaporanFarmasi::class)->name('laporanfarmasi');

        //DISPLAY
        Route::get('/info-kamar-ruangan', [InfoKamar::class, 'InfoKamarRuangan']);

        Route::get('/fisioterapi', [Fisioterapi::class, 'listPasien'])->name('fisioterapi.pasien');

        Route::get('/antrian-fisioterapi', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'index'])->name('antrian.fisioterapi');
        Route::post('/antrian-fisioterapi/panggil', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'panggil']);
        Route::post('/antrian-fisioterapi/video-command', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'videoCommand']);
        Route::post('/antrian-fisioterapi/search-video', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'searchVideo']);
        Route::get('/display-fisioterapi', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'display'])->name('antrian.fisioterapi.display');
        Route::get('/api/display-fisioterapi/current', [\App\Http\Controllers\Fisioterapi\antrianfisioterapi::class, 'getCurrentPanggil']);
        Route::get('/fisioterapi/form/{tahun}/{bulan}/{hari}/{no_rawat}', [Fisioterapi::class, 'form'])
            ->name('fisioterapi.form');
        Route::post('/fisioterapi/form/save/{tahun}/{bulan}/{hari}/{no_rawat}', [Fisioterapi::class, 'saveForm'])
            ->name('fisioterapi.form.save');
        Route::post('/fisioterapi/lembar/new/{tahun}/{bulan}/{hari}/{no_rawat}', [Fisioterapi::class, 'newLembar'])
            ->name('fisioterapi.lembar.new');
        Route::get(
            '/fisioterapi/print/{no_rkm_medis}/{lembar}',
            [App\Http\Controllers\Fisioterapi\Print\PrintController::class, 'print']
        )->name('fisioterapi.print');

        //PEMESANAN
        Route::get('/pemesanan-farmasi', [PemesananFarmasi::class, 'pemesanan']);
        Route::post('/pajak/simpan', [PemesananFarmasi::class, 'simpanPajak'])
            ->name('pajak.simpan');
        Route::get('/pemesanan-farmasi/export', [PemesananFarmasi::class, 'export'])
            ->name('pemesanan.export');
        Route::get('/waktu-tunggu-farmasi', [waktutunggufarmasi::class, 'index'])->name('waktutunggufarmasi.index');
        Route::get('/waktu-tunggu-farmasi/export', [waktutunggufarmasi::class, 'export'])->name('waktutunggufarmasi.export');

        // RM
        Route::get('/berkas-rm', [BerkasRM::class, 'BerkasRM']);
        Route::get('/waktu-tunggu-pasien-bayar', [BerkasRM::class, 'WaktuTungguPasienBayar']);
        Route::get('/laporan-borlosetc', [Borlos::class, 'Borlosetc']);
        Route::get('/laporan-bto', [Borlos::class, 'Bto']);
        Route::get('/anjungan-mandiri', [AnjunganMandiri::class, 'Anjungan'])->middleware('permision-rsbw:registrasi');
        Route::get('/anjungan-mandiri-print/{noRawat}', [AnjunganMandiri::class, 'Print'])->middleware('permision-rsbw:registrasi');
        Route::get('/rawat-jalan', [PasienRawatJalan::class, 'PasienRawatJalan']);
        Route::get('/kunjungan-ralan', [KunjunganRalan::class, 'KunjunganRalan']);
        Route::get('/status-data-rm', [StatusDataRm::class, 'StatusDataRm']);
        Route::get('/pasien-pulang-ranap', [PasienPulangRanap::class, 'PasienPulangRanap']);
        Route::get('/jumlah-pasien', [JumlahPasien::class, 'JumlahPasien']);
        Route::get('/pasien-ranap-igd', [PasienRanapIgd::class, 'PasienRanapIgd']);
        Route::get('/pasien-per-episode', [PasienPerEpisode::class, 'PasienPerEpisode']);
        Route::get('/pasien-meninggal', [PasienMeninggal::class, 'PasienMeninggal']);
        Route::get('/tabulasi-igd', [TabulasiIGD::class, 'TabulasiIGD']);

        //DIAGNOSA
        Route::get('/rm/diagnosa', [Diagnosa::class, 'index'])->name('rm.diagnosa');

        //AntrianFarmasi
        Route::get('/antrian-farmasi', [AntrianFarmasiController::class, 'index'])->name('antrian-farmasi.index');

        //PasienKamarInap
        Route::get('/rawat-inap', [RawatInap::class, 'RawatInap']);
        Route::get('/infokamarinap', [InfoKamarInap::class, 'InfoKamarInap']);
        Route::get('/kirim-rawat-inap', [SirsBridgingController::class, 'kirimRawatInap']);
        Route::get('/sdm', [SdmController::class, 'ambilDataSdm']);
        Route::get('/pasien-lebih-dari-1', [PasienLebihDari1::class, 'index']);
        Route::get('/pasien-lebih-dari-1/detail', [PasienLebihDari1::class, 'detail']);

        // Pengkajian Gangguan Emosional / Psikiatri Pasien Rawat Inap
        Route::get('/pengkajian-gangguan-emosional/cetak/{no_rawat}', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'cetak'])
            ->name('ranap.pengkajian-emosional.cetak')
            ->where('no_rawat', '.*');
        Route::get('/pengkajian-gangguan-emosional/{no_rawat}', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'form'])
            ->name('ranap.pengkajian-emosional.form')
            ->where('no_rawat', '.*');
        Route::post('/pengkajian-gangguan-emosional/store', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'store'])
            ->name('ranap.pengkajian-emosional.store');

        // BERKAS PEGAWAI
        Route::get('/berkas-pegawai', [BerkasPegawaiController::class, 'index'])->name('berkas.pegawai');
        Route::post('/berkas-pegawai/upload', [BerkasPegawaiController::class, 'upload'])->name('berkas.pegawai.upload');
        Route::delete('/berkas-pegawai/destroy', [BerkasPegawaiController::class, 'destroy'])->name('berkas.pegawai.destroy');
        Route::get('/semua-berkas-pegawai', [BerkasPegawaiController::class, 'semuaBerkas'])->name('berkas.pegawai.semua');
        Route::get('/semua-berkas-pegawai/{nik}', [BerkasPegawaiController::class, 'detailBerkas'])->name('berkas.pegawai.detail');
        Route::post('/semua-berkas-pegawai/upload', [BerkasPegawaiController::class, 'uploadForPegawai'])->name('berkas.pegawai.upload-admin');
        Route::delete('/semua-berkas-pegawai/destroy', [BerkasPegawaiController::class, 'destroyForPegawai'])->name('berkas.pegawai.destroy-admin');


        //tes
        Route::get('/antrian-farmasi/panggil', [\App\Http\Controllers\AntrianFarmasi\AntrianFarmasiController::class, 'panggil'])->name('antrian-farmasi.panggil');
        Route::get('/pharmacy-display', App\Http\Livewire\AntrianFarmasi\Farmasi::class)->name('antrian-farmasi.display');
        Route::get('/antrian-farmasi/call', PanggilAntrianFarmasi::class)->name('antrian-farmasi.call');
        Route::post('/antrian-farmasi/ambil', [AntrianFarmasiController::class, 'ambilAntrian'])->name('antrian-farmasi.ambilAntrian');
        Route::patch('/antrian-farmasi/update/{id}', [AntrianFarmasiController::class, 'updateStatus'])->name('antrian-farmasi.updateStatus');
        Route::get('/antrian-farmasi/pasien/{no_rkm_medis}', [AntrianFarmasiController::class, 'getPasien'])->name('antrian-farmasi.getPasien');
        Route::get('/antrian-farmasi/cetak/{nomorAntrian}', [AntrianFarmasiController::class, 'cetakAntrian'])->name('antrian-farmasi.cetak');

        // FARMASI2026

        Route::get('/antrian-farmasi-baru', [AntrianFarmasi2026::class, 'index']);
        Route::get('/antrian-farmasi/panggil', [AntrianFarmasi2026::class, 'halamanPanggil']);
        Route::get('/antrian-farmasi/petugas', [AntrianFarmasi2026::class, 'halamanPanggilPetugas']);
        Route::post('/antrian-farmasi/panggil/proses', [AntrianFarmasi2026::class, 'panggilAntrian']);
        Route::post('/antrian-farmasi/selesai', [AntrianFarmasi2026::class, 'selesaiAntrian']);
        Route::get('/antrian-farmasi/data-display', [AntrianFarmasi2026::class, 'dataDisplay']);
        Route::get('/antrian-farmasi/display-v2', [AntrianFarmasi2026::class, 'dispalv2']);
        Route::get('/cetakantrianbaru/{id}', [AntrianFarmasi2026::class, 'cetakAntrian'])->name('antrianfarmasi.cetak');

        //LAN MESENGGER
        Route::get('/lan', [Lan::class, 'index']);
        Route::post('/lan/heartbeat', [Lan::class, 'heartbeat']);
        Route::post('/lan/send', [Lan::class, 'sendMessage']);
        Route::get('/lan/fetch', [Lan::class, 'fetchMessage']);

        //REGPERIKSA

        Route::get('/regperiksabilling', [RegPeriksaBillingController::class, 'regperiksabilling'])->name('regperiksabilling.index1');
        Route::post('/update-status', [RegPeriksaBillingController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/regperiksabilling/detail/{no_rkm_medis}', [RegPeriksaBillingController::class, 'showDetailPasien'])->name('regperiksabilling.detail');
        Route::post('/regperiksabilling/update-status', [RegPeriksaBillingController::class, 'updateStatus'])->name('regperiksabilling.update-status');
        Route::post('/update-bulk-status', [RegPeriksaBillingController::class, 'updateBulkStatus'])->name('updateBulkStatus');
        Route::get('/get-logs', [RegPeriksaBillingController::class, 'getLogs'])->name('getLogs');
        Route::post('/log-activity', [RegPeriksaBillingController::class, 'ajaxLogActivity'])->name('log.activity');

        Route::get('/bpjs/kirim-antrean', [BpjsMJKN::class, 'kirimAntreanBPJS']);
        Route::get('/bpjs/antrean/{no_rkm_medis}', [BpjsMJKN::class, 'kirimAntreanBPJS']);
        // Route::get('/inventaris-barang', [DataInventaris::class, 'index']);


        Route::get('/inventaris-barang', [DataInventaris::class, 'index']);
        Route::get('/laboratorium', [Laboratorium::class, 'index'])->name('laboratorium.index');


        // FACEID
        Route::get('/faceid/frista', [Faceid::class, 'frista'])->name('faceid.frista');

        // BIOMETRIK RALAN
        Route::prefix('biometrik/rajal')->name('biometrik.rajal.')->group(function () {
            Route::get('/', [BiometrikRajal::class, 'index'])->name('index');
            Route::get('/cari', [BiometrikRajal::class, 'cariPasien'])->name('cari');
            Route::get('/detail/{id}', [BiometrikRajal::class, 'detail'])->name('detail');
            Route::post('/simpan', [BiometrikRajal::class, 'simpan'])->name('simpan');
        });
        Route::prefix('formulir/biometrik/rajal')->name('formulir.biometrik.rajal.')->group(function () {
            // Form cari pasien
            Route::get('/', [FormulirBiometrikRajal::class, 'create'])->name('create');

            // Simpan & tampilkan surat
            Route::post('/store', [FormulirBiometrikRajal::class, 'store'])->name('store');
        });
        Route::get('/biometrik/rajal/print/{id}', [BiometrikRajal::class, 'print'])
            ->where('id', '.*') // biar bisa terima slash
            ->name('biometrik.rajal.print');

        // BIOMETRIK RANAP
        Route::prefix('biometrik/ranap')->name('biometrik.ranap.')->group(function () {
            Route::get('/', [BiometrikRanap::class, 'index'])->name('index');
            Route::get('/cari', [BiometrikRanap::class, 'cariPasien'])->name('cari');
            Route::get('/detail/{id}', [BiometrikRanap::class, 'detail'])->name('detail');
            Route::post('/simpan', [BiometrikRanap::class, 'simpan'])->name('simpan');
            Route::get('/print/{id}', [BiometrikRanap::class, 'print'])
                ->where('id', '.*') // biar bisa terima slash
                ->name('print');
        });

        Route::prefix('formulir/biometrik/ranap')->name('formulir.biometrik.ranap.')->group(function () {
            Route::get('/', [FormulirBiometrikRanap::class, 'create'])->name('create');
            Route::post('/store', [FormulirBiometrikRanap::class, 'store'])->name('store');
        });

        //BIOMETRIKINPUTSEPRAJAL

        Route::prefix('sepbiometrik/rajal')->name('biometrik.rajal.')->group(function () {
            Route::get('/input', [InputSepBiometrikRajal::class, 'create'])->name('create');
            Route::post('/store', [InputSepBiometrikRajal::class, 'store'])->name('store');
            Route::get('/listsuratrj', [InputSepBiometrikRajal::class, 'listSuratRj'])->name('listSuratRj');
            Route::get('biometrik/rajal/print/{id}', [InputSepBiometrikRajal::class, 'print'])
                ->name('biometrik.rajal.print');
        });

        //BIOMETRIKINPUTSEPRANAP

        Route::prefix('sepbiometrik/ranap')->name('biometrik.ranap.')->group(function () {
            Route::get('/input', [InputSepBiometrikRanap::class, 'create'])->name('create');
            Route::post('/store', [InputSepBiometrikRanap::class, 'store'])->name('store');
            Route::get('/listsuratri', [InputSepBiometrikRanap::class, 'listSuratRi'])->name('listSuratRi');
            // Route::get('/print/{id}', [InputSepBiometrikRanap::class, 'print'])->name('print');
            Route::get('sepbiometrik/ranap/print/{id}', [InputSepBiometrikRanap::class, 'print'])
                ->name('biometrik.ranap.print');
        });

        // Sep TTD

        Route::get('/sep/ttd/{no_sep}', [Sep_TTD::class, 'form'])->name('sep.formTtd');
        Route::post('/sep/ttd', [Sep_TTD::class, 'simpan'])->name('sep.simpanTtd');

        // antrianpendaftaranbaru
        Route::get('/antrian', [AntrianPendaftaranBaru::class, 'index'])->name('antrian.index');
        Route::post('/loket/update-status', [AntrianPendaftaranBaru::class, 'updateStatus'])->name('antrian.update-status');
        Route::post('/antrian/update-status', [AntrianPendaftaranBaru::class, 'updateStatus'])
            ->name('antrian.update-status');

        Route::get('/antrian', [AntrianPendaftaranBaru::class, 'index'])->name('antrian.index');
        Route::post('/loket/update-status', [AntrianPendaftaranBaru::class, 'updateStatus'])->name('loket.update');
        Route::post('/antrian/selesai', [AntrianPendaftaranBaru::class, 'selesai'])->name('antrian.selesai');

        // Status & Kontrol Gangguan BPJS TV (Dashboard)
        Route::get('/antrian/tv/status-bpjs', [AntrianPendaftaranBaru::class, 'settingBpjsView'])->name('antrian.status-bpjs.view');
        Route::post('/antrian/tv/status-bpjs', [AntrianPendaftaranBaru::class, 'updateBpjsStatus'])->name('antrian.status-bpjs.update');
        Route::post('/antrian/tv/status-bpjs/toggle', [AntrianPendaftaranBaru::class, 'toggleBpjsStatus'])->name('antrian.status-bpjs.toggle');

        // kamarinapdr
        Route::get('/kamar-inap-dr', [App\Http\Controllers\PasienKamarInap\KamarInapDr::class, 'index'])
            ->name('kamarinapdr.index');
        Route::post('/ranap/save-wa', [RanapController::class, 'saveAndSendWA'])->name('ranap.save_wa');

        // 🔹 Jadwal Operasi
        Route::get('/jadwal-operasi', [JadwalOperasi::class, 'index'])->name('jadwal.operasi');
        Route::post('/jadwal-operasi', [JadwalOperasi::class, 'store'])->name('jadwal.operasi.store');
        Route::put('/jadwal-operasi/{no_rawat}', [JadwalOperasi::class, 'update'])->name('jadwal.operasi.update');
        Route::delete('/jadwal-operasi/{no_rawat}', [JadwalOperasi::class, 'destroy'])->name('jadwal.operasi.destroy');

        // 🔹 Laporan Operasi
        Route::get('/laporan-operasi', [\App\Http\Controllers\RM\LaporanOperasiController::class, 'index'])->name('rm.laporan-operasi');
        Route::get('/rm/pasien-baru-tahunan', [\App\Http\Controllers\RM\PasienBaruTahunanController::class, 'index'])->name('rm.pasien-baru-tahunan');
        Route::get('/rm/pasien-baru-tahunan/export-excel', [\App\Http\Controllers\RM\PasienBaruTahunanController::class, 'exportExcel'])->name('rm.pasien-baru-tahunan.export-excel');

        // 🔹 Persetujuan / Penolakan Tindakan
        Route::get('/persetujuan-penolakan-tindakan', [\App\Http\Controllers\RM\PersetujuanPenolakanTindakanController::class, 'index'])->name('rm.persetujuan-penolakan-tindakan');

        // KROSCEK PASIEN
        Route::get('/kroscek-pasien', [KroscekPasien::class, 'index'])->name('kroscek.pasien.view');

        // KROSCEK GENERAL CONSENT
        Route::get('/kroscek-general-consent', [KroscekGeneralConsent::class, 'index'])->name('kroscek.general-consent.view');
        Route::get('/kroscek-general-consent/lihat-form/{no_surat}', [KroscekGeneralConsent::class, 'lihatForm'])->name('kroscek.general-consent.lihat-form');
        Route::get('/kroscek-general-consent/lihat-form-rawat/{no_rawat}', [KroscekGeneralConsent::class, 'lihatFormByNoRawat'])->name('kroscek.general-consent.lihat-form-rawat');

        // KROSCEK PASIEN - API
        Route::prefix('kroscek-pasien')->name('kroscek.pasien.')->group(function () {
            Route::post('/statistik-tanggal', [KroscekPasien::class, 'getStatistikPasien'])->name('statistik.tanggal');
            Route::get('/statistik-hari-ini', [KroscekPasien::class, 'getStatistikHariIni'])->name('statistik.hari.ini');
            Route::post('/statistik-rentang-tanggal', [KroscekPasien::class, 'getStatistikRentangTanggal'])->name('statistik.rentang.tanggal');
            Route::post('/daftar-belum-nota', [KroscekPasien::class, 'getDaftarPasienBelumNota'])->name('daftar.belum.nota');
        });

        // Urologi
        Route::get('/urologi', [Urologi::class, 'index']);
        Route::get('/form_usg', [Urologi::class, 'formUsg']);
        Route::post('/urologi/usg/simpan', [Urologi::class, 'simpanUsg'])
            ->name('urologi.usg.simpan');

        Route::get(
            '/urologi/usg/cetak/{no_rawat}',
            [\App\Http\Controllers\Urologi\Urologi::class, 'cetakUsg']
        )->where('no_rawat', '.*');

        // skrining tbc
        Route::get('/skriningtbc', [SkriningTBC::class, 'index'])
            ->name('skriningtbc.index');
        Route::get('/skrining-tbc', [SkriningDataTBC::class, 'index']);

        // skrining ispa
        Route::get('/skrining-ispa', [SkriningIspa::class, 'index'])
            ->name('skrining.ispa');

        // Kodingan RM
        Route::get('/kodingan-rm', [KodinganRmController::class, 'index'])->name('kodingan.rm');
        Route::get('/kodingan-rm/cari-icd10', [KodinganRmController::class, 'cariIcd10']);
        Route::get('/kodingan-rm/cari-icd9', [KodinganRmController::class, 'cariIcd9']);
        Route::get('/kodingan-rm/top10', [KodinganRmController::class, 'top10']);
        Route::post('/kodingan-rm/store', [KodinganRmController::class, 'store'])->name('kodingan.rm.store');

        //LAPORAN LAB
        Route::get('/laporan-lab/anti-hiv', [LaporanLab::class, 'index']);

        // KEPERAWATAN
        Route::get('/home-keperawatan', [HomeKeperawatan::class, 'HomeKeperawatan']);
        Route::get('/logbook-keperawatan', [PengawasKeperawatan::class, 'PengawasKeperawatan']);
        Route::get('/laporan-logbook-keperawatan', [LaporanLogBook::class, 'getLookBook']);
        Route::get('/laporan-logbook-keperawatan2', [LaporanLogBook2::class, 'getLookBook']);
        Route::get('/input-kegiatan-keperawatan-lain', [PengawasKeperawatan::class, 'InputKegiatanLain']);
        Route::get('/input-kegiatan-karu', [PengawasKeperawatan::class, 'InputKegiatankaru']);
        Route::get('/laporan-kegiatan-karu', [LaporanLogbokKaru::class, 'LaporanLogbokKaru']);

        // BRIDGING BPJS
        Route::get('/kirim-taskid-bpjs', [KirimTaskId::class, 'KirimTaskId']);
        Route::get('/kirim-taskid-bpjs2', [KirimTaskId::class, 'KirimTaskId2']);
        Route::get('/sep-vclaim', [KirimTaskId::class, 'CariSepVclaim']);
        Route::get('/update-jadwal-dokter', [KirimTaskId::class, 'UpdateJadwalHfis']);
        Route::get('/icare', [KirimTaskId::class, 'Icare']);

        // LAB
        Route::get('/bridging-lis-lab', [BridgingalatlatLis::class, 'BridgingalatlatLis']);
        Route::get('/mapping-lis', [MappingLisController::class, 'index'])->name('lab.mapping-lis');
        Route::get('/mapping-lis/search-tindakan', [MappingLisController::class, 'searchTindakan'])->name('lab.mapping-lis.search-tindakan');
        Route::get('/mapping-lis/search-template', [MappingLisController::class, 'searchTemplate'])->name('lab.mapping-lis.search-template');
        Route::get('/mapping-lis/get-template', [MappingLisController::class, 'getTemplate'])->name('lab.mapping-lis.get-template');
        Route::post('/mapping-lis/store', [MappingLisController::class, 'store'])->name('lab.mapping-lis.store');
        Route::post('/mapping-lis/update', [MappingLisController::class, 'update'])->name('lab.mapping-lis.update');
        Route::delete('/mapping-lis/{id}', [MappingLisController::class, 'destroy'])->name('lab.mapping-lis.destroy');
        Route::get('/cek-template-lab', [CekTemplateLabController::class, 'index'])->name('lab.cek-template-lab');
        Route::get('/cek-template-lab/export-excel', [CekTemplateLabController::class, 'exportExcel'])->name('lab.cek-template-lab.export-excel');

        // PKPA
        Route::get('/monitoring-pkpa', [MonitoringPkpaController::class, 'index'])->name('pkpa.monitoring');

        // LIST NAMA PASIEN
        Route::get('/listnama', [Listnama::class, 'index'])->name('listnama.index');
        Route::get('/surat-keterangan-dokter', [Listnama::class, 'suratKeteranganDokter'])->name('surat.keterangan-dokter');
        Route::get('/surat-keterangan-vaksin', [Listnama::class, 'suratKeteranganVaksin'])->name('surat.keterangan-vaksin');
        Route::get('/rincian-kasir', [rincian::class, 'show'])->name('rincian.show');
        Route::post('/rincian-kasir/simpan-pembayaran-cob', [rincian::class, 'simpanPembayaranCob'])->name('rincian.simpan-pembayaran-cob');
        Route::get('/list-nama-kasir', [listnamakasir::class, 'index'])->name('rincian.listnama');
        Route::get('/mapping-penjamin-kasir', [MappingPenjaminKasirController::class, 'index'])->name('rincian.mapping-penjamin');
        Route::post('/mapping-penjamin-kasir/update', [MappingPenjaminKasirController::class, 'update'])->name('rincian.mapping-penjamin.update');
    });

    // Public API rincian-kasir untuk Khanza / bridging
    Route::get('/rincian-kasir/cek-eklaim-query', [rincian::class, 'cekEklaim'])->name('rincian.cek-eklaim-query');
    Route::get('/rincian-kasir/cek-eklaim/{no_rawat}', [rincian::class, 'cekEklaim'])->name('rincian.cek-eklaim')->where('no_rawat', '.*');
    // diplay
    Route::get('/display', [AntrianPoli::class, 'display']);
    Route::get('/display-petugas', [AntrianPendaftaran::class, 'DisplayPetugas']);
    Route::get('/info-kamar', [InfoKamar::class, 'InfoKamar']);
    Route::get('/info-kamar2', [InfoKamar::class, 'InfoKamar2']);
    Route::get('/info-kamar3', [InfoKamar::class, 'InfoKamar3']);

    // 📺 Display TV Antrian Pendaftaran & API (Publik untuk Layar TV Lobby / Ruang Tunggu)
    Route::get('/antrian/tv', [AntrianPendaftaranBaru::class, 'displayTv'])->name('antrian.tv');
    Route::get('/api/antrian/tv', [AntrianPendaftaranBaru::class, 'apiTv'])->name('antrian.apiTv');
    Route::get('/api/antrian/tv/status-bpjs', [AntrianPendaftaranBaru::class, 'apiBpjsStatus'])->name('antrian.status-bpjs.api');
});

//display informasi kamar igd
Route::get('/info-kamar-baru', InfoKamarbaru::class)->name('info.kamar.baru');

// file bundling scan
// Contoh di routes/web.php (Linux server)
Route::post('/upload-api', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'file' => 'required|file',
        'no_rawat' => 'required|string',
        'kode' => 'required|string'
    ]);

    $file = $request->file('file');
    $no_rawatSTR = str_replace('/', '', $request->no_rawat);
    $file_name = $request->kode . '-' . $no_rawatSTR . '.' . $file->getClientOriginalExtension();

    $uploadDir = '/opt/lampp/htdocs/webapps/berkasrawat/pages/upload/';
    $file->move($uploadDir, $file_name);

    return response()->json([
        'success' => true,
        'file_path' => 'pages/upload/' . $file_name
    ]);
});

// BPJS Bridging Monitoring Route (Log Data)
Route::get('/bpjs/monitoring-bridging', [MonitoringBridgingController::class, 'index'])->name('bpjs.monitoring');

// BPJS Signal Monitoring Route (Status Ping)
Route::get('/bpjs/monitoring-signal', [MonitoringSignalController::class, 'index'])->name('bpjs.signal');
Route::post('/bpjs/monitoring-signal/check', [MonitoringSignalController::class, 'checkSignal'])->name('bpjs.monitoring.check');
Route::get('/bpjs/monitoring-signal/logs', [MonitoringSignalController::class, 'getLogs'])->name('bpjs.monitoring.logs');
Route::get('/bpjs/monitoring-signal/pdf', [MonitoringSignalController::class, 'exportPdf'])->name('bpjs.monitoring.pdf');
Route::get('/pre-claim-validator', [App\Http\Controllers\Bpjs\PreClaimValidatorController::class, 'index'])->name('bpjs.pre_claim_validator');

// -- MJKN --

// API Routes for INACBG
Route::get('/api/penyakit', function() { return response()->json(DB::table('penyakit')->select('kd_penyakit as kd', 'nm_penyakit as nm')->get()); });
Route::get('/api/icd9', function() { return response()->json(DB::table('icd9')->select('kode as kd', 'deskripsi_panjang as nm')->get()); });


// Added Belanja PDF Route
Route::get('/belanja/cetak-pdf', [belanja::class, 'cetakPdf'])->name('belanja.cetakPdf');

// Routes for Antrean Mobile JKN Manual Check
Route::get('/bpjs/mjkn/antrean', [App\Http\Controllers\Bpjs\MJKNController::class, 'antreanMjknView'])->name('bpjs.mjkn.antrean');
Route::get('/bpjs/mjkn/antrean/data', [App\Http\Controllers\Bpjs\MJKNController::class, 'antreanMjknData'])->name('bpjs.mjkn.antrean.data');
Route::post('/bpjs/mjkn/antrean/kirim', [App\Http\Controllers\Bpjs\MJKNController::class, 'kirimAntreanMjknManual'])->name('bpjs.mjkn.antrean.kirim');


Route::post('/bpjs/mjkn/antrean/kirim-single', [App\Http\Controllers\Bpjs\MJKNController::class, 'kirimAntreanMjknSingle'])->name('bpjs.mjkn.antrean.kirim.single');

Route::post('/bpjs/mjkn/antrean/update-task', [App\Http\Controllers\Bpjs\MJKNController::class, 'updateTask'])->name('bpjs.mjkn.antrean.updateTask');

// Fallback for Livewire file upload GET requests
Route::get('/livewire/upload-file', function () {
    return redirect('/');
});

// Route Pelayanan Gizi / Diet Pasien
Route::get('/gizi', [GiziController::class, 'index'])->name('gizi.index');
Route::get('/gizi/print-label', [GiziController::class, 'printLabel'])->name('gizi.printLabel');

// Laporan Pengeluaran Harian & Mapping
Route::get('/laporan-pengeluaran-harian', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'index'])->name('laporan.pengeluaran-harian');
Route::post('/laporan-pengeluaran-harian/update-kategori', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'updateKategoriDetail'])->name('laporan.pengeluaran-harian.update-kategori');
Route::get('/mapping-kategori', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'mapping'])->name('laporan.mapping-suplier');
Route::post('/mapping-kategori', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'simpanMapping'])->name('laporan.mapping-suplier.simpan');
Route::post('/mapping-kategori/kategori-store', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'storeMasterKategori'])->name('laporan.master-kategori.store');
Route::post('/mapping-kategori/kategori-update/{id}', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'updateMasterKategori'])->name('laporan.master-kategori.update');
Route::delete('/mapping-kategori/kategori-destroy/{id}', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'destroyMasterKategori'])->name('laporan.master-kategori.destroy');
Route::post('/mapping-kategori/suplier-update', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'updateMappingSuplier'])->name('laporan.mapping-suplier.update');
Route::delete('/mapping-kategori/suplier-destroy/{id}', [\App\Http\Controllers\Laporan\PengeluaranHarianController::class, 'destroyMappingSuplier'])->name('laporan.mapping-suplier.destroy');

Route::get('/lab-pk', [\App\Http\Controllers\Laporan\LabPK::class, 'index'])->name('laporan.lab_pk');

// Gambaran Darah Tepi
Route::get('/lab/gambaran-darah-tepi', [\App\Http\Controllers\Lab\GambaranDarahTepiController::class, 'index'])->name('lab.darah-tepi.index');
Route::get('/lab/gambaran-darah-tepi/form/{noorder}', [\App\Http\Controllers\Lab\GambaranDarahTepiController::class, 'form'])->name('lab.darah-tepi.form');
Route::post('/lab/gambaran-darah-tepi/store/{noorder}', [\App\Http\Controllers\Lab\GambaranDarahTepiController::class, 'store'])->name('lab.darah-tepi.store');
Route::delete('/lab/gambaran-darah-tepi/destroy/{noorder}', [\App\Http\Controllers\Lab\GambaranDarahTepiController::class, 'destroy'])->name('lab.darah-tepi.destroy');
Route::get('/lab/gambaran-darah-tepi/cetak/{noorder}', [\App\Http\Controllers\Lab\GambaranDarahTepiController::class, 'cetak'])->name('lab.darah-tepi.cetak');

// Pengkajian Gangguan Emosional / Psikiatri (Dapat diakses langsung tanpa login/auth guard)
Route::get('/pengkajian-gangguan-emosional/cetak/{no_rawat}', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'cetak'])
    ->name('ranap.pengkajian-emosional.cetak')
    ->where('no_rawat', '.*');
Route::get('/pengkajian-gangguan-emosional/{no_rawat}', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'form'])
    ->name('ranap.pengkajian-emosional.form')
    ->where('no_rawat', '.*');
Route::post('/pengkajian-gangguan-emosional/store', [\App\Http\Controllers\PasienKamarInap\PengkajianGangguanEmosionalController::class, 'store'])
    ->name('ranap.pengkajian-emosional.store');

