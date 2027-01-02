<?php

namespace App\Http\Controllers\JM;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\CacheService;

class JMBpjsController extends Controller
{
    protected $cacheService;

    public $tindakanDikecualikan = [
        'Nebulizer (RJ)',
        'Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan',
        'Tindakan Ganti Balutan Dokter Spesialis',
        'Tonometri',
        'Audiometri (Dokter Spesialis)',
        'Injeksi obat SC (Lovenox dan sejenisnya)',
        'Pasang NGT / Selang Lambung (Dokter Spesialis)',
        'Tindakan Ekstubasi dr. Radin Intan Sp.AN',
        'Fisioterapi TENS',
        'Irigasi Telinga',
        'Telenasolaringoskopi',
        // tambahkan nama/keyword tindakan lain di sini
    ];

    // List Template dari Gambar (bisa ditambahkan 'id_khanza' nya nanti jika auto-match meleset)
    public $templateJM = [
        ['kode' => 'SP1', 'nama' => 'dr. Astri Pinilih, Sp.A', 'id_khanza' => 'D0000138'],
        ['kode' => 'FG1', 'nama' => 'Agung Rangga Dinata', 'id_khanza' => '0518010327'],
        ['kode' => 'U1', 'nama' => 'Mohamad Farhan, dr', 'id_khanza' => 'D0000113'],
        ['kode' => 'SP2', 'nama' => 'Nindya Sari Diajeng Larasati, dr, SpJP', 'id_khanza' => 'D0000136'],
        ['kode' => 'SP3', 'nama' => 'Ali Imran Yusuf, dr, Sp.PD, KGEH', 'id_khanza' => 'D0000012'],
        ['kode' => 'OK1', 'nama' => 'M. Amirudin', 'id_khanza' => '1212010202'],
        ['kode' => 'U2', 'nama' => 'Andi Nurlela Wulandari, dr', 'id_khanza' => 'D0000033'],
        ['kode' => 'U3', 'nama' => 'Arly Fadhilah Arief, dr', 'id_khanza' => 'D0000099'],
        ['kode' => 'SP4', 'nama' => 'Ansorulloh, dr, Sp.THT.KL M.Kes', 'id_khanza' => 'D0000043'],
        ['kode' => 'U4', 'nama' => 'Arief Yulizar, dr', 'id_khanza' => 'D0000005'],
        ['kode' => 'SP5', 'nama' => 'Arman Sanun, dr, SpOG', 'id_khanza' => 'D0000032'],
        ['kode' => 'U27', 'nama' => 'Arya Pandu Astaguna, dr', 'id_khanza' => 'D0000137'],
        ['kode' => 'SWL3', 'nama' => 'Astika Septiyani', 'id_khanza' => '0512010199'],
        ['kode' => 'U5', 'nama' => 'Hendro Prasetiyo, dr', 'id_khanza' => 'D0000112'],
        ['kode' => 'U6', 'nama' => 'Azizha Risa Luthfia, dr', 'id_khanza' => 'D0000074'],
        ['kode' => 'AD1', 'nama' => 'Nisaa Qolbi', 'id_khanza' => '12041999'],
        ['kode' => 'SP6', 'nama' => 'Bobby Setiawan, dr, Sp.THT-KL', 'id_khanza' => 'D0000110'],
        ['kode' => 'SWL1', 'nama' => 'Dani', 'id_khanza' => '88888'],
        ['kode' => 'SP7', 'nama' => 'Dewi Aron Listyanti, dr, SpB', 'id_khanza' => 'D0000042'],
        ['kode' => 'U7', 'nama' => 'Sella Kintania Sari, dr', 'id_khanza' => 'D0000126'],
        ['kode' => 'OK2', 'nama' => 'Dony Marlindo, S.Kep', 'id_khanza' => '1212121'],
        ['kode' => 'SP8', 'nama' => 'Lusiana Jeannette Ciptoyuwono, dr, Sp.KJ', 'id_khanza' => 'D0000132'],
        ['kode' => 'OK3', 'nama' => 'Dwi Oktariadi', 'id_khanza' => '08994010078'],
        ['kode' => 'SP9', 'nama' => 'Muhammad Aljauza Asmarantaka, dr, Sp.JP', 'id_khanza' => 'D0000130'],
        ['kode' => 'SP10', 'nama' => 'Eddy Marudut Sitompul, dr, SpOT, FICS', 'id_khanza' => 'D0000014'],
        ['kode' => 'SP11', 'nama' => 'Muhammad Aditya, dr, SpJP.M.Epid', 'id_khanza' => 'D0000109'],
        ['kode' => 'SP12', 'nama' => 'Samuel Marco Halomoan, dr, SpB', 'id_khanza' => 'D0000106'],
        ['kode' => 'U8', 'nama' => 'Evi Febriana Lubis, dr', 'id_khanza' => 'D0000034'],
        ['kode' => 'SP13', 'nama' => 'Exsa Hadibrata, Dr. dr. Sp.U', 'id_khanza' => 'D0000054'],
        ['kode' => 'U9', 'nama' => 'Fitrinda Soniya, dr', 'id_khanza' => 'D0000134'],
        ['kode' => 'FG2', 'nama' => 'Farah, Amd', 'id_khanza' => '10104020181'],
        ['kode' => 'SP14', 'nama' => 'Farida Oktarina, dr, Sp.M', 'id_khanza' => 'D0000072'],
        ['kode' => 'SP15', 'nama' => 'Chicy Widya Morfi, dr, SpP', 'id_khanza' => 'D0000105'],
        ['kode' => 'SP16', 'nama' => 'Indri Windarti, dr, Sp.PA', 'id_khanza' => 'D0000133'],
        ['kode' => 'SP17', 'nama' => 'Shintia Putri Wulandari, dr, Sp.THT-KL', 'id_khanza' => 'D0000111'],
        ['kode' => 'OK4', 'nama' => 'Harsono', 'id_khanza' => '0613010215'],
        ['kode' => 'U25', 'nama' => 'Senja Nurhayati, dr', 'id_khanza' => 'D0000121'],
        ['kode' => 'HD1', 'nama' => 'HD Andan', 'id_khanza' => ''],
        ['kode' => 'HD2', 'nama' => 'HD Bayu', 'id_khanza' => ''],
        ['kode' => 'HD3', 'nama' => 'HD Danu', 'id_khanza' => '1115010262'],
        ['kode' => 'HD4', 'nama' => 'HD Ferdian', 'id_khanza' => ''],
        ['kode' => 'HD5', 'nama' => 'HD Kus', 'id_khanza' => '09964020055'],
        ['kode' => 'HD6', 'nama' => 'HD Lili', 'id_khanza' => '305010136'],
        ['kode' => 'HD7', 'nama' => 'HD M. Dwi', 'id_khanza' => ''],
        ['kode' => 'HD8', 'nama' => 'HD Mala', 'id_khanza' => '597010062'],
        ['kode' => 'HD9', 'nama' => 'HD Ade Supriatna', 'id_khanza' => '1001020099'],
        ['kode' => 'HD10', 'nama' => 'HD Yopi', 'id_khanza' => '319010344'],
        ['kode' => 'HD11', 'nama' => 'HD Ria', 'id_khanza' => '511010183'],
        ['kode' => 'HD12', 'nama' => 'HD Ronal', 'id_khanza' => '914010245'],
        ['kode' => 'HD13', 'nama' => 'HD Sabtina', 'id_khanza' => '907010151'],
        ['kode' => 'HD14', 'nama' => 'HD Sumo', 'id_khanza' => '309010165'],
        ['kode' => 'HD15', 'nama' => 'HD Sutriyanti', 'id_khanza' => '30501035'],
        ['kode' => 'HD16', 'nama' => 'HD Vina', 'id_khanza' => '209010160'],
        ['kode' => 'SP18', 'nama' => 'Henidekasari, dr, SpOG', 'id_khanza' => 'D0000062'],
        ['kode' => 'SP19', 'nama' => 'Hotmen Sijabat, dr, SpPD', 'id_khanza' => 'D0000038'],
        ['kode' => 'SP20', 'nama' => 'Lydia Theresia Tampubolon, dr, M.Ked(PD). Sp', 'id_khanza' => 'D0000107'],
        ['kode' => 'U11', 'nama' => 'Ilham Wijaya Kusuma, dr', 'id_khanza' => 'D0000056'],
        ['kode' => 'SP21', 'nama' => 'Tresa ivani Saskia, dr, Sp.M', 'id_khanza' => 'D0000128'],
        ['kode' => 'OK5', 'nama' => 'Nailul Istiqomah, A.Md An', 'id_khanza' => '1616161'],
        ['kode' => 'SP22', 'nama' => 'Karyanto, dr, Sp Rad', 'id_khanza' => 'D0000017'],
        ['kode' => 'SP23', 'nama' => 'Rizqi Adhelia, dr, SpAN', 'id_khanza' => 'D0000045'],
        ['kode' => 'SP51', 'nama' => 'Kristina Yuniasih, dr, Sp.M', 'id_khanza' => 'D0000129'],
        ['kode' => 'SP24', 'nama' => 'Romi Saputra, dr, SpB', 'id_khanza' => 'D0000100'],
        ['kode' => 'SP25', 'nama' => 'Lily Hayati, dr, Sp. A', 'id_khanza' => 'D0000082'],
        ['kode' => 'SP26', 'nama' => 'Lukna Alinda Putri, Drg', 'id_khanza' => 'D0000061'],
        ['kode' => 'U12', 'nama' => 'Aditya Rustami, dr', 'id_khanza' => 'D0000127'],
        ['kode' => 'SWL2', 'nama' => 'Indah Lestriana', 'id_khanza' => '0214010227'],
        ['kode' => 'SP27', 'nama' => 'Nanang Suhana, dr, Sp.THT-KL', 'id_khanza' => 'D0000051'],
        ['kode' => 'U26', 'nama' => 'Asyraf Vivaldi Wardoyo, dr', 'id_khanza' => 'D0000122'],
        ['kode' => 'SP28', 'nama' => 'Muhammad Nasrulloh, dr, SpOT', 'id_khanza' => 'D0000044'],
        ['kode' => 'OK6', 'nama' => 'Ndang', 'id_khanza' => '0521.01.0553'],
        ['kode' => 'U13', 'nama' => 'Caesaria Sinta Zuya, dr', 'id_khanza' => 'D0000140'],
        ['kode' => 'SP29', 'nama' => 'Rahmilasari Mujitaba, dr, Sp.DV', 'id_khanza' => 'D0000114'],
        ['kode' => 'U14', 'nama' => 'Nona Fitria Tu, dr', 'id_khanza' => 'D0000048'],
        ['kode' => 'SP30', 'nama' => 'Nur Fahmi Fauziah, Drg', 'id_khanza' => 'D0000047'],
        ['kode' => 'SP31', 'nama' => 'Chairil Makky, dr, Sp.PD,FINASIM', 'id_khanza' => 'D0000115'],
        ['kode' => 'SP32', 'nama' => 'Tegar Dwi Prakoso N, dr, SpOG', 'id_khanza' => 'D0000125'],
        ['kode' => 'U15', 'nama' => 'Oktafany, dr', 'id_khanza' => 'D0000009'],
        ['kode' => 'OK7', 'nama' => 'Pebriyudin', 'id_khanza' => '511010185'],
        ['kode' => 'SP33', 'nama' => 'Pirma Hutauruk, dr, SpB FINACS', 'id_khanza' => 'D0000018'],
        ['kode' => 'AD3', 'nama' => 'Putu', 'id_khanza' => '5191004'],
        ['kode' => 'SP34', 'nama' => 'Radin Intan Edilla Sini, dr, SpAn.M.Kes', 'id_khanza' => 'D0000039'],
        ['kode' => 'FG3', 'nama' => 'Resi Resiana', 'id_khanza' => '0817010312'],
        ['kode' => 'U16', 'nama' => 'Rifkia Izza Maarits, dr', 'id_khanza' => 'D0000068'],
        ['kode' => 'SP35', 'nama' => 'Rina Dewi Yustiani, dr, Sp.PD.', 'id_khanza' => 'D0000028'],
        ['kode' => 'U17', 'nama' => 'Rino Yoga Okdiansyah, dr', 'id_khanza' => 'D0000065'],
        ['kode' => 'SP36', 'nama' => 'Riona Sari, dr, M.Sc, Sp.A', 'id_khanza' => 'D0000064'],
        ['kode' => 'U18', 'nama' => 'Rizky Madiyya Taqwin, dr', 'id_khanza' => 'D0000053'],
        ['kode' => 'SP37', 'nama' => 'Roezwir Azhary, dr, SpS', 'id_khanza' => 'D0000019'],
        ['kode' => 'SP38', 'nama' => 'Rolis Anggi Wuriyanti, drg, Sp.P.M', 'id_khanza' => 'D0000073'],
        ['kode' => 'SP39', 'nama' => 'M. Hamka Maha Putra, drg, Sp.BM', 'id_khanza' => 'D0000135'],
        ['kode' => 'SP40', 'nama' => 'Ruskandi Martaatmadja, dr, SpA', 'id_khanza' => 'D0000020'],
        ['kode' => 'U19', 'nama' => 'Sabdo Mulyawan, dr', 'id_khanza' => 'D0000008'],
        ['kode' => 'SP41', 'nama' => 'Sanjoto Santibudi, dr, Sp.KFR', 'id_khanza' => 'D0000030'],
        ['kode' => 'U20', 'nama' => 'Puji Indah Permatasari, dr', 'id_khanza' => 'D0000098'],
        ['kode' => 'SP42', 'nama' => 'Sariningsih, dr, Sp.S', 'id_khanza' => 'D0000071'],
        ['kode' => 'SP43', 'nama' => 'Soelistyowati, dr, Sp.A', 'id_khanza' => 'D0000021'],
        ['kode' => 'SP44', 'nama' => 'Vandy Ikra, dr, Sp.B', 'id_khanza' => 'D0000139'],
        ['kode' => 'OK8', 'nama' => 'Srie Wartono', 'id_khanza' => '1414141'],
        ['kode' => 'OK9', 'nama' => 'Sudrajat, SST', 'id_khanza' => '131313'],
        ['kode' => 'SP45', 'nama' => 'Sukarti, dr, Sp.P', 'id_khanza' => 'D0000046'],
        ['kode' => 'AD4', 'nama' => 'Sumaryono', 'id_khanza' => '406010145'],
        ['kode' => 'SP46', 'nama' => 'Arief Budiman, dr, SpOG', 'id_khanza' => 'D0000103'],
        ['kode' => 'HD17', 'nama' => 'Tarmono', 'id_khanza' => '394020030'],
        ['kode' => 'OK10', 'nama' => 'Suwarno', 'id_khanza' => '151515'],
        ['kode' => 'SP47', 'nama' => 'Syahril Syahsir, dr, Sp B', 'id_khanza' => 'D0000022'],
        ['kode' => 'U21', 'nama' => 'Syamsu Ramadhan, dr', 'id_khanza' => 'D0000007'],
        ['kode' => 'SP48', 'nama' => 'Tiara Annisa Navis, dr,Sp.PD', 'id_khanza' => 'D0000123'],
        ['kode' => 'AD5', 'nama' => 'Tomi', 'id_khanza' => '101010'],
        ['kode' => 'OK11', 'nama' => 'M Tri Muflihin', 'id_khanza' => '1209010171'],
        ['kode' => 'FG4', 'nama' => 'Waryanti', 'id_khanza' => '05084010153'],
        ['kode' => 'U22', 'nama' => 'Widi Prabanta Manungka, dr', 'id_khanza' => 'D0000011'],
        ['kode' => 'U23', 'nama' => 'Widya Emiliana, dr', 'id_khanza' => 'D0000049'],
        ['kode' => 'SP49', 'nama' => 'Yarfiliina, Drg', 'id_khanza' => 'D0000076'],
        ['kode' => 'U24', 'nama' => 'Syahrul Hamidi Nasution, dr, M.Ep', 'id_khanza' => 'D0000094'],
        ['kode' => 'SP50', 'nama' => 'M. Zulkarnain Hussein, dr, SpOG', 'id_khanza' => 'D0000016'],
        ['kode' => 'FG5', 'nama' => 'Rahma Idhanani', 'id_khanza' => '0106010608'],
        ['kode' => 'SP52', 'nama' => 'Rahmi Ulfa, dr, Sp.N', 'id_khanza' => 'D0000117'],
        ['kode' => 'U28', 'nama' => 'Tazsya Fatimah Taufik, dr', 'id_khanza' => 'D0000090'],
        ['kode' => 'OK12', 'nama' => 'Verina SDA', 'id_khanza' => '0914010246'],
        ['kode' => 'OK13', 'nama' => 'Yudi Efranto', 'id_khanza' => '0516010265'],
        ['kode' => 'HD18', 'nama' => 'HD Sayu Putu', 'id_khanza' => '0603010118'],
        ['kode' => 'SP53', 'nama' => 'Arief Rahman, dr,Sp.A', 'id_khanza' => 'D0000124'],
        ['kode' => 'SP54', 'nama' => 'Arini Patriheryanti, dr, Sp.KFR', 'id_khanza' => 'D0000119'],
        ['kode' => 'FG6', 'nama' => 'Tiara Feviantiha', 'id_khanza' => '19960223'],
        ['kode' => 'FG7', 'nama' => 'Vega Aurrillia Putri', 'id_khanza' => '0224010675'],
        ['kode' => 'FG8', 'nama' => 'Aini Raymentan Bakhri', 'id_khanza' => '1802086108980001'],
        ['kode' => 'FG9', 'nama' => 'Utha Aprisa', 'id_khanza' => '1802054204000003'],
        ['kode' => 'FG10', 'nama' => 'Andri Oktavian', 'id_khanza' => '1802081010970003'],
    ];

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function index(Request $request, $isApi = false)
    {
        $rawDokterAnakFallback = "CASE WHEN operasi.dokter_anak IN ('', '-', '0') AND LOWER(paket_operasi.nm_perawatan) LIKE '%persalinan spontan%' THEN (SELECT rawat_inap_dr.kd_dokter FROM rawat_inap_dr JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw JOIN dokter d2 ON rawat_inap_dr.kd_dokter = d2.kd_dokter JOIN spesialis ON d2.kd_sps = spesialis.kd_sps WHERE rawat_inap_dr.no_rawat = operasi.no_rawat AND spesialis.nm_sps LIKE '%Anak%' AND jns_perawatan_inap.nm_perawatan LIKE '%Visite Dokter Spesialis%' LIMIT 1) ELSE operasi.dokter_anak END";
        $actionCari = '/jm-bpjs';
        $dokter = $this->cacheService->getDokter();
        $penjab = $this->cacheService->getPenjab();

        $cariNomor = $request->cariNomor;
        $tanggl1 = $request->tgl1 ?? date('Y-m-01');
        $tanggl2 = $request->tgl2 ?? date('Y-m-t');
        $kdDokter = ($request->input('kdDokter')  == null) ? "" : explode(',', $request->input('kdDokter'));

        $dcFilterRanap = function($query) {
            $query->where(function($q) {
                $q->where('jns_perawatan_inap.nm_perawatan', '!=', 'Pasang dan Lepas DC')
                  ->orWhere(function($sub) {
                      $sub->where('jns_perawatan_inap.nm_perawatan', 'Pasang dan Lepas DC')
                          ->whereExists(function($sq) {
                              $sq->select(DB::raw(1))
                                 ->from('spesialis')
                                 ->whereColumn('spesialis.kd_sps', 'dokter.kd_sps')
                                 ->where('spesialis.nm_sps', 'like', '%UMUM%');
                          });
                  });
            });
        };

        $dcFilterRalan = function($query) {
            // Pasang dan Lepas DC di rawat jalan dokter spesialis juga dapat
            // Jadi filter ini dikosongkan untuk ralan
            $query->whereRaw('1 = 1');
        };

        // 1. Query rawat_jl_dr (Dokter Saja)
        $queryDr = DB::table('pasien')
        ->select(
            DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END as kd_dokter"),
            DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
            DB::raw("SUM(CASE WHEN rawat_jl_dr.kd_dokter IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%USG Kebidanan%' AND jns_perawatan.nm_perawatan NOT LIKE '%(RSBW)%' THEN (CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Spesialis%' AND jns_perawatan.nm_perawatan LIKE '%Diskon 50%' THEN LEAST(CASE WHEN rawat_jl_dr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END, 50000) WHEN rawat_jl_dr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END) * 0.5 WHEN rawat_jl_dr.kd_dokter IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%Ultrasonografi (USG)%' THEN 45000 ELSE (CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Spesialis%' AND jns_perawatan.nm_perawatan LIKE '%Diskon 50%' THEN LEAST(CASE WHEN rawat_jl_dr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END, 50000) WHEN rawat_jl_dr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END) END) as total_ralan")
        )
        ->join('reg_periksa','reg_periksa.no_rkm_medis','=','pasien.no_rkm_medis')
        ->join('rawat_jl_dr','reg_periksa.no_rawat','=','rawat_jl_dr.no_rawat')
        ->join('dokter','rawat_jl_dr.kd_dokter','=','dokter.kd_dokter')
        ->join('jns_perawatan','rawat_jl_dr.kd_jenis_prw','=','jns_perawatan.kd_jenis_prw')
        ->join('poliklinik','reg_periksa.kd_poli','=','poliklinik.kd_poli')
        ->join('penjab','reg_periksa.kd_pj','=','penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->whereRaw("NOT ((LOWER(jns_perawatan.nm_perawatan) LIKE '%on call dokter jaga%' OR LOWER(jns_perawatan.nm_perawatan) LIKE '%on call service dokter jaga%') AND EXISTS (SELECT 1 FROM spesialis sp WHERE sp.kd_sps = dokter.kd_sps AND UPPER(TRIM(sp.nm_sps)) NOT LIKE '%UMUM%' AND TRIM(sp.nm_sps) != '-' AND TRIM(sp.nm_sps) != ''))")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ( $kdDokter) {
            if ($kdDokter) {
                $query->whereIn(DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END"), $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->whereNotExists(function($q) {
            $q->select(DB::raw(1))
                ->from('operasi')
                ->whereColumn('operasi.no_rawat', 'rawat_jl_dr.no_rawat')
                ->whereColumn('operasi.operator1', 'rawat_jl_dr.kd_dokter');
        })
        ->where($dcFilterRalan)
        ->groupBy(
            DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END"),
            DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END")
        );

        // 2. Query rawat_jl_drpr (Dokter & Paramedis) - Ambil tarif dokternya saja
        $queryDrPr = DB::table('pasien')
        ->select(
            DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END as kd_dokter"),
            DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
            DB::raw("SUM(CASE WHEN rawat_jl_drpr.kd_dokter IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%USG Kebidanan%' AND jns_perawatan.nm_perawatan NOT LIKE '%(RSBW)%' THEN (CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Spesialis%' AND jns_perawatan.nm_perawatan LIKE '%Diskon 50%' THEN LEAST(CASE WHEN rawat_jl_drpr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') THEN jns_perawatan.tarif_tindakandr ELSE rawat_jl_drpr.tarif_tindakandr END, 50000) WHEN rawat_jl_drpr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) ELSE rawat_jl_drpr.tarif_tindakandr END) * 0.5 WHEN rawat_jl_drpr.kd_dokter IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%Ultrasonografi (USG)%' THEN 45000 ELSE (CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Spesialis%' AND jns_perawatan.nm_perawatan LIKE '%Diskon 50%' THEN LEAST(CASE WHEN rawat_jl_drpr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') THEN jns_perawatan.tarif_tindakandr ELSE rawat_jl_drpr.tarif_tindakandr END, 50000) WHEN rawat_jl_drpr.kd_jenis_prw IN ('RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072') OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) ELSE rawat_jl_drpr.tarif_tindakandr END) END) as total_ralan")
        )
        ->join('reg_periksa','reg_periksa.no_rkm_medis','=','pasien.no_rkm_medis')
        ->join('rawat_jl_drpr','reg_periksa.no_rawat','=','rawat_jl_drpr.no_rawat')
        ->join('jns_perawatan','rawat_jl_drpr.kd_jenis_prw','=','jns_perawatan.kd_jenis_prw')
        ->join('dokter','rawat_jl_drpr.kd_dokter','=','dokter.kd_dokter')
        ->join('poliklinik','reg_periksa.kd_poli','=','poliklinik.kd_poli')
        ->join('penjab','reg_periksa.kd_pj','=','penjab.kd_pj')
        ->join('petugas','rawat_jl_drpr.nip','=','petugas.nip')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->whereRaw("NOT ((LOWER(jns_perawatan.nm_perawatan) LIKE '%on call dokter jaga%' OR LOWER(jns_perawatan.nm_perawatan) LIKE '%on call service dokter jaga%') AND EXISTS (SELECT 1 FROM spesialis sp WHERE sp.kd_sps = dokter.kd_sps AND UPPER(TRIM(sp.nm_sps)) NOT LIKE '%UMUM%' AND TRIM(sp.nm_sps) != '-' AND TRIM(sp.nm_sps) != ''))")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ( $kdDokter) {
            if ($kdDokter) {
                $query->whereIn(DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END"), $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->whereNotExists(function($q) {
            $q->select(DB::raw(1))
                ->from('operasi')
                ->whereColumn('operasi.no_rawat', 'rawat_jl_drpr.no_rawat')
                ->whereColumn('operasi.operator1', 'rawat_jl_drpr.kd_dokter');
        })
        ->where($dcFilterRalan)
        ->groupBy(
            DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END"),
            DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END")
        );

        // 2b. Query periksa_radiologi Ralan - PJ Radiologi (tarif_tindakan_dokter)
        $queryRadRalan = DB::table('periksa_radiologi')
        ->select(
            'periksa_radiologi.kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(periksa_radiologi.tarif_tindakan_dokter) as total_ralan")
        )
        ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_radiologi.kd_dokter', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_radiologi.kd_dokter', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('periksa_radiologi.kd_dokter', 'dokter.nm_dokter');

        // 2c. Query periksa_radiologi Ralan - Perujuk (tarif_perujuk)
        $queryRadPerujukRalan = DB::table('periksa_radiologi')
        ->select(
            'periksa_radiologi.dokter_perujuk as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(periksa_radiologi.tarif_perujuk) as total_ralan")
        )
        ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_radiologi.dokter_perujuk', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where('periksa_radiologi.tarif_perujuk', '>', 0)
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_radiologi.dokter_perujuk', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('periksa_radiologi.dokter_perujuk', 'dokter.nm_dokter');

        // 2d. Query periksa_lab Lab PA Ralan - JM Perujuk (tarif_perujuk)
        $queryLabPerujukRalan = DB::table('periksa_lab')
        ->select(
            'periksa_lab.dokter_perujuk as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(CASE 
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_perujuk 
                ELSE periksa_lab.tarif_perujuk 
            END) as total_ralan")
        )
        ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_lab.dokter_perujuk', '=', 'dokter.kd_dokter')
        ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where('jns_perawatan_lab.kategori', 'PA')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where('periksa_lab.dokter_perujuk', 'D0000133')
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_lab.dokter_perujuk', $kdDokter);
        })
        ->groupBy('periksa_lab.dokter_perujuk', 'dokter.nm_dokter');

        // 2e. Query periksa_lab Lab PA Ralan - JM PJ Lab (tarif_tindakan_dokter)
        $queryLabDokterRalan = DB::table('periksa_lab')
        ->select(
            'periksa_lab.kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(CASE 
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_tindakan_dokter 
                ELSE periksa_lab.tarif_tindakan_dokter 
            END) as total_ralan")
        )
        ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_lab.kd_dokter', '=', 'dokter.kd_dokter')
        ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where('jns_perawatan_lab.kategori', 'PA')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_lab.kd_dokter', $kdDokter);
        })
        ->groupBy('periksa_lab.kd_dokter', 'dokter.nm_dokter');

        // 3. Query rawat_inap_dr (Ranap Dokter Saja) & rawat_inap_drpr (Ranap Dokter & Paramedis) - processed in PHP
        $rawRanapDr = DB::table('rawat_inap_dr')
            ->select(
                'rawat_inap_dr.no_rawat',
                'rawat_inap_dr.kd_jenis_prw',
                DB::raw("CASE WHEN rawat_inap_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_dr.kd_dokter) END as kd_dokter"),
                DB::raw("CASE WHEN rawat_inap_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_inap_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
                'jns_perawatan_inap.nm_perawatan',
                DB::raw("CASE WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 ELSE jns_perawatan_inap.tarif_tindakandr END as tarif_master"),
                DB::raw("CASE WHEN rawat_inap_dr.kd_dokter = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_dr.kso > 0 THEN rawat_inap_dr.kso ELSE rawat_inap_dr.tarif_tindakandr END) ELSE rawat_inap_dr.tarif_tindakandr END as tarif_transaksi"),
                'rawat_inap_dr.tgl_perawatan',
                'rawat_inap_dr.jam_rawat',
                'penjab.png_jawab as png_jawab'
            )
            ->join('reg_periksa', 'rawat_inap_dr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_dr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('dokter', 'rawat_inap_dr.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
            ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
                $sub->select(DB::raw(1))
                    ->from('bayar_piutang')
                    ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                    ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
            })
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien')
                    ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                    ->where('piutang_pasien.status', 'Lunas');
            });

        $rawRanapDrPr = DB::table('rawat_inap_drpr')
            ->select(
                'rawat_inap_drpr.no_rawat',
                'rawat_inap_drpr.kd_jenis_prw',
                DB::raw("CASE WHEN rawat_inap_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_drpr.kd_dokter) END as kd_dokter"),
                DB::raw("CASE WHEN rawat_inap_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_inap_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
                'jns_perawatan_inap.nm_perawatan',
                DB::raw("CASE WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 ELSE jns_perawatan_inap.tarif_tindakandr END as tarif_master"),
                DB::raw("CASE WHEN rawat_inap_drpr.kd_dokter = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_drpr.kso > 0 THEN rawat_inap_drpr.kso ELSE rawat_inap_drpr.tarif_tindakandr END) ELSE rawat_inap_drpr.tarif_tindakandr END as tarif_transaksi"),
                'rawat_inap_drpr.tgl_perawatan',
                'rawat_inap_drpr.jam_rawat',
                'penjab.png_jawab as png_jawab'
            )
            ->join('reg_periksa', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('dokter', 'rawat_inap_drpr.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
            ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
                $sub->select(DB::raw(1))
                    ->from('bayar_piutang')
                    ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                    ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
            })
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien')
                    ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                    ->where('piutang_pasien.status', 'Lunas');
            });

        $rawRanapJlDr = DB::table('rawat_jl_dr')
            ->select(
                'rawat_jl_dr.no_rawat',
                'rawat_jl_dr.kd_jenis_prw',
                DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END as kd_dokter"),
                DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
                'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 ELSE jns_perawatan.tarif_tindakandr END as tarif_master"),
                DB::raw("CASE WHEN rawat_jl_dr.kd_dokter = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_jl_dr.kso > 0 THEN rawat_jl_dr.kso WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END as tarif_transaksi"),
                'rawat_jl_dr.tgl_perawatan',
                'rawat_jl_dr.jam_rawat',
                'penjab.png_jawab as png_jawab'
            )
            ->join('reg_periksa', 'rawat_jl_dr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_dr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('dokter', 'rawat_jl_dr.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
            ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
                $sub->select(DB::raw(1))
                    ->from('bayar_piutang')
                    ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                    ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
            })
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien')
                    ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                    ->where('piutang_pasien.status', 'Lunas');
            });

        $rawRanapJlDrPr = DB::table('rawat_jl_drpr')
            ->select(
                'rawat_jl_drpr.no_rawat',
                'rawat_jl_drpr.kd_jenis_prw',
                DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END as kd_dokter"),
                DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'Andi Nurlela Wulandari, dr' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'Chairil Makky, dr, Sp.PD,FINASIM' ELSE dokter.nm_dokter END as nm_dokter"),
                'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 ELSE jns_perawatan.tarif_tindakandr END as tarif_master"),
                DB::raw("CASE WHEN rawat_jl_drpr.kd_dokter = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_jl_drpr.kso > 0 THEN rawat_jl_drpr.kso ELSE rawat_jl_drpr.tarif_tindakandr END) ELSE rawat_jl_drpr.tarif_tindakandr END as tarif_transaksi"),
                'rawat_jl_drpr.tgl_perawatan',
                'rawat_jl_drpr.jam_rawat',
                'penjab.png_jawab as png_jawab'
            )
            ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('dokter', 'rawat_jl_drpr.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
            ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
                $sub->select(DB::raw(1))
                    ->from('bayar_piutang')
                    ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                    ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
            })
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien')
                    ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                    ->where('piutang_pasien.status', 'Lunas');
            });

        if ($kdDokter) {
            $rawRanapDr->whereIn(DB::raw("CASE WHEN rawat_inap_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_dr.kd_dokter) END"), $kdDokter);
            $rawRanapDrPr->whereIn(DB::raw("CASE WHEN rawat_inap_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_drpr.kd_dokter) END"), $kdDokter);
            $rawRanapJlDr->whereIn(DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END"), $kdDokter);
            $rawRanapJlDrPr->whereIn(DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END"), $kdDokter);
        }

        if ($cariNomor) {
            $searchClosure = function ($q) use ($cariNomor) {
                $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                  ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                  ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
            };
            $rawRanapDr->where($searchClosure);
            $rawRanapDrPr->where($searchClosure);
            $rawRanapJlDr->where($searchClosure);
            $rawRanapJlDrPr->where($searchClosure);
        }

        $rawRanapDr->where($dcFilterRanap);
        $rawRanapDrPr->where($dcFilterRanap);
        $rawRanapJlDr->where($dcFilterRalan);
        $rawRanapJlDrPr->where($dcFilterRalan);

        $rawDetails = $rawRanapDr->unionAll($rawRanapDrPr)->unionAll($rawRanapJlDr)->unionAll($rawRanapJlDrPr)->get()->sortBy(function($item) {
            return ($item->tgl_perawatan ?? '9999-12-31') . ' ' . ($item->jam_rawat ?? '23:59:59');
        })->values();
        $calculatedRanapData = collect();

        if ($rawDetails->count() > 0) {
            $noRawats = $rawDetails->pluck('no_rawat')->unique()->toArray();

            // Filter out transactions from previous stay periods when a patient has a multi-period stay (with a gap > 1 day)
            $multiStayStarts = [];
            $allKamars = DB::table('kamar_inap')
                ->whereIn('no_rawat', $noRawats)
                ->orderBy('tgl_masuk', 'asc')
                ->get()
                ->groupBy('no_rawat');

            foreach ($allKamars as $nr => $kList) {
                if ($kList->count() > 1) {
                    $latestGapIndex = -1;
                    for ($i = 1; $i < $kList->count(); $i++) {
                        $prevExit = strtotime($kList[$i-1]->tgl_keluar);
                        $currEntry = strtotime($kList[$i]->tgl_masuk);
                        if (($currEntry - $prevExit) > 86400) { // Gap > 1 day
                            $latestGapIndex = $i;
                        }
                    }
                    if ($latestGapIndex !== -1) {
                        $multiStayStarts[$nr] = date('Y-m-d', strtotime($kList[$latestGapIndex]->tgl_masuk));
                    }
                }
            }

            // Pasien operasi (tgl_bayar >= 2026-12-24) dikecualikan dari filter jeda kamar > 1 hari agar konsultasi pra-operasi tetap dibayar
            if (!empty($multiStayStarts)) {
                $opMultiRawats = DB::table('operasi')
                    ->join('bayar_piutang', 'operasi.no_rawat', '=', 'bayar_piutang.no_rawat')
                    ->whereIn('operasi.no_rawat', array_keys($multiStayStarts))
                    ->where('bayar_piutang.tgl_bayar', '>=', '2026-12-24')
                    ->distinct()
                    ->pluck('operasi.no_rawat');
                foreach ($opMultiRawats as $opNr) {
                    unset($multiStayStarts[$opNr]);
                }
            }

            $operatedDocs = DB::table('operasi')
                ->whereIn('operasi.no_rawat', $noRawats)
                ->leftJoin('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
                ->leftJoin('dokter', 'operasi.operator1', '=', 'dokter.kd_dokter')
                ->leftJoin('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->select('operasi.no_rawat', 'operasi.operator1', 'operasi.dokter_anestesi', DB::raw("($rawDokterAnakFallback) as dokter_anak"), 'operasi.dokter_umum', 'spesialis.nm_sps as operator1_nmsps')
                ->get();

            $operators = [];
            $surgeryDoctors = [];
            $operatorSpecialties = [];
            foreach ($operatedDocs as $op) {
                if ($op->operator1) {
                    $operators[$op->no_rawat][$op->operator1] = true;
                    $surgeryDoctors[$op->no_rawat][$op->operator1] = true;
                    if ($op->operator1_nmsps && $op->operator1_nmsps != 'UMUM') {
                        $operatorSpecialties[$op->no_rawat][] = $op->operator1_nmsps;
                    }
                }
                if ($op->dokter_anestesi && $op->dokter_anestesi != '-') {
                    $surgeryDoctors[$op->no_rawat][$op->dokter_anestesi] = true;
                }
                if ($op->dokter_anak && $op->dokter_anak != '-') {
                    $surgeryDoctors[$op->no_rawat][$op->dokter_anak] = true;
                }
            }

            if (!empty($operatorSpecialties)) {
                $sameSpecialtyDocs = DB::table('dokter')
                    ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                    ->whereIn('spesialis.nm_sps', collect($operatorSpecialties)->flatten()->unique()->toArray())
                    ->where('spesialis.nm_sps', '!=', 'UMUM')
                    ->select('dokter.kd_dokter', 'spesialis.nm_sps')
                    ->get();
                    
                foreach ($operatorSpecialties as $rawatNo => $spsList) {
                    foreach ($sameSpecialtyDocs as $doc) {
                        if (in_array($doc->nm_sps, $spsList)) {
                            $surgeryDoctors[$rawatNo][$doc->kd_dokter] = true;
                        }
                    }
                }
            }

            
            $visitsDr = DB::table('rawat_inap_dr')
                ->join('dokter', 'rawat_inap_dr.kd_dokter', '=', 'dokter.kd_dokter')
                ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->join('jns_perawatan_inap', 'rawat_inap_dr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->whereIn('rawat_inap_dr.no_rawat', $noRawats)
                ->where('spesialis.nm_sps', '!=', 'UMUM')
                ->where(function($q) {
                    $q->where(function($q2) {
                        $q2->where('jns_perawatan_inap.nm_perawatan', 'like', '%visite%')
                           ->where('jns_perawatan_inap.nm_perawatan', 'not like', '%visite hd%');
                    })
                    ->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%konsultasi%');
                })
                ->select('rawat_inap_dr.no_rawat', DB::raw('TRIM(rawat_inap_dr.kd_dokter) as kd_dokter'), 'rawat_inap_dr.tgl_perawatan', 'jns_perawatan_inap.nm_perawatan');

            $visitsDrPr = DB::table('rawat_inap_drpr')
                ->join('dokter', 'rawat_inap_drpr.kd_dokter', '=', 'dokter.kd_dokter')
                ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->whereIn('rawat_inap_drpr.no_rawat', $noRawats)
                ->where('spesialis.nm_sps', '!=', 'UMUM')
                ->where(function($q) {
                    $q->where(function($q2) {
                        $q2->where('jns_perawatan_inap.nm_perawatan', 'like', '%visite%')
                           ->where('jns_perawatan_inap.nm_perawatan', 'not like', '%visite hd%');
                    })
                    ->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%konsultasi%');
                })
                ->select('rawat_inap_drpr.no_rawat', DB::raw('TRIM(rawat_inap_drpr.kd_dokter) as kd_dokter'), 'rawat_inap_drpr.tgl_perawatan', 'jns_perawatan_inap.nm_perawatan');

            $visits = $visitsDr->unionAll($visitsDrPr)->get();

            if (!empty($multiStayStarts)) {
                $visits = $visits->filter(function($v) use ($multiStayStarts) {
                    if (isset($multiStayStarts[$v->no_rawat]) && isset($v->tgl_perawatan)) {
                        if ($v->tgl_perawatan < $multiStayStarts[$v->no_rawat]) {
                            return false;
                        }
                    }
                    return true;
                });
            }

            $visiteCounts = [];
            foreach ($visits as $v) {
                $visiteCounts[$v->no_rawat][] = $v;
            }

            $validVisits = [];
            foreach ($visiteCounts as $noRawat => $rawList) {
                $filteredList = [];
                foreach ($rawList as $v) {
                    $isSurgDoc = isset($surgeryDoctors[$noRawat][trim($v->kd_dokter)]);
                    if ($isSurgDoc) {
                        continue;
                    }
                    $isVisiteOrKonsul = (stripos($v->nm_perawatan, 'visite') !== false && stripos($v->nm_perawatan, 'visite hd') === false)
                        || stripos($v->nm_perawatan, 'konsultasi') !== false;

                    if ($isVisiteOrKonsul) {
                        $filteredList[] = $v;
                    }
                }
                
                if (count($filteredList) > 0) {
                    $validVisits[$noRawat] = $filteredList;
                }
            }

            $claims = DB::table('piutang_pasien')
                    ->whereIn('piutang_pasien.no_rawat', $noRawats)
                    ->join('reg_periksa', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
                    ->leftJoin('rvp_klaim_bpjs', 'piutang_pasien.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
                    ->select(
                        'piutang_pasien.no_rawat',
                        DB::raw('(COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) as total_inacbg'),
                        DB::raw('
                            GREATEST(
                                (
                                    COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = piutang_pasien.no_rawat), 0) + 
                                    COALESCE(piutang_pasien.uangmuka, 0) + 
                                    COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = piutang_pasien.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)
                                ) - COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE \'%Sewa Alat%\' OR jns_perawatan_inap.nm_perawatan LIKE \'%Alat Orthopedi%\' OR jns_perawatan_inap.nm_perawatan LIKE \'%Alat DJ STENT%\') AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%dr Exsa%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%dr. Exsa%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Nasrulloh%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Narrow Plate%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Broad Plate%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Ansorulloh%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Endoscopy Urologi%\' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = piutang_pasien.no_rawat), 0), 0
                            ) as total_claim
                        ')
                    )
                    ->get()
                    ->keyBy('no_rawat');

            $doctorsSps = DB::table('dokter')
                ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->select('dokter.kd_dokter', 'spesialis.nm_sps')
                ->get()
                ->keyBy('kd_dokter');

            $dpjpDoctors = [];
            DB::table('dpjp_ranap')
                ->whereIn('no_rawat', $noRawats)
                ->select('no_rawat', 'kd_dokter')
                ->get()
                ->each(function ($d) use (&$dpjpDoctors) {
                    $dpjpDoctors[$d->no_rawat][$d->kd_dokter] = true;
                });

            $processedNoRawats = [];
            $jagaIgdProcessed = [];
            $intubasiProcessed = [];
            $internalProcessed = [];

            // Pre-scan no_rawat yang sudah punya tindakan Jasa Periksa Dokter Jaga
            $hasJagaIgdNoRawat = [];
            foreach ($rawDetails as $r) {
                if (stripos($r->nm_perawatan ?? '', 'Jasa Periksa Dokter Jaga') !== false) {
                    $hasJagaIgdNoRawat[$r->no_rawat] = true;
                }
            }

            // Pre-scan: deteksi real doctor untuk Visite HD dan Dokter Umum HD dari DB
            // untuk memvalidasi hardcode mapping query
            $hdRealDoctorsIndex = [];
            if (!empty($noRawats)) {
                $hdRows = DB::table('rawat_jl_dr')
                    ->whereIn('rawat_jl_dr.no_rawat', $noRawats)
                    ->whereIn('rawat_jl_dr.kd_jenis_prw', ['HD02-BPJ', 'HD04-BPJ'])
                    ->select('rawat_jl_dr.no_rawat', 'rawat_jl_dr.kd_jenis_prw', 'rawat_jl_dr.kd_dokter')
                    ->get();
                
                foreach ($hdRows as $row) {
                    $hdRealDoctorsIndex[$row->no_rawat][$row->kd_jenis_prw] = trim($row->kd_dokter);
                }
            }

            // Pre-scan: Jika ada tindakan Punksi Pleural lebih dari 1x pada pasien yang sama, ambil yang terbesar
            $punksiByNoRawatIndex = [];
            foreach ($rawDetails as $it) {
                if (stripos($it->nm_perawatan, 'Punksi') !== false && stripos($it->nm_perawatan, 'Blass') === false) {
                    $punksiByNoRawatIndex[$it->no_rawat][] = $it;
                }
            }
            foreach ($punksiByNoRawatIndex as $pNoRawat => $pList) {
                if (count($pList) > 1) {
                    usort($pList, function($a, $b) {
                        $tarifA = (float) ($a->tarif_transaksi ?? 0);
                        $tarifB = (float) ($b->tarif_transaksi ?? 0);
                        return $tarifB <=> $tarifA;
                    });
                    for ($i = 1; $i < count($pList); $i++) {
                        $pList[$i]->is_duplicate_punksi = true;
                    }
                }
            }

            $anestesiDocsMap = array_flip(DB::table('dokter')->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')->where('spesialis.nm_sps', 'like', '%anas%')->orWhere('spesialis.nm_sps', 'like', '%anes%')->pluck('kd_dokter')->toArray());

            foreach ($rawDetails as $item) {
                $isVisite = stripos($item->nm_perawatan, 'visite') !== false && stripos($item->nm_perawatan, 'visite hd') === false;
                $isVisiteSp = stripos($item->nm_perawatan, 'Visite Dokter Spesialis') !== false;
                $isKonsultasi = stripos($item->nm_perawatan, 'konsultasi') !== false;
                $isSpirometri = stripos($item->nm_perawatan, 'spirometri') !== false;
                $isUsgSp = (stripos($item->nm_perawatan, 'USG Dokter Spesialis') !== false || stripos($item->nm_perawatan, 'Ultrasonografi (USG)') !== false || (stripos($item->nm_perawatan, 'USG') !== false && stripos($item->nm_perawatan, 'Kebidanan') === false))
                    && stripos($item->nm_perawatan, 'Vascular') === false
                    && stripos($item->nm_perawatan, 'Dopler') === false
                    && stripos($item->nm_perawatan, 'Doppler') === false;
                $isJasaDokterJaga = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Jaga') !== false;
                $isDokterUmumHD = stripos($item->nm_perawatan, 'Dokter Umum HD') !== false;
                $isVisiteHD = stripos($item->nm_perawatan, 'Visite HD') !== false;
                $isEkg = stripos($item->nm_perawatan, 'ekg') !== false || stripos($item->nm_perawatan, 'elektrocardiografi') !== false;
                $isEcho = stripos($item->nm_perawatan, 'echo') !== false;
                $isJasaPeriksaSp = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Spesialis') !== false;

                $isPoolItem = ($isVisite || $isKonsultasi) && stripos($item->nm_perawatan, 'Punksi') === false;

                $isMasterTariff = in_array($item->kd_jenis_prw, ['HD02-BPJ', 'KLS1-BPJ24-125', 'KLS2-BPJ24-125', 'KLS3-BPJ24-125', 'SEN-BPJ24-125', 'UTM-BPJ24-138', 'UTM-BPJ24-139', 'UTM-BPJ24-140', 'UTM-BPJ24-141', 'UTM-BPJ24-154', 'VDY-BPJ24-125', 'VDY-BPJ24-126', 'VDY-BPJ24-127'])
                    || $isJasaDokterJaga
                    || $isDokterUmumHD
                    || $isVisiteSp;

                $calculatedTariff = $isMasterTariff ? $item->tarif_master : $item->tarif_transaksi;

                $docSps = $doctorsSps->get($item->kd_dokter);
                $isSp = $docSps && strtoupper($docSps->nm_sps) !== 'UMUM';

                if (!empty($multiStayStarts) && isset($multiStayStarts[$item->no_rawat]) && isset($item->tgl_perawatan)) {
                    if ($item->tgl_perawatan < $multiStayStarts[$item->no_rawat]) {
                        $isVisiteLike = $isPoolItem || stripos($item->nm_perawatan, 'visite') !== false;
                        if ($isVisiteLike && $isSp) {
                            $calculatedTariff = 0;
                        }
                    }
                }

                $isIntubasi = stripos($item->nm_perawatan, 'Intubasi') !== false;
                $isPemeriksaanInternal = stripos($item->nm_perawatan, 'Pemeriksaan Internal') !== false;

                if ($isIntubasi) {
                    if (isset($intubasiProcessed[$item->no_rawat])) {
                        $calculatedTariff = 0;
                    } else {
                        $intubasiProcessed[$item->no_rawat] = true;
                    }
                }

                // Pemeriksaan Internal: hanya 1 per no_rawat (jika ada Dari dan Ke, ambil 1 saja)
                if ($isPemeriksaanInternal) {
                    $internalKey = $item->no_rawat . '_' . $item->kd_dokter;
                    if (isset($internalProcessed[$internalKey])) {
                        $calculatedTariff = 0;
                    } else {
                        $internalProcessed[$internalKey] = true;
                    }
                }

                $isVisiteHD = stripos($item->nm_perawatan, 'Visite HD') !== false;
                $isDokterUmumHD = stripos($item->nm_perawatan, 'Dokter Umum HD') !== false;

                // Cek manipulasi mapping HD: jika kd_dokter asli di DB tidak sesuai mapping query
                if ($isVisiteHD && isset($hdRealDoctorsIndex[$item->no_rawat]['HD04-BPJ'])) {
                    if ($hdRealDoctorsIndex[$item->no_rawat]['HD04-BPJ'] !== trim($item->kd_dokter)) {
                        $calculatedTariff = 0;
                    }
                }
                if ($isDokterUmumHD && isset($hdRealDoctorsIndex[$item->no_rawat]['HD02-BPJ'])) {
                    if ($hdRealDoctorsIndex[$item->no_rawat]['HD02-BPJ'] !== trim($item->kd_dokter)) {
                        $calculatedTariff = 0;
                    }
                }

                if ($isJasaDokterJaga) {
                    if ($isSp) {
                        $calculatedTariff = 0;
                    } elseif (isset($jagaIgdProcessed[$item->no_rawat])) {
                        $calculatedTariff = 0;
                    } else {
                        $jagaIgdProcessed[$item->no_rawat] = true;
                        if ($calculatedTariff > 50000) {
                            $calculatedTariff = 50000;
                        }
                    }
                }

                // Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan salah input di pasien Ranap:
                // Jika sudah ada Jasa Periksa Dokter Jaga (Ranap) => 0; jika belum ada => dapat 50.000 (1x per no_rawat)
                $isJasaPeriksaUmumRj = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan') !== false;
                if ($isJasaPeriksaUmumRj && ($item->status_lanjut ?? $item->status ?? 'Ranap') === 'Ranap') {
                    if ($isSp || isset($hasJagaIgdNoRawat[$item->no_rawat]) || isset($jagaIgdProcessed[$item->no_rawat])) {
                        $calculatedTariff = 0;
                    } else {
                        $jagaIgdProcessed[$item->no_rawat] = true;
                        $calculatedTariff = 50000;
                    }
                }

                if (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan operasi ukuran > 3 cm') !== false) {
                    $calculatedTariff = 180000;
                } elseif (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan biopsi') !== false) {
                    $calculatedTariff = 120000;
                } elseif (stripos($item->nm_perawatan, 'SITOLOGI') !== false && stripos($item->nm_perawatan, 'Cairan pleura') !== false) {
                    $calculatedTariff = 120000;
                }

                if (in_array($item->kd_dokter, ['D0000103', 'D0000032', 'D0000016']) && stripos($item->nm_perawatan, 'USG Kebidanan') !== false && stripos($item->nm_perawatan, '(RSBW)') === false) {
                    $calculatedTariff = $calculatedTariff * 0.5;
                }

                $docSps = $doctorsSps->get($item->kd_dokter);
                $isSp = $docSps && strtoupper($docSps->nm_sps) !== 'UMUM';

                $isOperator = isset($operators[$item->no_rawat][$item->kd_dokter]);
                $isSurgeryDoc = isset($surgeryDoctors[$item->no_rawat][$item->kd_dokter]);

                // Limit Visite Dokter Umum max 15.000 (hanya BPJS murni, bukan COB)
                $isCob = isset($item->png_jawab) && stripos($item->png_jawab, 'COB') !== false;
                if ($isPoolItem && !$isSp && $calculatedTariff > 15000 && !$isCob) {
                    $calculatedTariff = 15000;
                }

                // NGT (Dokter Spesialis) salah input oleh Dokter Umum => max 65.000
                $calculatedTariff = $this->capNgtSpesialisDokterUmum($item->nm_perawatan, $item->kd_dokter ?? null, $calculatedTariff);

                // Jasa Periksa Dokter Spesialis (Diskon 50%) => max 50.000
                $calculatedTariff = $this->capJasaPeriksaSpDiskon50($item->nm_perawatan, $calculatedTariff);

                // On Call Service (BPJS non-COB) & On Call Service R. ICU => max 15.000
                $calculatedTariff = $this->capOnCallServiceIcu($item->nm_perawatan, $calculatedTariff, $item->png_jawab ?? null);

                $itemStatus = $item->status_lanjut ?? $item->status ?? 'Ranap';
                if (!empty($item->is_duplicate_punksi)) {
                    $calculatedTariff = 0;
                } elseif ($this->isTindakanDikecualikan($item->nm_perawatan, $item->kd_dokter ?? null, $itemStatus) && stripos($item->nm_perawatan, 'Punksi') === false) {
                    $calculatedTariff = 0;
                } elseif ($itemStatus === 'Ranap' && $isJasaPeriksaSp) {
                    $calculatedTariff = 0;
                } elseif ($isEcho) {
                    if (isset($dpjpDoctors[$item->no_rawat][$item->kd_dokter])) {
                        $calculatedTariff = 0; // dia DPJP -> tidak dapat
                    }
                    // bukan DPJP -> tetap pakai $calculatedTariff yang sudah dihitung di atas
                } elseif ($isEkg && $isSp) {
                    $calculatedTariff = 0; // Spesialis EKG = 0, Dr Umum dapat
                } elseif ($isOperator) {
                    $isBobbySewaAlat = $item->kd_dokter === 'D0000110' && (stripos($item->nm_perawatan, 'Sewa Alat') !== false || stripos($item->nm_perawatan, 'Alat Orthopedi') !== false || stripos($item->nm_perawatan, 'Alat DJ STENT') !== false || stripos($item->nm_perawatan, 'Coblation') !== false);
                    $isInjeksiAspirasiGenu = stripos($item->nm_perawatan, 'Injeksi / Aspirasi Genu') !== false;
                    if (!$isBobbySewaAlat && !$isInjeksiAspirasiGenu) {
                        $calculatedTariff = 0;
                    }
                } elseif ($isSurgeryDoc && ($isVisite || $isKonsultasi)) {
                    $calculatedTariff = 0;
                } elseif ($isSp) {
                    if ($isSpirometri || ($isUsgSp && $item->kd_dokter !== 'D0000017')) {
                        $calculatedTariff = 0;
                    } elseif ($isPoolItem) {
                        // Cek apakah pasien operasi
                        $pasienOperasi = isset($operators[$item->no_rawat]) && !empty($operators[$item->no_rawat]);

                        if ($pasienOperasi) {
                            if (isset($anestesiDocsMap[$item->kd_dokter])) {
                                $calculatedTariff = 0; // Dr Anestesi tidak dapat visite jika pasien OK
                            } else {
                                // Pasien operasi: gunakan tarif_transaksi (RVP), bukan pool 9%
                                $calculatedTariff = $item->tarif_transaksi;
                            }
                        } else {
                            // Pasien non-operasi: gunakan pool 9% dari INA-CBG
                            $hasVisiteFee = false;
                            $hasRealVisite = false;

                            if (isset($validVisits[$item->no_rawat])) {
                                $list = $validVisits[$item->no_rawat];
                                
                                $doctorsWithPoolItems = [];
                                foreach ($list as $v) {
                                    $isVOrKLike = (stripos($v->nm_perawatan, 'visite') !== false && stripos($v->nm_perawatan, 'visite hd') === false)
                                        || stripos($v->nm_perawatan, 'konsultasi') !== false;
                                    if ($isVOrKLike) {
                                        $doctorsWithPoolItems[trim($v->kd_dokter)] = true;
                                    }
                                }

                                if (isset($doctorsWithPoolItems[trim($item->kd_dokter)])) {
                                    $hasRealVisite = true;
                                    $totalVisite = 0;
                                    $dokterVisiteCount = 0;

                                    foreach ($list as $v) {
                                        if (isset($doctorsWithPoolItems[trim($v->kd_dokter)])) {
                                            $totalVisite++;
                                        }
                                        if (trim($v->kd_dokter) === trim($item->kd_dokter)) {
                                            $dokterVisiteCount++;
                                        }
                                    }

                                    if ($totalVisite > 0 && $dokterVisiteCount > 0) {
                                        $processedKey = $item->no_rawat . '_' . trim($item->kd_dokter);
                                        if (!isset($processedNoRawats[$processedKey])) {
                                            $processedNoRawats[$processedKey] = true;
                                            $claim = $claims->get($item->no_rawat);
                                            $calculatedTariff = round((($claim ? $claim->total_inacbg : 0) * 0.09) * ($dokterVisiteCount / $totalVisite), 2);
                                            $hasVisiteFee = true;
                                        } else {
                                            $calculatedTariff = 0;
                                            $hasVisiteFee = true;
                                        }
                                    }
                                }
                            }

                            if (!$hasVisiteFee) {
                                $calculatedTariff = 0;
                            }
                        }
                    }

                }

                $item->calculated_tarif = $calculatedTariff;
            }


            $calculatedRanapData = $rawDetails->groupBy('kd_dokter')->map(function ($row) {
                return (object) [
                    'kd_dokter' => $row->first()->kd_dokter,
                    'nm_dokter' => $row->first()->nm_dokter,
                    'total_ranap' => $row->sum('calculated_tarif')
                ];
            })->values();
        }

        // 5. Query OPERASI (operator1) RANAP
        $queryOperasiRanap = DB::table('operasi')
        ->select(
            'operasi.operator1 as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(ROUND(
                CASE 
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                        CASE 
                            WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                            WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                            ELSE 3750000
                        END
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 135000
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END
                    WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                        GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225
                    WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1
                    WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 
                    ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 
                END / GREATEST((SELECT COUNT(op3.operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.operator1 <> '-'), 1), 2)) as total_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.operator1', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) {
                $query->whereIn('operasi.operator1', $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.operator1', 'dokter.nm_dokter');

        // 5. Query OPERASI (operator1) RALAN
        $queryOperasiRalan = DB::table('operasi')
        ->select(
            'operasi.operator1 as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 1000000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 135000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END
                        ELSE CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END
                    END / GREATEST((SELECT COUNT(op3.operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.operator1 <> '-'), 1), 2)) as total_ralan")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.operator1', '=', 'dokter.kd_dokter')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) {
                $query->whereIn('operasi.operator1', $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.operator1', 'dokter.nm_dokter');

        // 5b. Query OPERASI (dokter_anestesi) RANAP
        $queryOperasiAnestesiRanap = DB::table('operasi')
        ->select(
            'operasi.dokter_anestesi as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.35
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE operasi.biayaoperator1 * 0.35 END
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.35
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE operasi.biayaoperator1 * 0.35 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.35 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.dokter_anestesi <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.35 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.dokter_anestesi <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.dokter_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anestesi <> '-'), 1), 2)) as total_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.dokter_anestesi', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) {
                $query->whereIn('operasi.dokter_anestesi', $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_anestesi', 'dokter.nm_dokter');

        // 5b. Query OPERASI (dokter_anestesi) RALAN
        $queryOperasiAnestesiRalan = DB::table('operasi')
        ->select(
            'operasi.dokter_anestesi as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.35
                        ELSE CASE WHEN paket_operasi.dokter_anestesi > 0 THEN paket_operasi.dokter_anestesi WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.35 END
                    END / GREATEST((SELECT COUNT(op3.dokter_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anestesi <> '-'), 1), 2)) as total_ralan")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.dokter_anestesi', '=', 'dokter.kd_dokter')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) {
                $query->whereIn('operasi.dokter_anestesi', $kdDokter);
            }
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_anestesi', 'dokter.nm_dokter');

        // 5c. Query OPERASI (dokter_anak) RANAP
        $queryOperasiAnakRanap = DB::table('operasi')
        ->select(
            DB::raw("($rawDokterAnakFallback) as kd_dokter"),
            'dokter.nm_dokter',
            DB::raw("SUM(
                CASE
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%persalinan spontan%' THEN
                        CASE 
                            WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 1' THEN 90000
                            WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 80000
                            WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 3' THEN 70000
                            ELSE 100000
                        END
                    WHEN (operasi.dokter_anak IS NOT NULL AND operasi.dokter_anak != '' AND operasi.dokter_anak != '-')
                    AND (operasi.dokter_umum IS NULL OR operasi.dokter_umum = '' OR operasi.dokter_umum = '-')
                    THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.15, 2)
                    WHEN (operasi.dokter_anak IS NOT NULL AND operasi.dokter_anak != '' AND operasi.dokter_anak != '-')
                    AND (operasi.dokter_umum IS NOT NULL AND operasi.dokter_umum != '' AND operasi.dokter_umum != '-')
                    THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.075, 2)
                    ELSE 0
                END / GREATEST((SELECT COUNT(op3.dokter_anak) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anak <> '-'), 1)
            ) as total_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', function($join) use ($rawDokterAnakFallback) { $join->on('dokter.kd_dokter', '=', DB::raw($rawDokterAnakFallback)); })
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where(function ($query) use ($kdDokter, $rawDokterAnakFallback) {
            if ($kdDokter) $query->whereIn(DB::raw($rawDokterAnakFallback), $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_anak', 'dokter.nm_dokter');

        // 5c. Query OPERASI (dokter_anak) RALAN
        $queryOperasiAnakRalan = DB::table('operasi')
        ->select(
            'operasi.dokter_anak as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM((CASE WHEN paket_operasi.dokter_anak > 0 THEN paket_operasi.dokter_anak ELSE operasi.biayadokter_anak END) / GREATEST((SELECT COUNT(op3.dokter_anak) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anak <> '-'), 1)) as total_ralan")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', function($join) use ($rawDokterAnakFallback) { $join->on('dokter.kd_dokter', '=', DB::raw($rawDokterAnakFallback)); })
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where(function ($query) use ($kdDokter, $rawDokterAnakFallback) {
            if ($kdDokter) $query->whereIn(DB::raw($rawDokterAnakFallback), $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_anak', 'dokter.nm_dokter');

        // 5d. Query OPERASI (dokter_umum) RANAP
        $queryOperasiUmumRanap = DB::table('operasi')
        ->select(
            'operasi.dokter_umum as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(
                CASE
                    WHEN (operasi.dokter_umum IS NOT NULL AND operasi.dokter_umum != '' AND operasi.dokter_umum != '-')
                    THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.075, 2)
                    ELSE 0
                END / GREATEST((SELECT COUNT(op3.dokter_umum) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_umum <> '-'), 1)
            ) as total_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.dokter_umum', '=', 'dokter.kd_dokter')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('operasi.dokter_umum', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_umum', 'dokter.nm_dokter');

        // 5d. Query OPERASI (dokter_umum) RALAN
        $queryOperasiUmumRalan = DB::table('operasi')
        ->select(
            'operasi.dokter_umum as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM((CASE WHEN paket_operasi.dokter_umum > 0 THEN paket_operasi.dokter_umum ELSE operasi.biaya_dokter_umum END) / GREATEST((SELECT COUNT(op3.dokter_umum) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_umum <> '-'), 1)) as total_ralan")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('dokter', 'operasi.dokter_umum', '=', 'dokter.kd_dokter')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('operasi.dokter_umum', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.dokter_umum', 'dokter.nm_dokter');

        // Gabungkan semua query ralan (Union), ambil datanya, dan jumlahkan lagi di level Collection
        $results = $queryDr
            ->unionAll($queryDrPr)
            ->unionAll($queryRadRalan)
            ->unionAll($queryRadPerujukRalan)
            ->unionAll($queryLabPerujukRalan)
            ->unionAll($queryLabDokterRalan)
            ->unionAll($queryOperasiRalan)
            ->unionAll($queryOperasiAnestesiRalan)
            ->unionAll($queryOperasiAnakRalan)
            ->unionAll($queryOperasiUmumRalan)
            ->get();


        $dataRalan = $results->groupBy(function($item) {
            return trim($item->kd_dokter);
        })->map(function ($row) {
            return (object) [
                'kd_dokter' => trim($row->first()->kd_dokter),
                'nm_dokter' => $row->first()->nm_dokter,
                'total_ralan' => $row->sum('total_ralan'),
            ];
        })->values();



        // 8. Query periksa_radiologi Ranap - PJ Radiologi (tarif_tindakan_dokter)
        $queryRadiologiRanap = DB::table('periksa_radiologi')
        ->select(
            'periksa_radiologi.kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(periksa_radiologi.tarif_tindakan_dokter) as total_ranap")
        )
        ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_radiologi.kd_dokter', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_radiologi.kd_dokter', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('periksa_radiologi.kd_dokter', 'dokter.nm_dokter');

        // 8b. Query periksa_radiologi Ranap - Perujuk (tarif_perujuk)
        $queryRadPerujukRanap = DB::table('periksa_radiologi')
        ->select(
            'periksa_radiologi.dokter_perujuk as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(periksa_radiologi.tarif_perujuk) as total_ranap")
        )
        ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_radiologi.dokter_perujuk', '=', 'dokter.kd_dokter')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->where('periksa_radiologi.tarif_perujuk', '>', 0)
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_radiologi.dokter_perujuk', $kdDokter);
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('periksa_radiologi.dokter_perujuk', 'dokter.nm_dokter');

        // Merge our calculated inpatient doctor fees with the other inpatient categories
        $resultsRanap = collect();
        
            \Illuminate\Support\Facades\Log::info("calculatedRanapData D0000099: ", $calculatedRanapData->where("kd_dokter", "D0000099")->toArray());
            $resultsRanap = $resultsRanap->merge($calculatedRanapData);
        $resultsRanap = $resultsRanap->merge($queryOperasiRanap->get());
        $resultsRanap = $resultsRanap->merge($queryOperasiAnestesiRanap->get());
        $resultsRanap = $resultsRanap->merge($queryOperasiAnakRanap->get());
        
            \Illuminate\Support\Facades\Log::info("queryOperasiUmumRanap D0000099: ", $queryOperasiUmumRanap->get()->where("kd_dokter", "D0000099")->toArray());
            $resultsRanap = $resultsRanap->merge($queryOperasiUmumRanap->get());
        $resultsRanap = $resultsRanap->merge($queryRadiologiRanap->get());
        
            \Illuminate\Support\Facades\Log::info("queryRadPerujukRanap D0000099: ", $queryRadPerujukRanap->get()->where("kd_dokter", "D0000099")->toArray());
            $resultsRanap = $resultsRanap->merge($queryRadPerujukRanap->get());
        
        // 10. Query periksa_lab Lab PA Ranap - JM Perujuk
        $queryLabPerujukRanap = DB::table('periksa_lab')
        ->select(
            'periksa_lab.dokter_perujuk as kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(CASE 
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_perujuk 
                ELSE periksa_lab.tarif_perujuk 
            END) as total_ranap")
        )
        ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_lab.dokter_perujuk', '=', 'dokter.kd_dokter')
        ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->where('jns_perawatan_lab.kategori', 'PA')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where('periksa_lab.dokter_perujuk', 'D0000133')
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_lab.dokter_perujuk', $kdDokter);
        })
        ->groupBy('periksa_lab.dokter_perujuk', 'dokter.nm_dokter');

        // 11. Query periksa_lab Lab PA Ranap - JM PJ Lab
        $queryLabDokterRanap = DB::table('periksa_lab')
        ->select(
            'periksa_lab.kd_dokter',
            'dokter.nm_dokter',
            DB::raw("SUM(CASE 
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_tindakan_dokter 
                ELSE periksa_lab.tarif_tindakan_dokter 
            END) as total_ranap")
        )
        ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('dokter', 'periksa_lab.kd_dokter', '=', 'dokter.kd_dokter')
        ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->where('jns_perawatan_lab.kategori', 'PA')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->where(function ($query) use ($kdDokter) {
            if ($kdDokter) $query->whereIn('periksa_lab.kd_dokter', $kdDokter);
        })
        ->groupBy('periksa_lab.kd_dokter', 'dokter.nm_dokter');

        $resultsRanap = $resultsRanap->merge($queryLabPerujukRanap->get());
        $resultsRanap = $resultsRanap->merge($queryLabDokterRanap->get());

        $dataRanap = $resultsRanap->groupBy(function($item) {
            return trim($item->kd_dokter);
        })->map(function ($row) {
            return (object) [
                'kd_dokter' => trim($row->first()->kd_dokter),
                'nm_dokter' => $row->first()->nm_dokter,
                'total_ranap' => $row->sum('total_ranap'),
            ];
        })->values();

        // Gabungkan ralan + ranap ke satu collection berdasarkan kd_dokter
        $allDokterKeys = $dataRalan->pluck('kd_dokter')
            ->merge($dataRanap->pluck('kd_dokter'))
            ->map(function($item) {
                return trim($item);
            })
            ->unique();

        $dataCombined = $allDokterKeys->map(function ($kd) use ($dataRalan, $dataRanap) {
            $ralan  = $dataRalan->firstWhere('kd_dokter', $kd);
            $ranap  = $dataRanap->firstWhere('kd_dokter', $kd);

            $totalRalan = $ralan->total_ralan ?? 0;
            $totalRanap = $ranap->total_ranap ?? 0;
            $nmDokter   = $ralan->nm_dokter ?? $ranap->nm_dokter ?? '-';

            return (object) [
                'kd_dokter'   => $kd,
                'nm_dokter'   => $nmDokter,
                'total_ranap' => $totalRanap,
                'total_ralan' => $totalRalan,
                'total_igd'   => 0,
                'grand_total' => $totalRanap + $totalRalan,
            ];
        })->sortByDesc('grand_total')->values();

        // ========================================
        // PARAMEDIS (Fisioterapis saja)
        // ========================================

        // P1. rawat_jl_pr Ralan (Paramedis Ralan)
        $queryPrRalan = DB::table('pasien')
        ->select(
            'rawat_jl_pr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_jl_pr.tarif_tindakanpr ELSE 0 END) as total_ralan"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_jl_pr.no_rawat, rawat_jl_pr.kd_jenis_prw, rawat_jl_pr.jam_rawat)) as jml_tindakan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_jl_pr.no_rawat, rawat_jl_pr.kd_jenis_prw, rawat_jl_pr.jam_rawat) END) as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_jl_pr', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
        ->join('petugas', 'rawat_jl_pr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%');
        })
        // ... (rest of where filters)
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_jl_pr.nip', 'petugas.nama');

        // P1b. rawat_jl_drpr Ralan - tarif paramedis (Ralan DrPr paramedis fee)
        $queryPrRalanDrPr = DB::table('pasien')
        ->select(
            'rawat_jl_drpr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_jl_drpr.tarif_tindakanpr ELSE 0 END) as total_ralan"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_jl_drpr.no_rawat, rawat_jl_drpr.kd_jenis_prw, rawat_jl_drpr.jam_rawat)) as jml_tindakan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_jl_drpr.no_rawat, rawat_jl_drpr.kd_jenis_prw, rawat_jl_drpr.jam_rawat) END) as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_jl_drpr', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
        ->join('petugas', 'rawat_jl_drpr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%');
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_jl_drpr.nip', 'petugas.nama');

        // P2. rawat_jl_pr Ranap (tindakan ralan pada pasien ranap)
        $queryPrRanapJl = DB::table('pasien')
        ->select(
            'rawat_jl_pr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_jl_pr.tarif_tindakanpr ELSE 0 END) as total_ranap"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_jl_pr.no_rawat, rawat_jl_pr.kd_jenis_prw, rawat_jl_pr.jam_rawat)) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_jl_pr.no_rawat, rawat_jl_pr.kd_jenis_prw, rawat_jl_pr.jam_rawat) END) as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_jl_pr', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
        ->join('petugas', 'rawat_jl_pr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%');
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_jl_pr.nip', 'petugas.nama');

        // P2b. rawat_jl_drpr Ranap - tarif paramedis (tindakan dr+pr ralan pada pasien ranap)
        $queryPrRanapJlDrPr = DB::table('pasien')
        ->select(
            'rawat_jl_drpr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_jl_drpr.tarif_tindakanpr ELSE 0 END) as total_ranap"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_jl_drpr.no_rawat, rawat_jl_drpr.kd_jenis_prw, rawat_jl_drpr.jam_rawat)) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_jl_drpr.no_rawat, rawat_jl_drpr.kd_jenis_prw, rawat_jl_drpr.jam_rawat) END) as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_jl_drpr', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
        ->join('petugas', 'rawat_jl_drpr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%');
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_jl_drpr.nip', 'petugas.nama');

        // P3. rawat_inap_pr (Ranap Paramedis)
        $queryPrRanap = DB::table('pasien')
        ->select(
            'rawat_inap_pr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan_inap.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_inap_pr.tarif_tindakanpr ELSE 0 END) as total_ranap"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_inap_pr.no_rawat, rawat_inap_pr.kd_jenis_prw, rawat_inap_pr.jam_rawat)) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan_inap.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_inap_pr.no_rawat, rawat_inap_pr.kd_jenis_prw, rawat_inap_pr.jam_rawat) END) as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_inap_pr', 'rawat_inap_pr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan_inap', 'rawat_inap_pr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
        ->join('petugas', 'rawat_inap_pr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%');
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_inap_pr.nip', 'petugas.nama');

        // P4. rawat_inap_drpr - tarif paramedis (Ranap DrPr paramedis fee)
        $queryPrRanapDrPr = DB::table('pasien')
        ->select(
            'rawat_inap_drpr.nip as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(CASE WHEN jns_perawatan_inap.nm_perawatan NOT LIKE '%jasa operator hd%' THEN rawat_inap_drpr.tarif_tindakanpr ELSE 0 END) as total_ranap"),
            DB::raw("COUNT(DISTINCT CONCAT(rawat_inap_drpr.no_rawat, rawat_inap_drpr.kd_jenis_prw, rawat_inap_drpr.jam_rawat)) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("COUNT(DISTINCT CASE WHEN jns_perawatan_inap.nm_perawatan LIKE '%jasa operator hd%' THEN CONCAT(rawat_inap_drpr.no_rawat, rawat_inap_drpr.kd_jenis_prw, rawat_inap_drpr.jam_rawat) END) as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('rawat_inap_drpr', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
        ->join('petugas', 'rawat_inap_drpr.nip', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('petugas.nama', '!=', 'Dahyar');
            })->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%');
        })
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('rawat_inap_drpr.nip', 'petugas.nama');

        // P5. Operasi - Asisten Operator 1
        $queryPrOkAsistenOp1 = DB::table('operasi')
        ->select(
            'operasi.asisten_operator1 as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%phaco%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%fako%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%katarak%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%glucoma%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%glaucoma%') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%a.l%')) THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 20250
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 150000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN (CASE WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END) * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE operasi.biayaoperator1 * 0.15 END
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.15
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.15
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.15
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE operasi.biayaoperator1 * 0.15 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.15 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_operator1 <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.15 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_operator1 <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.asisten_operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_operator1 <> '-'), 1), 2)) as total_ranap"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.asisten_operator1', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.asisten_operator1', 'petugas.nama');

        // P5. Operasi - Asisten Operator 1 RALAN
        $queryPrOkAsistenOp1Ralan = DB::table('operasi')
        ->select(
            'operasi.asisten_operator1 as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%phaco%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%fako%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%katarak%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%glucoma%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%glaucoma%') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%a.l%')) THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 20250
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 150000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END) * 0.15
                        ELSE CASE WHEN paket_operasi.asisten_operator1 > 0 THEN paket_operasi.asisten_operator1 WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.15 END
                    END / GREATEST((SELECT COUNT(op3.asisten_operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_operator1 <> '-'), 1), 2)) as total_ralan"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.asisten_operator1', '=', 'petugas.nip')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.asisten_operator1', 'petugas.nama');

        // P6. Operasi - Asisten Anestesi
        $queryPrOkAsistenAnestesi = DB::table('operasi')
        ->select(
            'operasi.asisten_anestesi as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.10
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE operasi.biayaoperator1 * 0.10 END
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.10
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE operasi.biayaoperator1 * 0.10 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.10 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_anestesi <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.10 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_anestesi <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.asisten_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_anestesi <> '-'), 1), 2)) as total_ranap"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.asisten_anestesi', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.asisten_anestesi', 'petugas.nama');

        // P6. Operasi - Asisten Anestesi RALAN
        $queryPrOkAsistenAnestesiRalan = DB::table('operasi')
        ->select(
            'operasi.asisten_anestesi as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.10
                        ELSE CASE WHEN paket_operasi.asisten_anestesi > 0 THEN paket_operasi.asisten_anestesi WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.10 END
                    END / GREATEST((SELECT COUNT(op3.asisten_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_anestesi <> '-'), 1), 2)) as total_ralan"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.asisten_anestesi', '=', 'petugas.nip')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.asisten_anestesi', 'petugas.nama');

        // P7. Operasi - Omloop (Khusus Mata) RANAP
        $queryPrOkOmloop = DB::table('operasi')
        ->select(
            'operasi.omloop as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                CASE 
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN operasi.biaya_omloop
                    WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                        GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.05
                    ELSE 0
                END / GREATEST((SELECT COUNT(op3.omloop) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.omloop <> '-'), 1)
            , 2)) as total_ranap"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.omloop', '=', 'petugas.nip')
        ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
        ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereExists(function ($sub) use ($tanggl1, $tanggl2) {
            $sub->select(DB::raw(1))
                ->from('bayar_piutang')
                ->whereColumn('bayar_piutang.no_rawat', 'reg_periksa.no_rawat')
                ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
        })
        ->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('piutang_pasien')
                ->whereColumn('piutang_pasien.no_rawat', 'reg_periksa.no_rawat')
                ->where('piutang_pasien.status', 'Lunas');
        })
        ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
        ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
        ->where('operasi.status', '!=', 'Ralan')
        ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
        ->whereNotNull('operasi.omloop')
        ->where('operasi.omloop', '!=', '-')
        ->where('operasi.omloop', '!=', '')
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.omloop', 'petugas.nama');

        // P7. Operasi - Omloop (Khusus Mata) RALAN
        $queryPrOkOmloopRalan = DB::table('operasi')
        ->select(
            'operasi.omloop as kd_petugas',
            'petugas.nama as nm_petugas',
            DB::raw("SUM(ROUND(
                (CASE WHEN paket_operasi.omloop > 0 THEN paket_operasi.omloop ELSE operasi.biaya_omloop END) / GREATEST((SELECT COUNT(op3.omloop) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.omloop <> '-'), 1)
            , 2)) as total_ralan"),
            DB::raw("COUNT(DISTINCT operasi.no_rawat) as jml_tindakan"),
            DB::raw("0 as jml_tindakan_hd_ralan"),
            DB::raw("0 as jml_tindakan_hd_ranap")
        )
        ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
        ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
        ->join('petugas', 'operasi.omloop', '=', 'petugas.nip')
        ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
        ->leftJoin('bayar_piutang', 'reg_periksa.no_rawat', '=', 'bayar_piutang.no_rawat')
        ->leftJoin('piutang_pasien', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
        ->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); })
        ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2])
        ->where('piutang_pasien.status', 'Lunas')
        ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
        ->whereNotNull('operasi.omloop')
        ->where('operasi.omloop', '!=', '-')
        ->where('operasi.omloop', '!=', '')
        ->where('petugas.nama', '!=', 'Dahyar')
        ->where('petugas.nip', '!=', '0512010199') // astika tidak dapat tarif tindakan jenis operasi
        ->where(function ($query) use ($cariNomor) {
                if (!empty($cariNomor)) {
                    $query->where(function($q) use ($cariNomor) {
            if ($cariNomor) {
                $q->where(function ($q) use ($cariNomor) {
                    $q->orWhere('reg_periksa.no_rawat', 'like', $cariNomor . '%')
                      ->orWhere('reg_periksa.no_rkm_medis', 'like', $cariNomor . '%')
                      ->orWhere('pasien.nm_pasien', 'like', '%' . $cariNomor . '%');
                                    });
                }
            });
            }
        })
        ->groupBy('operasi.omloop', 'petugas.nama');

        // Gabungkan ralan paramedis (P1 + P1b + P5 Ralan + P6 Ralan + P7 Ralan)
        $resultsPrRalan = $queryPrRalan
            ->unionAll($queryPrRalanDrPr)
            ->unionAll($queryPrOkAsistenOp1Ralan)
            ->unionAll($queryPrOkAsistenAnestesiRalan)
            ->unionAll($queryPrOkOmloopRalan)
            ->get();

        $dataPrRalan = $resultsPrRalan->groupBy(function($item) {
            return trim($item->kd_petugas);
        })->map(function ($row) {
            return (object) [
                'kd_petugas' => trim($row->first()->kd_petugas),
                'nm_petugas' => $row->first()->nm_petugas,
                'total_ralan' => $row->sum('total_ralan'),
                'jml_tindakan' => $row->sum('jml_tindakan'),
                'jml_tindakan_hd_ralan' => $row->sum('jml_tindakan_hd_ralan'),
                'jml_tindakan_hd_ranap' => $row->sum('jml_tindakan_hd_ranap'),
            ];
        })->values();

        // Gabungkan ranap paramedis (P2 + P3 + P4 + P5 + P6 + P7)
        $resultsPrRanap = $queryPrRanapJl
            ->unionAll($queryPrRanapJlDrPr)
            ->unionAll($queryPrRanap)
            ->unionAll($queryPrRanapDrPr)
            ->unionAll($queryPrOkAsistenOp1)
            ->unionAll($queryPrOkAsistenAnestesi)
            ->unionAll($queryPrOkOmloop)
            ->get();

        $dataPrRanap = $resultsPrRanap->groupBy(function($item) {
            return trim($item->kd_petugas);
        })->map(function ($row) {
            return (object) [
                'kd_petugas' => trim($row->first()->kd_petugas),
                'nm_petugas' => $row->first()->nm_petugas,
                'total_ranap' => $row->sum('total_ranap'),
                'jml_tindakan' => $row->sum('jml_tindakan'),
                'jml_tindakan_hd_ralan' => $row->sum('jml_tindakan_hd_ralan'),
                'jml_tindakan_hd_ranap' => $row->sum('jml_tindakan_hd_ranap'),
            ];
        })->values();

        // Gabungkan ralan + ranap paramedis
        $allPetugasKeys = $dataPrRalan->pluck('kd_petugas')
            ->merge($dataPrRanap->pluck('kd_petugas'))
            ->map(function($item) {
                return trim($item);
            })
            ->unique();

        $dataParamedis = $allPetugasKeys->map(function ($nip) use ($dataPrRalan, $dataPrRanap) {
            $ralan = $dataPrRalan->firstWhere('kd_petugas', $nip);
            $ranap = $dataPrRanap->firstWhere('kd_petugas', $nip);
 
            $totalRalan = $ralan->total_ralan ?? 0;
            $totalRanap = $ranap->total_ranap ?? 0;
            $jmlTindakan = ($ralan->jml_tindakan ?? 0) + ($ranap->jml_tindakan ?? 0);
            $jmlTindakanHdRalan = ($ralan->jml_tindakan_hd_ralan ?? 0) + ($ranap->jml_tindakan_hd_ralan ?? 0);
            $jmlTindakanHdRanap = ($ralan->jml_tindakan_hd_ranap ?? 0) + ($ranap->jml_tindakan_hd_ranap ?? 0);
            $nmPetugas  = $ralan->nm_petugas ?? $ranap->nm_petugas ?? '-';
 
            return (object) [
                'kd_dokter'   => $nip,
                'nm_dokter'   => $nmPetugas,
                'total_ranap' => $totalRanap,
                'total_ralan' => $totalRalan,
                'total_igd'   => 0,
                'jml_tindakan' => $jmlTindakan,
                'jml_tindakan_hd_ralan' => $jmlTindakanHdRalan,
                'jml_tindakan_hd_ranap' => $jmlTindakanHdRanap,
                'jml_tindakan_hd' => $jmlTindakanHdRalan + $jmlTindakanHdRanap,
                'grand_total' => $totalRanap + $totalRalan,
            ];
        })->sortByDesc('grand_total')->values();

        // ========================================
        // PROSES MAPPING DATA KE TEMPLATE JM UMUM
        // ========================================
        
        // Gabungkan seluruh data ralan + ranap (Dokter & Paramedis)
        $semuaData = collect($dataCombined)->merge($dataParamedis);

        // Ambil Data Nama Asli dari Database Khanza secara LIVE (untuk menghindari nama hard-code)
        $idKhanzas = collect($this->templateJM)->pluck('id_khanza')->filter()->toArray();
        $pegawais = DB::table('pegawai')->whereIn('nik', $idKhanzas)->pluck('nama', 'nik');
        $dokters = DB::table('dokter')->whereIn('kd_dokter', $idKhanzas)->pluck('nm_dokter', 'kd_dokter');
        $petugass = DB::table('petugas')->whereIn('nip', $idKhanzas)->pluck('nama', 'nip');

        // Petakan ke array template yang telah didefinisikan (dari gambar)
        $mappedTemplate = collect($this->templateJM)->map(function($tpl) use ($semuaData, $pegawais, $dokters, $petugass) {
            $matched = null;
            $id = trim($tpl['id_khanza']);
            
            // 1. Coba cocokkan dengan ID Khanza jika ada di array template
            if (!empty($id)) {
                $matched = $semuaData->firstWhere('kd_dokter', $id);
            } 
            
            // 2. Tentukan Nama asli dari database
            $namaDb = $tpl['nama']; // Fallback menggunakan nama hardcode di atas
            if (!empty($id)) {
                if (isset($pegawais[$id])) {
                    $namaDb = $pegawais[$id];
                } elseif (isset($dokters[$id])) {
                    $namaDb = $dokters[$id];
                } elseif (isset($petugass[$id])) {
                    $namaDb = $petugass[$id];
                }
            }

            return (object) [
                'kode_template'  => $tpl['kode'],
                'nama_template'  => $namaDb, // Nama Live dari Pegawai/Dokter DB
                'kode_id_khanza' => $matched ? $matched->kd_dokter : $id, 
                'nama_khanza'    => $matched ? $matched->nm_dokter : $namaDb,
                'total_ranap'    => $matched ? $matched->total_ranap : 0,
                'total_ralan'    => $matched ? $matched->total_ralan : 0,
                'total_igd'      => $matched ? $matched->total_igd : 0,
                'jml_tindakan'   => $matched ? ($matched->jml_tindakan ?? 0) : 0,
                'jml_tindakan_hd' => $matched ? ($matched->jml_tindakan_hd ?? 0) : 0,
                'jml_tindakan_hd_ralan' => $matched ? ($matched->jml_tindakan_hd_ralan ?? 0) : 0,
                'jml_tindakan_hd_ranap' => $matched ? ($matched->jml_tindakan_hd_ranap ?? 0) : 0,
                'grand_total'    => $matched ? $matched->grand_total : 0,
            ];
        });

        // Sync doctor totals with detail() calculations to guarantee 100% parity between Index and Detail
        $doctorDetailsCache = [];
        $mappedTemplate = $mappedTemplate->map(function ($item) use ($tanggl1, $tanggl2, $cariNomor, &$doctorDetailsCache) {
            if ($item->kode_id_khanza && strpos($item->kode_id_khanza, 'D') === 0 && !$cariNomor) {
                $kd = $item->kode_id_khanza;
                if (!isset($doctorDetailsCache[$kd])) {
                    $subReq = new \Illuminate\Http\Request([
                        'kd_dokter' => $kd,
                        'tgl1' => $tanggl1,
                        'tgl2' => $tanggl2
                    ]);
                    $doctorDetailsCache[$kd] = $this->detail($subReq, true);
                }
                $dets = $doctorDetailsCache[$kd];
                $totRanap = $dets->where('status', 'Ranap')->sum('tarif');
                $totRalan = $dets->where('status', 'Ralan')->sum('tarif');

                $item->total_ranap = $totRanap;
                $item->total_ralan = $totRalan;
                $item->grand_total = $totRanap + $totRalan;
            }
            return $item;
        });

        // -------------------------------------------------------------
        // PEMBAGIAN KHUSUS JASA OPERATOR HD (PARAMEDIS 09964020055)
        // -------------------------------------------------------------
        $kodeKus = 'HD5'; // Kode HD Kus / id_khanza 09964020055
        $hdKus = $mappedTemplate->firstWhere('kode_template', $kodeKus);
        
        if ($hdKus && ($hdKus->jml_tindakan_hd > 0)) {
            $multiplier = $hdKus->jml_tindakan_hd; 
            
            // Hitung rasio ralan dan ranap dari JUMLAH TINDAKAN HD-nya
            // (Karena nominal nominal asuransi sudah di-filter/nol-can agar tidak masuk hitungan main report)
            $totalHdActions = $hdKus->jml_tindakan_hd_ralan + $hdKus->jml_tindakan_hd_ranap;
            $ratioRalan = $totalHdActions > 0 ? ($hdKus->jml_tindakan_hd_ralan / $totalHdActions) : 1;
            $ratioRanap = $totalHdActions > 0 ? ($hdKus->jml_tindakan_hd_ranap / $totalHdActions) : 0;

            // Aturan pembagian (dalam proporsi / per 1 tindakan nilai 25.250)
            $pembagianHD = [
                'HD5'  => 4800, // HD Kus
                'HD8'  => 2700,  // HD Mala
                'HD11' => 2100,  // HD Ria
                'HD3'  => 1900,  // HD Danu
                'HD12' => 1900,  // HD Ronal
                'HD14' => 1900,  // HD Sumo
                'HD13' => 1900,  // HD Sabtina
                'HD15' => 1600,  // HD Sutriyanti
                'HD6'  => 1600,  // HD Lili
                'HD16' => 1600,  // HD Vina
                'HD18' => 1600,  // HD Sayu Putu
                'HD9'  => 450,   // HD Ade Supriatna
                'HD10' => 1200,  // HD Yopi
            ];

            // Jangan reset saldo Kus (karena tindakan susulan >= 2026-12-24 masuk utuh 25.250 ke Kus, sedangkan < 2026-12-24 sudah 0 di query dan ditambahkan lewat distribusi)
            // Iterasi dan distribusikan ke tim
            foreach ($pembagianHD as $kodeTarget => $nilai) {
                // Menemukan object petugas berdasarkan kodenya (SP, HD, dst)
                $targetPetugas = $mappedTemplate->firstWhere('kode_template', $kodeTarget);
                if ($targetPetugas) {
                    $tambahan = $nilai * $multiplier;
                    $tambahanRalan = $tambahan * $ratioRalan;
                    $tambahanRanap = $tambahan * $ratioRanap;

                    $targetPetugas->total_ralan += $tambahanRalan;
                    $targetPetugas->total_ranap += $tambahanRanap;
                    $targetPetugas->grand_total += $tambahan;
                }
            }
        }

        // Rumus Baru Pembagian Jasa Operator HD per Nov 2026 (Patokan Nurmalasari / 0597010062)
        $hdMalaRows = $semuaData->filter(function($row) {
            return in_array(trim($row->kd_dokter), ['0597010062', '597010062']);
        });
        $malaRalan = $hdMalaRows->sum('jml_tindakan_hd_ralan');
        $malaRanap = $hdMalaRows->sum('jml_tindakan_hd_ranap');
        if (($malaRalan + $malaRanap) > 0) {
            $pembagianHDBaru = [
                'HD8'  => 6000, // HD Mala (Nurmalasari)
                'HD11' => 2700, // HD Ria (Choiriah)
                'HD13' => 2100, // HD Sabtina
                'HD3'  => 2000, // HD Danu
                'HD12' => 2000, // HD Ronal
                'HD14' => 2000, // HD Sumo
                'HD15' => 1700, // HD Sutriyanti
                'HD6'  => 1700, // HD Lili
                'HD16' => 1700, // HD Vina
                'HD18' => 1700, // HD Sayu Putu
                'HD9'  => 450,  // HD Ade Supriatna
                'HD10' => 1200, // HD Yopi
            ];

            foreach ($pembagianHDBaru as $kodeTarget => $nilai) {
                $targetPetugas = $mappedTemplate->firstWhere('kode_template', $kodeTarget);
                if ($targetPetugas) {
                    $tambahanRalan = $nilai * $malaRalan;
                    $tambahanRanap = $nilai * $malaRanap;

                    $targetPetugas->total_ralan += $tambahanRalan;
                    $targetPetugas->total_ranap += $tambahanRanap;
                    $targetPetugas->grand_total += ($tambahanRalan + $tambahanRanap);
                }
            }
        }

        // 3. Cari Data Dokter/Paramedis yang ada Jasanya, tetapi BELUM MASUK list Template di atas
        // (Sebagai daftar pengecekan di bawah tabel utama, biar ga miss)
        $unmatchedData = $semuaData->filter(function($item) use ($mappedTemplate) {
            // cek apa kd_dokter sudah masuk ke baris kode_id_khanza pada table mapping di atas
            return !$mappedTemplate->contains('kode_id_khanza', $item->kd_dokter);
        })->map(function($item) {
            return (object) [
                'kode_template'  => '-',
                'nama_template'  => 'TIDAK TERDAFTAR DI TEMPLATE',
                'kode_id_khanza' => $item->kd_dokter,
                'nama_khanza'    => $item->nm_dokter,
                'total_ranap'    => $item->total_ranap,
                'total_ralan'    => $item->total_ralan,
                'total_igd'      => $item->total_igd,
                'grand_total'    => $item->grand_total,
            ];
        })->values();

        if ($isApi) {
            return $mappedTemplate;
        }

        return view('detail-tindakan-umum.jm-bpjs', [
            'actionCari'=> $actionCari,
            'dokter'=> $dokter,
            'penjab'=> $penjab,
            'mappedTemplate' => $mappedTemplate,
            'unmatchedData'  => $unmatchedData,
            'tanggl1' => $tanggl1,
            'tanggl2' => $tanggl2
        ]);
    }

    public function detail(Request $request, $isApi = false)
    {
        $rawDokterAnakFallback = "CASE WHEN operasi.dokter_anak IN ('', '-', '0') AND LOWER(paket_operasi.nm_perawatan) LIKE '%persalinan spontan%' THEN (SELECT rawat_inap_dr.kd_dokter FROM rawat_inap_dr JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw JOIN dokter d2 ON rawat_inap_dr.kd_dokter = d2.kd_dokter JOIN spesialis ON d2.kd_sps = spesialis.kd_sps WHERE rawat_inap_dr.no_rawat = operasi.no_rawat AND spesialis.nm_sps LIKE '%Anak%' AND jns_perawatan_inap.nm_perawatan LIKE '%Visite Dokter Spesialis%' LIMIT 1) ELSE operasi.dokter_anak END";
        $kdDokter = $request->kd_dokter;
        $tanggl1 = $request->tgl1 ?? date('Y-m-01');
        $tanggl2 = $request->tgl2 ?? date('Y-m-t');

        if (!$kdDokter) {
            return redirect('/jm-bpjs')->with('error', 'Kode dokter tidak ditemukan');
        }

        // Ambil nama dokter
        $templateData = collect($this->templateJM)->firstWhere('id_khanza', $kdDokter);
        $kodeTemplate = $templateData ? $templateData['kode'] : $kdDokter;
        $nmDokterFromTemplate = $templateData ? $templateData['nama'] : null;

        $nmDokter = DB::table('dokter')->where('kd_dokter', $kdDokter)->value('nm_dokter')
            ?? DB::table('pegawai')->where('nik', $kdDokter)->value('nama')
            ?? DB::table('petugas')->where('nip', $kdDokter)->value('nama')
            ?? $nmDokterFromTemplate 
            ?? $kdDokter;

        // Base filter for BPJS penjamin + bayar_piutang lunas
        $penjaminFilter = function ($query, $noRawatCol = 'reg_periksa.no_rawat') use ($tanggl1, $tanggl2) {
            $query->where(function($q) { $q->whereIn('penjab.kd_pj', ['BPJ', 'IAK', 'CKI'])->orWhere('penjab.png_jawab', 'like', '%COB%'); });
            $query->whereExists(function ($sub) use ($noRawatCol, $tanggl1, $tanggl2) {
                $sub->select(DB::raw(1))
                    ->from('bayar_piutang')
                    ->whereColumn('bayar_piutang.no_rawat', $noRawatCol)
                    ->whereBetween('bayar_piutang.tgl_bayar', [$tanggl1, $tanggl2]);
            })
            ->whereExists(function ($sub) use ($noRawatCol) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien')
                    ->whereColumn('piutang_pasien.no_rawat', $noRawatCol)
                    ->where('piutang_pasien.status', 'Lunas');
            });
        };

        $details = collect();

        $isDokterUmum = DB::table('spesialis')
            ->join('dokter', 'spesialis.kd_sps', '=', 'dokter.kd_sps')
            ->where('dokter.kd_dokter', $kdDokter)
            ->where('spesialis.nm_sps', 'like', '%UMUM%')
            ->exists();

        // Kode jenis perawatan yang tarifnya harus dari master
        $kodeMaster = ['RJBP0053', 'RJBP0056', 'HD02-BPJ', 'RJBP0043', 'RJBP0055', 'RJBP0054', 'RJBP0030', 'RJBP0073', 'IGDBP0014', 'RJBP0072'];
        $kodeMasterStr = "'" . implode("','", $kodeMaster) . "'";

        // 1. rawat_jl_dr (Ralan)
        $q1 = DB::table('rawat_jl_dr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%USG Kebidanan%' AND jns_perawatan.nm_perawatan NOT LIKE '%(RSBW)%' THEN
                    (CASE WHEN rawat_jl_dr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END) * 0.5
                WHEN '{$kdDokter}' IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%Ultrasonografi (USG)%' THEN 45000
                ELSE
                    (CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_jl_dr.kso > 0 THEN rawat_jl_dr.kso WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END) WHEN rawat_jl_dr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END)
                END as tarif"),
                DB::raw("'Ralan - Tindakan Dokter' as sumber"), DB::raw("'Ralan' as status"), 'rawat_jl_dr.tgl_perawatan', 'rawat_jl_dr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_jl_dr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_dr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ralan')
            ->where(DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE rawat_jl_dr.kd_dokter END"), $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q1);

        // 2. rawat_jl_drpr (Ralan - tarif dokter)
        $q2 = DB::table('rawat_jl_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%USG Kebidanan%' AND jns_perawatan.nm_perawatan NOT LIKE '%(RSBW)%' THEN
                    (CASE WHEN rawat_jl_drpr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) ELSE rawat_jl_drpr.tarif_tindakandr END) * 0.5
                WHEN '{$kdDokter}' IN ('D0000103', 'D0000032', 'D0000016') AND jns_perawatan.nm_perawatan LIKE '%Ultrasonografi (USG)%' THEN 45000
                ELSE
                    (CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_jl_drpr.kso > 0 THEN rawat_jl_drpr.kso ELSE rawat_jl_drpr.tarif_tindakandr END) WHEN rawat_jl_drpr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga Siang IGD Rawat Inap%' THEN 30000 WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) ELSE rawat_jl_drpr.tarif_tindakandr END)
                END as tarif"),
                DB::raw("'Ralan - Tindakan DrPr (Dokter)' as sumber"), DB::raw("'Ralan' as status"), 'rawat_jl_drpr.tgl_perawatan', 'rawat_jl_drpr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ralan')
            ->where(DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE rawat_jl_drpr.kd_dokter END"), $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q2);

        // 3. rawat_inap_dr (Ranap) - tarif dari master jika Jasa Periksa Dokter Jaga
        $q3 = DB::table('rawat_inap_dr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_inap.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_dr.kso > 0 THEN rawat_inap_dr.kso ELSE rawat_inap_dr.tarif_tindakandr END) WHEN rawat_inap_dr.kd_jenis_prw IN ('HD02-BPJ', 'KLS1-BPJ24-125', 'KLS2-BPJ24-125', 'KLS3-BPJ24-125', 'SEN-BPJ24-125', 'UTM-BPJ24-138', 'UTM-BPJ24-139', 'UTM-BPJ24-140', 'UTM-BPJ24-141', 'UTM-BPJ24-154', 'VDY-BPJ24-125', 'VDY-BPJ24-126', 'VDY-BPJ24-127') OR jns_perawatan_inap.nm_perawatan LIKE '%Dokter Umum HD%' OR jns_perawatan_inap.nm_perawatan LIKE '%Visite Dokter Spesialis%' THEN jns_perawatan_inap.tarif_tindakandr WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan_inap.tarif_tindakandr, 50000) ELSE rawat_inap_dr.tarif_tindakandr END as tarif"),
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_dr.kso > 0 THEN rawat_inap_dr.kso ELSE rawat_inap_dr.tarif_tindakandr END) ELSE rawat_inap_dr.tarif_tindakandr END as tarif_rvp"),
                DB::raw("'Ranap - Tindakan Dokter' as sumber"), DB::raw("'Ranap' as status"), 'rawat_inap_dr.tgl_perawatan', 'rawat_inap_dr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_inap_dr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_dr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where(DB::raw("CASE WHEN rawat_inap_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_dr.kd_dokter) END"), trim($kdDokter))
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->when(!$isDokterUmum, function($q) { $q->where('jns_perawatan_inap.nm_perawatan', '!=', 'Pasang dan Lepas DC'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q3);

        // 4. rawat_inap_drpr (Ranap - tarif dokter) - tarif dari master jika Jasa Periksa Dokter Jaga
        $q4 = DB::table('rawat_inap_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_inap.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_drpr.kso > 0 THEN rawat_inap_drpr.kso ELSE rawat_inap_drpr.tarif_tindakandr END) WHEN rawat_inap_drpr.kd_jenis_prw IN ('HD02-BPJ', 'KLS1-BPJ24-125', 'KLS2-BPJ24-125', 'KLS3-BPJ24-125', 'SEN-BPJ24-125', 'UTM-BPJ24-138', 'UTM-BPJ24-139', 'UTM-BPJ24-140', 'UTM-BPJ24-141', 'UTM-BPJ24-154', 'VDY-BPJ24-125', 'VDY-BPJ24-126', 'VDY-BPJ24-127') OR jns_perawatan_inap.nm_perawatan LIKE '%Dokter Umum HD%' OR jns_perawatan_inap.nm_perawatan LIKE '%Visite Dokter Spesialis%' THEN jns_perawatan_inap.tarif_tindakandr WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 WHEN jns_perawatan_inap.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan_inap.tarif_tindakandr, 50000) ELSE rawat_inap_drpr.tarif_tindakandr END as tarif"),
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') THEN (CASE WHEN rawat_inap_drpr.kso > 0 THEN rawat_inap_drpr.kso ELSE rawat_inap_drpr.tarif_tindakandr END) ELSE rawat_inap_drpr.tarif_tindakandr END as tarif_rvp"),
                DB::raw("'Ranap - Tindakan DrPr (Dokter)' as sumber"), DB::raw("'Ranap' as status"), 'rawat_inap_drpr.tgl_perawatan', 'rawat_inap_drpr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where(DB::raw("CASE WHEN rawat_inap_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_inap_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_inap_drpr.kd_dokter) END"), trim($kdDokter))
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->when(!$isDokterUmum, function($q) { $q->where('jns_perawatan_inap.nm_perawatan', '!=', 'Pasang dan Lepas DC'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q4);

        // 5. Operasi (operator1)
        $q5 = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan')) THEN 135000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1
                    WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN operasi.biayaoperator1 
                    WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1
                    WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 
                    END / GREATEST((SELECT COUNT(op3.operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.operator1 <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Operator 1' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.operator1', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5);

        // 5b. Operasi (dokter_anestesi)
        $q5b = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.35
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE operasi.biayaoperator1 * 0.35 END
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.35
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.35
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE operasi.biayaoperator1 * 0.35 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.35 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.dokter_anestesi <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.35 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.dokter_anestesi <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.dokter_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anestesi <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Anestesi' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.dokter_anestesi', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5b);

        // 5c. Operasi (dokter_anak)
        $q5c = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("
                    CASE
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%persalinan spontan%' THEN
                            CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 1' THEN 90000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 80000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 3' THEN 70000
                                ELSE 100000
                            END
                        WHEN (operasi.dokter_anak IS NOT NULL AND operasi.dokter_anak != '' AND operasi.dokter_anak != '-')
                        AND (operasi.dokter_umum IS NULL OR operasi.dokter_umum = '' OR operasi.dokter_umum = '-')
                        THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.15, 2)
                        WHEN (operasi.dokter_anak IS NOT NULL AND operasi.dokter_anak != '' AND operasi.dokter_anak != '-')
                        AND (operasi.dokter_umum IS NOT NULL AND operasi.dokter_umum != '' AND operasi.dokter_umum != '-')
                        THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.075, 2)
                        ELSE 0
                    END / GREATEST((SELECT COUNT(op3.dokter_anak) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anak <> '-'), 1) as tarif
                "),
                DB::raw("'Operasi - Dokter Anak' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->whereRaw("($rawDokterAnakFallback) = ?", [$kdDokter])
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5c);

        // 5d. Operasi (dokter_umum)
        $q5d = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("
                    CASE
                        WHEN (operasi.dokter_umum IS NOT NULL AND operasi.dokter_umum != '' AND operasi.dokter_umum != '-')
                        THEN ROUND((COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) * 0.20 * 0.075, 2)
                        ELSE 0
                    END / GREATEST((SELECT COUNT(op3.dokter_umum) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_umum <> '-'), 1) as tarif
                "),
                DB::raw("'Operasi - Dokter Umum' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->where('operasi.dokter_umum', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5d);

        // 5_ralan. Operasi (operator1) RALAN - nilai murni
        $q5_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 1000000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan' OR reg_periksa.status_lanjut = 'Ralan')) THEN 135000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END
                        ELSE CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END
                    END / GREATEST((SELECT COUNT(op3.operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.operator1 <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Operator 1' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.operator1', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_ralan);

        // 5b_ralan. Operasi (dokter_anestesi) RALAN - nilai murni
        $q5b_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.35
                        ELSE CASE WHEN paket_operasi.dokter_anestesi > 0 THEN paket_operasi.dokter_anestesi WHEN operasi.biayadokter_anestesi > 0 THEN operasi.biayadokter_anestesi ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.35 END
                    END / GREATEST((SELECT COUNT(op3.dokter_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anestesi <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Anestesi' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.dokter_anestesi', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5b_ralan);

        // 5c_ralan. Operasi (dokter_anak) RALAN - nilai murni
        $q5c_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("(CASE WHEN paket_operasi.dokter_anak > 0 THEN paket_operasi.dokter_anak ELSE operasi.biayadokter_anak END) / GREATEST((SELECT COUNT(op3.dokter_anak) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_anak <> '-'), 1) as tarif"),
                DB::raw("'Operasi - Dokter Anak' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->whereRaw("($rawDokterAnakFallback) = ?", [$kdDokter])
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5c_ralan);

        // 5d_ralan. Operasi (dokter_umum) RALAN - nilai murni
        $q5d_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("(CASE WHEN paket_operasi.dokter_umum > 0 THEN paket_operasi.dokter_umum ELSE operasi.biaya_dokter_umum END) / GREATEST((SELECT COUNT(op3.dokter_umum) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.dokter_umum <> '-'), 1) as tarif"),
                DB::raw("'Operasi - Dokter Umum' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('operasi.dokter_umum', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5d_ralan);

        // 5e. Operasi (asisten_operator1) RANAP
        $q5_asisten = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%phaco%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%fako%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%katarak%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%glucoma%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%glaucoma%') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%a.l%')) THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan')) THEN 20250
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan')) THEN 150000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN (CASE WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END) * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE operasi.biayaoperator1 * 0.15 END
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.15
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.15
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.15
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE operasi.biayaoperator1 * 0.15 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.15 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_operator1 <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.15 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_operator1 <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.asisten_operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_operator1 <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Asisten Operator 1' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.asisten_operator1', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_asisten);

        // 5e_ralan. Operasi (asisten_operator1) RALAN
        $q5_asisten_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%phaco%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%fako%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%katarak%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%glucoma%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%glaucoma%') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%a.l%')) THEN 0
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.15
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan')) THEN 20250
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino (rj)%' OR (LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' AND (LOWER(paket_operasi.nm_perawatan) LIKE '%(rj)%' OR operasi.status = 'Ralan')) THEN 150000
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 WHEN operasi.biayaoperator1 > 0 THEN operasi.biayaoperator1 ELSE 135000 END) * 0.15
                        ELSE CASE WHEN paket_operasi.asisten_operator1 > 0 THEN paket_operasi.asisten_operator1 WHEN operasi.biayaasisten_operator1 > 0 THEN operasi.biayaasisten_operator1 ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.15 END
                    END / GREATEST((SELECT COUNT(op3.asisten_operator1) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_operator1 <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Asisten Operator 1' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.asisten_operator1', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_asisten_ralan);

        // 5f. Operasi (asisten_anestesi) RANAP
        $q5_asisten_anestesi = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN
                            (CASE 
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) IN ('Kelas 1', 'Kelas Utama', 'Kelas VIP', 'Kelas VVIP') THEN 5580000
                                WHEN (SELECT kamar.kelas FROM kamar_inap INNER JOIN kamar ON kamar_inap.kd_kamar = kamar.kd_kamar WHERE kamar_inap.no_rawat = operasi.no_rawat ORDER BY kamar_inap.tgl_masuk ASC LIMIT 1) = 'Kelas 2' THEN 4700000
                                ELSE 3750000
                            END) * 0.10
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' THEN CASE WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE operasi.biayaoperator1 * 0.10 END
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab NOT LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN operasi.biayaoperator1 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND penjab.png_jawab LIKE '%COB%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%khusus%' AND LOWER(paket_operasi.nm_perawatan) NOT LIKE '%sedang%' THEN operasi.biayaoperator1 * 0.10
                        WHEN operasi.operator1 IN ('D0000111', 'D0000110') AND (LOWER(paket_operasi.nm_perawatan) LIKE '%intratimpani%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%lokal%') THEN operasi.biayaoperator1 * 0.10
                        WHEN (LOWER(paket_operasi.nm_perawatan) LIKE '%khusus%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%besar%') AND (SELECT COUNT(op_count.no_rawat) FROM operasi op_count WHERE op_count.no_rawat = operasi.no_rawat) = 1 AND (COALESCE(piutang_pasien.totalpiutang, 0) = 0 OR (COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) >= COALESCE(piutang_pasien.totalpiutang, 0)) THEN CASE WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE operasi.biayaoperator1 * 0.10 END
                        WHEN operasi.operator1 IN ('D0000043', 'D0000051') THEN GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) + (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.10 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_anestesi <> '-'), 1)
                        ELSE GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)) - (COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan_inap.nm_perawatan LIKE '%Alat DJ STENT%') AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%dr. Exsa%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Nasrulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Narrow Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Broad Plate%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Ansorulloh%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Endoscopy Urologi%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Alat Orthopedi K - Nail%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%External Fixator%' AND jns_perawatan_inap.nm_perawatan NOT LIKE '%Small T. Plate%' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = operasi.no_rawat), 0) ), 0) * 0.20 * 0.10 / GREATEST((SELECT COUNT(DISTINCT op_total.kode_paket) FROM operasi op_total WHERE op_total.no_rawat = operasi.no_rawat AND op_total.asisten_anestesi <> '-'), 1)
                    END / GREATEST((SELECT COUNT(op3.asisten_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_anestesi <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Asisten Anestesi' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.asisten_anestesi', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_asisten_anestesi);

        // 5f_ralan. Operasi (asisten_anestesi) RALAN
        $q5_asisten_anestesi_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%bonggol%' THEN 3750000 * 0.10
                        ELSE CASE WHEN paket_operasi.asisten_anestesi > 0 THEN paket_operasi.asisten_anestesi WHEN operasi.biayaasisten_anestesi > 0 THEN operasi.biayaasisten_anestesi ELSE (CASE WHEN paket_operasi.operator1 > 0 THEN paket_operasi.operator1 ELSE operasi.biayaoperator1 END) * 0.10 END
                    END / GREATEST((SELECT COUNT(op3.asisten_anestesi) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.asisten_anestesi <> '-'), 1), 2) as tarif"),
                DB::raw("'Operasi - Asisten Anestesi' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.asisten_anestesi', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_asisten_anestesi_ralan);

        // 5g. Operasi (omloop) RANAP (Khusus Mata)
        $q5_omloop = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    CASE 
                        WHEN LOWER(paket_operasi.nm_perawatan) LIKE '%eksisi%' OR LOWER(paket_operasi.nm_perawatan) LIKE '%cimino%' THEN operasi.biaya_omloop
                        WHEN (SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1) LIKE '%MATA%' THEN
                            GREATEST((COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = operasi.no_rawat), 0) + COALESCE(piutang_pasien.uangmuka, 0) + COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = operasi.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)), 0) * 0.225 * 0.05
                        ELSE 0
                    END / GREATEST((SELECT COUNT(op3.omloop) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.omloop <> '-'), 1)
                , 2) as tarif"),
                DB::raw("'Operasi - Omloop' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.omloop', $kdDokter)
            ->whereNotIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])
            ->where('paket_operasi.nm_perawatan', 'not like', '%(rj)%')
            ->where('operasi.status', '!=', 'Ralan')
            ->where('reg_periksa.status_lanjut', '!=', 'Ralan')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })
            ->where(function($q) { 
                $q->where(DB::raw("(SELECT spesialis.nm_sps FROM dokter INNER JOIN spesialis ON dokter.kd_sps = spesialis.kd_sps WHERE dokter.kd_dokter = operasi.operator1 LIMIT 1)"), 'LIKE', '%MATA%')
                  ->orWhere('paket_operasi.nm_perawatan', 'LIKE', '%eksisi%')
                  ->orWhere('paket_operasi.nm_perawatan', 'LIKE', '%cimino%');
            })->get();
        $details = $details->merge($q5_omloop);

        // 5g_ralan. Operasi (omloop) RALAN (Khusus Mata)
        $q5_omloop_ralan = DB::table('operasi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'paket_operasi.nm_perawatan',
                DB::raw("ROUND(
                    (CASE WHEN paket_operasi.omloop > 0 THEN paket_operasi.omloop ELSE operasi.biaya_omloop END) / GREATEST((SELECT COUNT(op3.omloop) FROM operasi op3 WHERE op3.no_rawat = operasi.no_rawat AND op3.kode_paket = operasi.kode_paket AND op3.omloop <> '-'), 1)
                , 2) as tarif"),
                DB::raw("'Operasi - Omloop' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
            ->leftJoin('rvp_klaim_bpjs', 'operasi.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->leftJoin('piutang_pasien', 'operasi.no_rawat', '=', 'piutang_pasien.no_rawat')
            ->where('operasi.omloop', $kdDokter)
            ->where(function($q) { $q->whereIn('operasi.kode_paket', ['RJ-001', 'RJ-002', 'RJ-003'])->orWhere('paket_operasi.nm_perawatan', 'like', '%(rj)%')->orWhere('operasi.status', 'Ralan')->orWhere('reg_periksa.status_lanjut', 'Ralan'); })
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q5_omloop_ralan);

        // 6. Radiologi (kd_dokter - PJ Rad)
        $q6 = DB::table('periksa_radiologi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_radiologi.nm_perawatan',
                DB::raw("periksa_radiologi.tarif_tindakan_dokter as tarif"),
                DB::raw("'Radiologi - PJ Rad' as sumber"), DB::raw("reg_periksa.status_lanjut as status"))
            ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->leftJoin('jns_perawatan_radiologi', 'periksa_radiologi.kd_jenis_prw', '=', 'jns_perawatan_radiologi.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('periksa_radiologi.kd_dokter', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q6);

        // 7. Radiologi (dokter_perujuk)
        $q7 = DB::table('periksa_radiologi')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_radiologi.nm_perawatan',
                DB::raw("periksa_radiologi.tarif_perujuk as tarif"),
                DB::raw("'Radiologi - Perujuk' as sumber"), DB::raw("reg_periksa.status_lanjut as status"))
            ->join('reg_periksa', 'periksa_radiologi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->leftJoin('jns_perawatan_radiologi', 'periksa_radiologi.kd_jenis_prw', '=', 'jns_perawatan_radiologi.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('periksa_radiologi.dokter_perujuk', $kdDokter)
            ->where('periksa_radiologi.tarif_perujuk', '>', 0)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q7);

        // 8. Lab PA (dokter_perujuk)
        $q8 = DB::table('periksa_lab')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_lab.nm_perawatan',
                DB::raw("CASE 
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                    WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_perujuk 
                    ELSE periksa_lab.tarif_perujuk 
                END as tarif"),
                DB::raw("'Lab PA - Perujuk' as sumber"), DB::raw("reg_periksa.status_lanjut as status"))
            ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('periksa_lab.dokter_perujuk', $kdDokter)
            ->where('periksa_lab.dokter_perujuk', 'D0000133')
            ->where('jns_perawatan_lab.kategori', 'PA')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q8);

        // 9. Lab PA (kd_dokter - PJ Lab)
        $q9 = DB::table('periksa_lab')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_lab.nm_perawatan',
                DB::raw("CASE 
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan operasi ukuran > 3 cm%' THEN 180000
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%HISTOPATOLOGIK%' AND jns_perawatan_lab.nm_perawatan LIKE '%Jaringan biopsi%' THEN 120000
                    WHEN jns_perawatan_lab.nm_perawatan LIKE '%SITOLOGI%' AND jns_perawatan_lab.nm_perawatan LIKE '%Cairan pleura%' THEN 120000
                    WHEN periksa_lab.kd_jenis_prw IN ('PA-BPJ-001', 'PA-BPJ-002', 'PA-BPJ-003', 'PA-BPJ-004', 'PA-BPJ-005', 'PA-BPJ-006', 'PA-BPJ-007', 'PA-BPJ-008', 'PA-BPJ-009') THEN jns_perawatan_lab.tarif_tindakan_dokter 
                    ELSE periksa_lab.tarif_tindakan_dokter 
                END as tarif"),
                DB::raw("'Lab PA - PJ Lab' as sumber"), DB::raw("reg_periksa.status_lanjut as status"))
            ->join('reg_periksa', 'periksa_lab.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_lab', 'periksa_lab.kd_jenis_prw', '=', 'jns_perawatan_lab.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('periksa_lab.kd_dokter', $kdDokter)
            ->where('jns_perawatan_lab.kategori', 'PA')
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q9);

        // 10. rawat_jl_pr (Paramedis Ralan)
        $q10 = DB::table('rawat_jl_pr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("rawat_jl_pr.tarif_tindakanpr as tarif"),
                DB::raw("'Ralan - Paramedis' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ralan')
            ->where('rawat_jl_pr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q10);

        // 11. rawat_inap_pr (Paramedis Ranap)
        $q11 = DB::table('rawat_inap_pr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_inap.nm_perawatan',
                DB::raw("rawat_inap_pr.tarif_tindakanpr as tarif"),
                DB::raw("'Ranap - Paramedis' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'rawat_inap_pr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_pr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where('rawat_inap_pr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q11);

        // 12. rawat_jl_dr Ranap (tindakan ralan pada pasien ranap)
        $q12 = DB::table('rawat_jl_dr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN rawat_jl_dr.kso WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 WHEN rawat_jl_dr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END as tarif"),
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN rawat_jl_dr.kso WHEN jns_perawatan.nm_perawatan LIKE '%On Call Service R. ICU%' OR (jns_perawatan.nm_perawatan LIKE '%On Call Service%' AND penjab.png_jawab NOT LIKE '%COB%') THEN LEAST(rawat_jl_dr.tarif_tindakandr, 15000) ELSE rawat_jl_dr.tarif_tindakandr END as tarif_rvp"),
                DB::raw("'Ranap - Tind. Ralan Dokter' as sumber"), DB::raw("'Ranap' as status"), 'rawat_jl_dr.tgl_perawatan', 'rawat_jl_dr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_jl_dr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_dr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(DB::raw("CASE WHEN rawat_jl_dr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_dr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_dr.kd_dokter) END"), $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q12);

        // 13. rawat_jl_drpr Ranap (tindakan ralan dr+pr pada pasien ranap)
        $q13 = DB::table('rawat_jl_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN rawat_jl_drpr.kso WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Jalan%' OR jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga IGD Rawat Inap%' THEN 50000 WHEN rawat_jl_drpr.kd_jenis_prw IN ({$kodeMasterStr}) OR jns_perawatan.nm_perawatan LIKE '%Dokter Umum HD%' THEN jns_perawatan.tarif_tindakandr WHEN jns_perawatan.nm_perawatan LIKE '%Jasa Periksa Dokter Jaga%' THEN LEAST(jns_perawatan.tarif_tindakandr, 50000) ELSE rawat_jl_drpr.tarif_tindakandr END as tarif"),
                DB::raw("CASE WHEN '{$kdDokter}' = 'D0000110' AND (jns_perawatan.nm_perawatan LIKE '%Sewa Alat%' OR jns_perawatan.nm_perawatan LIKE '%Alat Orthopedi%' OR jns_perawatan.nm_perawatan LIKE '%Alat DJ STENT%') THEN rawat_jl_drpr.kso ELSE rawat_jl_drpr.tarif_tindakandr END as tarif_rvp"),
                DB::raw("'Ranap - Tind. Ralan DrPr' as sumber"), DB::raw("'Ranap' as status"), 'rawat_jl_drpr.tgl_perawatan', 'rawat_jl_drpr.jam_rawat', 'penjab.png_jawab as png_jawab')
            ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where(DB::raw("CASE WHEN rawat_jl_drpr.kd_jenis_prw = 'HD02-BPJ' THEN 'D0000033' WHEN rawat_jl_drpr.kd_jenis_prw = 'HD04-BPJ' THEN 'D0000115' ELSE TRIM(rawat_jl_drpr.kd_dokter) END"), $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q13);

        // 14. rawat_jl_drpr Paramedis (tindakan ralan dr+pr pada paramedis)
        $q14 = DB::table('rawat_jl_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("rawat_jl_drpr.tarif_tindakanpr as tarif"),
                DB::raw("'Ralan - Paramedis DrPr' as sumber"), DB::raw("'Ralan' as status"))
            ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ralan')
            ->where('rawat_jl_drpr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q14);

        // 15. rawat_inap_drpr Paramedis (tindakan ranap dr+pr pada paramedis)
        $q15 = DB::table('rawat_inap_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan_inap.nm_perawatan',
                DB::raw("rawat_inap_drpr.tarif_tindakanpr as tarif"),
                DB::raw("'Ranap - Paramedis DrPr' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->whereRaw("LOWER(jns_perawatan_inap.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where('rawat_inap_drpr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })->get();
        $details = $details->merge($q15);

        // 16. rawat_jl_pr Paramedis Ranap (tindakan ralan pada paramedis utk ranap)
        $q16 = DB::table('rawat_jl_pr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("rawat_jl_pr.tarif_tindakanpr as tarif"),
                DB::raw("'Ralan - Paramedis' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where('rawat_jl_pr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })
            ->get();
        $details = $details->merge($q16);

        // 17. rawat_jl_drpr Paramedis Ranap (tindakan ralan dr+pr pada paramedis utk ranap)
        $q17 = DB::table('rawat_jl_drpr')
            ->select('reg_periksa.no_rawat', 'pasien.nm_pasien', 'jns_perawatan.nm_perawatan',
                DB::raw("rawat_jl_drpr.tarif_tindakanpr as tarif"),
                DB::raw("'Ranap - Paramedis DrPr' as sumber"), DB::raw("'Ranap' as status"))
            ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->where('reg_periksa.status_lanjut', 'Ranap')
            ->whereRaw("LOWER(jns_perawatan.nm_perawatan) NOT LIKE '%treadmill%'")
            ->where('rawat_jl_drpr.nip', $kdDokter)
            ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); })
            ->get();
        $details = $details->merge($q17);

        // Apply proportional Visite calculation logic for Specialist doctors
        $isSp = DB::table('dokter')
            ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
            ->where('dokter.kd_dokter', $kdDokter)
            ->where('spesialis.nm_sps', '!=', 'UMUM')
            ->exists();

        if ($details->count() > 0) {
            $noRawats = $details->pluck('no_rawat')->unique()->toArray();

            // Filter out transactions from previous stay periods when a patient has a multi-period stay (with a gap > 1 day)
            $multiStayStarts = [];
            $allKamars = DB::table('kamar_inap')
                ->whereIn('no_rawat', $noRawats)
                ->orderBy('tgl_masuk', 'asc')
                ->orderBy('jam_masuk', 'asc')
                ->orderBy('tgl_keluar', 'asc')
                ->get()
                ->groupBy('no_rawat');

            foreach ($allKamars as $nr => $kList) {
                if ($kList->count() > 1) {
                    $latestGapIndex = -1;
                    for ($i = 1; $i < $kList->count(); $i++) {
                        $prevExit = strtotime($kList[$i-1]->tgl_keluar);
                        $currEntry = strtotime($kList[$i]->tgl_masuk);
                        if (($currEntry - $prevExit) > 86400) { // Gap > 1 day
                            $latestGapIndex = $i;
                        }
                    }
                    if ($latestGapIndex !== -1) {
                        $multiStayStarts[$nr] = date('Y-m-d', strtotime($kList[$latestGapIndex]->tgl_masuk));
                    }
                }
            }

            // Pasien operasi (tgl_bayar >= 2026-12-24) dikecualikan dari filter jeda kamar > 1 hari agar konsultasi pra-operasi tetap dibayar
            if (!empty($multiStayStarts)) {
                $opMultiRawats = DB::table('operasi')
                    ->join('bayar_piutang', 'operasi.no_rawat', '=', 'bayar_piutang.no_rawat')
                    ->whereIn('operasi.no_rawat', array_keys($multiStayStarts))
                    ->where('bayar_piutang.tgl_bayar', '>=', '2026-12-24')
                    ->distinct()
                    ->pluck('operasi.no_rawat');
                foreach ($opMultiRawats as $opNr) {
                    unset($multiStayStarts[$opNr]);
                }
            }

            if (!empty($multiStayStarts)) {
                $details = $details->map(function($item) use ($multiStayStarts, $isSp) {
                    if ($item->status === 'Ranap' && isset($multiStayStarts[$item->no_rawat]) && isset($item->tgl_perawatan)) {
                        if ($item->tgl_perawatan < $multiStayStarts[$item->no_rawat]) {
                            $isVisiteLike = stripos($item->nm_perawatan, 'visite') !== false || stripos($item->nm_perawatan, 'konsul') !== false || stripos($item->nm_perawatan, 'jasa periksa') !== false;
                            
                            if ($isVisiteLike && $isSp) {
                                $item->tarif = 0;
                                if (isset($item->tarif_rvp)) {
                                    $item->tarif_rvp = 0;
                                }
                            }
                        }
                    }
                    return $item;
                });
            }

            $operatedDocs = DB::table('operasi')
                ->whereIn('operasi.no_rawat', $noRawats)
                ->leftJoin('paket_operasi', 'operasi.kode_paket', '=', 'paket_operasi.kode_paket')
                ->leftJoin('dokter', 'operasi.operator1', '=', 'dokter.kd_dokter')
                ->leftJoin('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->select('operasi.no_rawat', 'operasi.operator1', 'operasi.dokter_anestesi', DB::raw("($rawDokterAnakFallback) as dokter_anak"), 'operasi.dokter_umum', 'spesialis.nm_sps as operator1_nmsps')
                ->get();

            $operators = [];
            $surgeryDoctors = [];
            $operatorSpecialties = [];
            foreach ($operatedDocs as $op) {
                if ($op->operator1) {
                    $operators[$op->no_rawat][$op->operator1] = true;
                    $surgeryDoctors[$op->no_rawat][$op->operator1] = true;
                    if ($op->operator1_nmsps && $op->operator1_nmsps != 'UMUM') {
                        $operatorSpecialties[$op->no_rawat][] = $op->operator1_nmsps;
                    }
                }
                if ($op->dokter_anestesi && $op->dokter_anestesi != '-') {
                    $surgeryDoctors[$op->no_rawat][$op->dokter_anestesi] = true;
                }
                if ($op->dokter_anak && $op->dokter_anak != '-') {
                    $surgeryDoctors[$op->no_rawat][$op->dokter_anak] = true;
                }
            }

            if (!empty($operatorSpecialties)) {
                $sameSpecialtyDocs = DB::table('dokter')
                    ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                    ->whereIn('spesialis.nm_sps', collect($operatorSpecialties)->flatten()->unique()->toArray())
                    ->where('spesialis.nm_sps', '!=', 'UMUM')
                    ->select('dokter.kd_dokter', 'spesialis.nm_sps')
                    ->get();
                    
                foreach ($operatorSpecialties as $rawatNo => $spsList) {
                    foreach ($sameSpecialtyDocs as $doc) {
                        if (in_array($doc->nm_sps, $spsList)) {
                            $surgeryDoctors[$rawatNo][$doc->kd_dokter] = true;
                        }
                    }
                }
            }

            // Peta DPJP per no_rawat (dipakai baik cabang spesialis maupun non-spesialis)
            $dpjpDoctors = [];
            DB::table('dpjp_ranap')
                ->whereIn('no_rawat', $noRawats)
                ->select('no_rawat', 'kd_dokter')
                ->get()
                ->each(function ($d) use (&$dpjpDoctors) {
                    $dpjpDoctors[$d->no_rawat][$d->kd_dokter] = true;
                });

            $firstJagaIgdDocs = [];
            if (!empty($noRawats)) {
                $q1_jaga = DB::table('rawat_jl_dr')
                    ->join('jns_perawatan', 'rawat_jl_dr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                    ->whereIn('rawat_jl_dr.no_rawat', $noRawats)
                    ->where('jns_perawatan.nm_perawatan', 'like', '%Jasa Periksa Dokter Jaga%')
                    ->select('rawat_jl_dr.no_rawat', 'rawat_jl_dr.kd_dokter', 'rawat_jl_dr.tgl_perawatan', 'rawat_jl_dr.jam_rawat');
                    
                $q2_jaga = DB::table('rawat_inap_dr')
                    ->join('jns_perawatan_inap', 'rawat_inap_dr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                    ->whereIn('rawat_inap_dr.no_rawat', $noRawats)
                    ->where('jns_perawatan_inap.nm_perawatan', 'like', '%Jasa Periksa Dokter Jaga%')
                    ->select('rawat_inap_dr.no_rawat', 'rawat_inap_dr.kd_dokter', 'rawat_inap_dr.tgl_perawatan', 'rawat_inap_dr.jam_rawat');
                    
                $q3_jaga = DB::table('rawat_inap_drpr')
                    ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                    ->whereIn('rawat_inap_drpr.no_rawat', $noRawats)
                    ->where('jns_perawatan_inap.nm_perawatan', 'like', '%Jasa Periksa Dokter Jaga%')
                    ->select('rawat_inap_drpr.no_rawat', 'rawat_inap_drpr.kd_dokter', 'rawat_inap_drpr.tgl_perawatan', 'rawat_inap_drpr.jam_rawat');
                    
                $q4_jaga = DB::table('rawat_jl_drpr')
                    ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                    ->whereIn('rawat_jl_drpr.no_rawat', $noRawats)
                    ->where('jns_perawatan.nm_perawatan', 'like', '%Jasa Periksa Dokter Jaga%')
                    ->select('rawat_jl_drpr.no_rawat', 'rawat_jl_drpr.kd_dokter', 'rawat_jl_drpr.tgl_perawatan', 'rawat_jl_drpr.jam_rawat');
                    
                $allJaga = $q1_jaga->unionAll($q2_jaga)->unionAll($q3_jaga)->unionAll($q4_jaga)->get();
                
                $groupedJaga = $allJaga->groupBy('no_rawat');
                foreach ($groupedJaga as $nr => $items) {
                    $first = $items->sortBy(function($i) {
                        return ($i->tgl_perawatan ?? '9999-12-31') . ' ' . ($i->jam_rawat ?? '23:59:59');
                    })->first();
                    
                    if ($first) {
                        $firstJagaIgdDocs[$nr] = trim($first->kd_dokter);
                    }
                }
            }

            // Pre-scan: dokter umum pertama yang menginput Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan
            // (fallback 50.000 pada pasien Ranap jika belum ada Jasa Periksa Dokter Jaga)
            $firstJasaPeriksaUmumRjDocs = [];
            if (!empty($noRawats)) {
                $q1_umum_rj = DB::table('rawat_jl_dr')
                    ->join('jns_perawatan', 'rawat_jl_dr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                    ->whereIn('rawat_jl_dr.no_rawat', $noRawats)
                    ->where('jns_perawatan.nm_perawatan', 'like', '%Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan%')
                    ->select('rawat_jl_dr.no_rawat', 'rawat_jl_dr.kd_dokter', 'rawat_jl_dr.tgl_perawatan', 'rawat_jl_dr.jam_rawat');

                $q2_umum_rj = DB::table('rawat_jl_drpr')
                    ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                    ->whereIn('rawat_jl_drpr.no_rawat', $noRawats)
                    ->where('jns_perawatan.nm_perawatan', 'like', '%Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan%')
                    ->select('rawat_jl_drpr.no_rawat', 'rawat_jl_drpr.kd_dokter', 'rawat_jl_drpr.tgl_perawatan', 'rawat_jl_drpr.jam_rawat');

                $allUmumRj = $q1_umum_rj->unionAll($q2_umum_rj)->get();
                foreach ($allUmumRj->groupBy('no_rawat') as $nr => $items) {
                    $first = $items->sortBy(function($i) {
                        return ($i->tgl_perawatan ?? '9999-12-31') . ' ' . ($i->jam_rawat ?? '23:59:59');
                    })->first();
                    if ($first) {
                        $firstJasaPeriksaUmumRjDocs[$nr] = trim($first->kd_dokter);
                    }
                }
            }

            // Global pre-scan for HD: simpan kd_dokter asli per no_rawat per kd_jenis_prw HD
            // Mapping HD: HD02-BPJ -> D0000033, HD04-BPJ -> D0000115
            // Jika kd_dokter asli di DB tidak sesuai mapping, tarif = 0
            $hdRealDoctors = [];
            if (!empty($noRawats)) {
                $hdRows = DB::table('rawat_jl_dr')
                    ->whereIn('rawat_jl_dr.no_rawat', $noRawats)
                    ->whereIn('rawat_jl_dr.kd_jenis_prw', ['HD02-BPJ', 'HD04-BPJ'])
                    ->select('rawat_jl_dr.no_rawat', 'rawat_jl_dr.kd_jenis_prw', 'rawat_jl_dr.kd_dokter')
                    ->get();
                
                foreach ($hdRows as $row) {
                    $hdRealDoctors[$row->no_rawat][$row->kd_jenis_prw] = trim($row->kd_dokter);
                }
            }

            $anestesiDocsMap = array_flip(DB::table('dokter')->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')->where('spesialis.nm_sps', 'like', '%anas%')->orWhere('spesialis.nm_sps', 'like', '%anes%')->pluck('kd_dokter')->toArray());

            if ($isSp) {
                $visitsDr = DB::table('rawat_inap_dr')
                    ->join('dokter', 'rawat_inap_dr.kd_dokter', '=', 'dokter.kd_dokter')
                    ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                    ->join('jns_perawatan_inap', 'rawat_inap_dr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                    ->whereIn('rawat_inap_dr.no_rawat', $noRawats)
                    ->where('spesialis.nm_sps', '!=', 'UMUM')
                    ->where(function($q) {
                        $q->where(function($q2) {
                            $q2->where('jns_perawatan_inap.nm_perawatan', 'like', '%visite%')
                               ->where('jns_perawatan_inap.nm_perawatan', 'not like', '%visite hd%');
                        })
                        ->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%konsultasi%');
                    })
                    ->select('rawat_inap_dr.no_rawat', DB::raw('TRIM(rawat_inap_dr.kd_dokter) as kd_dokter'), 'jns_perawatan_inap.nm_perawatan');

                $visitsDrPr = DB::table('rawat_inap_drpr')
                    ->join('dokter', 'rawat_inap_drpr.kd_dokter', '=', 'dokter.kd_dokter')
                    ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                    ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                    ->whereIn('rawat_inap_drpr.no_rawat', $noRawats)
                    ->where('spesialis.nm_sps', '!=', 'UMUM')
                    ->where(function($q) {
                        $q->where(function($q2) {
                            $q2->where('jns_perawatan_inap.nm_perawatan', 'like', '%visite%')
                               ->where('jns_perawatan_inap.nm_perawatan', 'not like', '%visite hd%');
                        })
                        ->orWhere('jns_perawatan_inap.nm_perawatan', 'like', '%konsultasi%');
                    })
                    ->select('rawat_inap_drpr.no_rawat', DB::raw('TRIM(rawat_inap_drpr.kd_dokter) as kd_dokter'), 'jns_perawatan_inap.nm_perawatan');

                $visits = $visitsDr->unionAll($visitsDrPr)->get();

                $visiteCounts = [];
                foreach ($visits as $v) {
                    $visiteCounts[$v->no_rawat][] = $v;
                }

                $validVisits = [];
                foreach ($visiteCounts as $noRawat => $rawList) {
                    $filteredList = [];
                    foreach ($rawList as $v) {
                        $isSurgDoc = isset($surgeryDoctors[$noRawat][trim($v->kd_dokter)]);
                        if ($isSurgDoc) {
                            continue;
                        }
                        $isVisiteOrKonsul = (stripos($v->nm_perawatan, 'visite') !== false && stripos($v->nm_perawatan, 'visite hd') === false)
                            || stripos($v->nm_perawatan, 'konsultasi') !== false;

                        if ($isVisiteOrKonsul) {
                            $filteredList[] = $v;
                        }
                    }
                    
                    if (count($filteredList) > 0) {
                        $validVisits[$noRawat] = $filteredList;
                    }
                }

                $claims = DB::table('piutang_pasien')
                    ->whereIn('piutang_pasien.no_rawat', $noRawats)
                    ->join('reg_periksa', 'piutang_pasien.no_rawat', '=', 'reg_periksa.no_rawat')
                    ->leftJoin('rvp_klaim_bpjs', 'piutang_pasien.no_rawat', '=', 'rvp_klaim_bpjs.no_rawat')
                    ->select(
                        'piutang_pasien.no_rawat',
                        DB::raw('(COALESCE(rvp_klaim_bpjs.dibayarbpjs, 0) + COALESCE(rvp_klaim_bpjs.sudahdibayar, 0) + COALESCE(rvp_klaim_bpjs.uangmuka, 0)) as total_inacbg'),
                        DB::raw('
                            GREATEST(
                                (
                                    COALESCE((SELECT SUM(besar_cicilan) FROM bayar_piutang WHERE no_rawat = piutang_pasien.no_rawat), 0) + 
                                    COALESCE(piutang_pasien.uangmuka, 0) + 
                                    COALESCE((SELECT SUM(sisapiutang) FROM detail_piutang_pasien WHERE no_rawat = piutang_pasien.no_rawat AND kd_pj != reg_periksa.kd_pj), 0)
                                ) - COALESCE((SELECT SUM(CASE WHEN (jns_perawatan_inap.nm_perawatan LIKE \'%Sewa Alat%\' OR jns_perawatan_inap.nm_perawatan LIKE \'%Alat Orthopedi%\' OR jns_perawatan_inap.nm_perawatan LIKE \'%Alat DJ STENT%\') AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%dr Exsa%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%dr. Exsa%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Nasrulloh%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Narrow Plate%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Broad Plate%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Ansorulloh%\' AND jns_perawatan_inap.nm_perawatan NOT LIKE \'%Endoscopy Urologi%\' THEN jns_perawatan_inap.kso ELSE rawat_inap_dr.kso END) FROM rawat_inap_dr INNER JOIN jns_perawatan_inap ON rawat_inap_dr.kd_jenis_prw = jns_perawatan_inap.kd_jenis_prw WHERE rawat_inap_dr.no_rawat = piutang_pasien.no_rawat), 0), 0
                            ) as total_claim
                        ')
                    )
                    ->get()
                    ->keyBy('no_rawat');

                // Gabungkan operasi kembar (duplikat) lalu jumlahkan tarif pecahannya (split fee)
                $details = $details->groupBy(function($item) {
                    if (isset($item->sumber) && stripos($item->sumber, 'Operasi') !== false) {
                        return $item->no_rawat . '|' . $item->nm_perawatan . '|' . $item->sumber;
                    }
                    return spl_object_hash($item);
                })->map(function($group) {
                    $first = $group->first();
                    if ($group->count() > 1) {
                        $first->tarif = $group->sum('tarif');
                    }
                    return $first;
                })->values();

                $processedNoRawats = [];
                $jagaIgdProcessedDetail = [];
                $intubasiProcessedDetail = [];

                $details = $details->sortBy(function($item) {
                    return ($item->tgl_perawatan ?? '9999-12-31') . ' ' . ($item->jam_rawat ?? '23:59:59');
                })->values();

                // Pre-scan: Jika ada tindakan Punksi Pleural lebih dari 1x pada pasien yang sama, ambil yang terbesar
                $punksiByNoRawatDetail = [];
                foreach ($details as $it) {
                    if (stripos($it->nm_perawatan, 'Punksi') !== false && stripos($it->nm_perawatan, 'Blass') === false) {
                        $punksiByNoRawatDetail[$it->no_rawat][] = $it;
                    }
                }
                foreach ($punksiByNoRawatDetail as $pNoRawat => $pList) {
                    if (count($pList) > 1) {
                        usort($pList, function($a, $b) {
                            $tarifA = (float) ($a->tarif ?? 0);
                            $tarifB = (float) ($b->tarif ?? 0);
                            return $tarifB <=> $tarifA;
                        });
                        for ($i = 1; $i < count($pList); $i++) {
                            $pList[$i]->is_duplicate_punksi = true;
                        }
                    }
                }

                // Combine multiple operations per no_rawat + sumber with DIFFERENT nm_perawatan:
                // sum tariffs into the first, zero out the rest.
                // If same nm_perawatan (same kode_paket, different operators), don't combine.
                $opByNoRawatSumber = [];
                foreach ($details as $it) {
                    if (stripos($it->sumber ?? '', 'Operasi') !== false) {
                        $key = $it->no_rawat . '|' . $it->sumber;
                        $opByNoRawatSumber[$key][] = $it;
                    }
                }
                foreach ($opByNoRawatSumber as $opKey => $opList) {
                    if (count($opList) > 1) {
                        // Check if they have different nm_perawatan (truly different operations)
                        $uniqueNmPerawatan = array_unique(array_map(function($op) { return $op->nm_perawatan; }, $opList));
                        if (count($uniqueNmPerawatan) > 1) {
                            $totalTarif = 0;
                            foreach ($opList as $op) {
                                $totalTarif += (float) ($op->tarif ?? 0);
                            }
                            $opList[0]->tarif = $totalTarif;
                            for ($i = 1; $i < count($opList); $i++) {
                                $opList[$i]->tarif = 0;
                                $opList[$i]->is_duplicate_operasi = true;
                            }
                        }
                    }
                }

                $internalProcessedDetail = [];
                $jasaPeriksaSpRalanProcessed = [];

                $details->transform(function ($item) use ($validVisits, $claims, $kdDokter, $surgeryDoctors, $operators, &$processedNoRawats, &$jagaIgdProcessedDetail, &$intubasiProcessedDetail, &$internalProcessedDetail, &$jasaPeriksaSpRalanProcessed, $isSp, $dpjpDoctors, $firstJagaIgdDocs, $hdRealDoctors, $anestesiDocsMap) {
                    $isVisite = stripos($item->nm_perawatan, 'visite') !== false && stripos($item->nm_perawatan, 'visite hd') === false;
                    $isKonsultasi = stripos($item->nm_perawatan, 'konsultasi') !== false;
                    $isSpirometri = stripos($item->nm_perawatan, 'spirometri') !== false;
                    $isUsgSp = (stripos($item->nm_perawatan, 'USG Dokter Spesialis') !== false || stripos($item->nm_perawatan, 'Ultrasonografi (USG)') !== false || (stripos($item->nm_perawatan, 'USG') !== false && stripos($item->nm_perawatan, 'Kebidanan') === false))
                        && stripos($item->nm_perawatan, 'Vascular') === false
                        && stripos($item->nm_perawatan, 'Dopler') === false
                        && stripos($item->nm_perawatan, 'Doppler') === false;
                    $isEkg = stripos($item->nm_perawatan, 'ekg') !== false || stripos($item->nm_perawatan, 'elektrocardiografi') !== false;
                    $isEcho = stripos($item->nm_perawatan, 'echo') !== false;
                    $isJasaPeriksaSp = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Spesialis') !== false;
                    $isJasaDokterJaga = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Jaga') !== false;

                    $isPoolItem = ($isVisite || $isKonsultasi) && stripos($item->nm_perawatan, 'Punksi') === false;

                    $isIntubasi = stripos($item->nm_perawatan, 'Intubasi') !== false;

                    if ($isIntubasi) {
                        if (isset($intubasiProcessedDetail[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $intubasiProcessedDetail[$item->no_rawat] = true;
                        }
                    }

                    // Pemeriksaan Internal: hanya 1 per no_rawat (Dari + Ke = ambil 1 saja)
                    $isPemeriksaanInternal = stripos($item->nm_perawatan, 'Pemeriksaan Internal') !== false;
                    if ($isPemeriksaanInternal) {
                        if (isset($internalProcessedDetail[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $internalProcessedDetail[$item->no_rawat] = true;
                        }
                    }

                    // Jasa Periksa Dokter Spesialis di Ralan: hanya 1x per no_rawat per dokter
                    if ($item->status === 'Ralan' && $isJasaPeriksaSp) {
                        if (isset($jasaPeriksaSpRalanProcessed[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $jasaPeriksaSpRalanProcessed[$item->no_rawat] = true;
                        }
                    }

                    // Cek manipulasi mapping HD: jika kd_dokter asli di DB tidak sesuai mapping query
                    $isVisiteHD = stripos($item->nm_perawatan, 'Visite HD') !== false;
                    $isDokterUmumHD = stripos($item->nm_perawatan, 'Dokter Umum HD') !== false;

                    if ($isVisiteHD && isset($hdRealDoctors[$item->no_rawat]['HD04-BPJ'])) {
                        if ($hdRealDoctors[$item->no_rawat]['HD04-BPJ'] !== trim($kdDokter)) {
                            $item->tarif = 0;
                        }
                    }
                    if ($isDokterUmumHD && isset($hdRealDoctors[$item->no_rawat]['HD02-BPJ'])) {
                        if ($hdRealDoctors[$item->no_rawat]['HD02-BPJ'] !== trim($kdDokter)) {
                            $item->tarif = 0;
                        }
                    }

                    if ($isJasaDokterJaga) {
                        if ($isSp) {
                            $item->tarif = 0;
                        } elseif (isset($firstJagaIgdDocs[$item->no_rawat]) && trim($firstJagaIgdDocs[$item->no_rawat]) !== trim($kdDokter)) {
                            $item->tarif = 0;
                        } elseif (isset($jagaIgdProcessedDetail[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $jagaIgdProcessedDetail[$item->no_rawat] = true;
                        }
                    }

                    if ($item->status === 'Ranap' && stripos($item->nm_perawatan, 'Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan') !== false) {
                        $item->tarif = 0; // Dokter spesialis tidak mendapat jasa periksa dokter umum IGD Ranap
                    }

                    if (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan operasi ukuran > 3 cm') !== false) {
                        $item->tarif = 180000;
                    } elseif (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan biopsi') !== false) {
                        $item->tarif = 120000;
                    } elseif (stripos($item->nm_perawatan, 'SITOLOGI') !== false && stripos($item->nm_perawatan, 'Cairan pleura') !== false) {
                        $item->tarif = 120000;
                    }

                    // Limit Visite Dokter Umum max 15.000 (hanya BPJS murni, bukan COB)
                    $isCob = isset($item->png_jawab) && stripos($item->png_jawab, 'COB') !== false;
                    if ($isPoolItem && !$isSp && $item->tarif > 15000 && !$isCob) {
                        $item->tarif = 15000;
                    }

                    // NGT (Dokter Spesialis) salah input oleh Dokter Umum => max 65.000
                    if (stripos($item->sumber ?? '', 'Paramedis') === false) {
                        $item->tarif = $this->capNgtSpesialisDokterUmum($item->nm_perawatan, $kdDokter ?? null, $item->tarif);
                        // Jasa Periksa Dokter Spesialis (Diskon 50%) => max 50.000
                        $item->tarif = $this->capJasaPeriksaSpDiskon50($item->nm_perawatan, $item->tarif);
                        // On Call Service (BPJS non-COB) & On Call Service R. ICU => max 15.000
                        $item->tarif = $this->capOnCallServiceIcu($item->nm_perawatan, $item->tarif, $item->png_jawab ?? null);
                    }

                    if (!empty($item->is_duplicate_punksi)) {
                        $item->tarif = 0;
                    } elseif (stripos($item->sumber ?? '', 'Paramedis') === false && $this->isTindakanDikecualikan($item->nm_perawatan, $kdDokter ?? null, $item->status ?? null) && stripos($item->nm_perawatan, 'Punksi') === false) {
                        $item->tarif = 0;
                    } elseif ($item->status === 'Ranap' && $isJasaPeriksaSp) {
                        $item->tarif = 0;
                    } elseif ($item->status === 'Ranap' && $isEcho) {
                        if (isset($dpjpDoctors[$item->no_rawat][$kdDokter])) {
                            $item->tarif = 0;
                        }
                    } elseif ($item->status === 'Ranap' && $isEkg && $isSp) {
                        $item->tarif = 0;
                    } elseif ($item->status === 'Ranap') {
                        $isOperator = isset($operators[$item->no_rawat][$kdDokter]);
                        $isSurgeryDoc = isset($surgeryDoctors[$item->no_rawat][$kdDokter]);
                        
                        $isBobbySewaAlat = $kdDokter === 'D0000110' && (stripos($item->nm_perawatan, 'Sewa Alat') !== false || stripos($item->nm_perawatan, 'Alat Orthopedi') !== false || stripos($item->nm_perawatan, 'Alat DJ STENT') !== false || stripos($item->nm_perawatan, 'Coblation') !== false);
                        $isInjeksiAspirasiGenu = stripos($item->nm_perawatan, 'Injeksi / Aspirasi Genu') !== false;
                        if ($isOperator && in_array($item->sumber, [
                            'Ranap - Tindakan Dokter',
                            'Ranap - Tindakan DrPr (Dokter)',
                            'Ranap - Tind. Ralan Dokter',
                            'Ranap - Tind. Ralan DrPr'
                        ]) && !$isBobbySewaAlat && !$isInjeksiAspirasiGenu) {
                            $item->tarif = 0;
                        } elseif ($isSurgeryDoc && ($isVisite || $isKonsultasi)) {
                            $item->tarif = 0;
                        } elseif ($isSp) {
                            if (stripos($item->nm_perawatan, 'Punksi') !== false) {
                                // Do nothing, keep original tariff
                            } elseif ($isSpirometri || ($isUsgSp && $kdDokter !== 'D0000017' && ($item->kd_dokter ?? null) !== 'D0000017')) {
                                $item->tarif = 0;
                            } elseif ($isPoolItem) {
                                // Cek apakah pasien operasi
                                $pasienOperasi = isset($operators[$item->no_rawat]) && !empty($operators[$item->no_rawat]);

                                if ($pasienOperasi) {
                                    if (isset($anestesiDocsMap[$kdDokter])) {
                                        $item->tarif = 0; // Dr Anestesi tidak dapat visite jika pasien OK
                                    } else {
                                        // Pasien operasi: gunakan tarif_rvp (tarif_transaksi/RVP), bukan pool 9%
                                        $item->tarif = isset($item->tarif_rvp) ? $item->tarif_rvp : $item->tarif;
                                    }
                                } else {
                                    // Pasien non-operasi: gunakan pool 9% dari INA-CBG
                                    $hasVisiteFee = false;
                                    $hasRealVisite = false;

                                    if (isset($validVisits[$item->no_rawat])) {
                                        $list = $validVisits[$item->no_rawat];
                                        
                                        $doctorsWithPoolItems = [];
                                        foreach ($list as $v) {
                                            $isVOrKLike = (stripos($v->nm_perawatan, 'visite') !== false && stripos($v->nm_perawatan, 'visite hd') === false)
                                                || stripos($v->nm_perawatan, 'konsultasi') !== false;
                                            if ($isVOrKLike) {
                                                $doctorsWithPoolItems[trim($v->kd_dokter)] = true;
                                            }
                                        }

                                        if (isset($doctorsWithPoolItems[trim($kdDokter)])) {
                                            $hasRealVisite = true;
                                            $totalVisite = 0;
                                            $dokterVisiteCount = 0;

                                            foreach ($list as $v) {
                                                if (isset($doctorsWithPoolItems[trim($v->kd_dokter)])) {
                                                    $totalVisite++;
                                                }
                                                if (trim($v->kd_dokter) === trim($kdDokter)) {
                                                    $dokterVisiteCount++;
                                                }
                                            }

                                            if ($totalVisite > 0 && $dokterVisiteCount > 0) {
                                                if (!isset($processedNoRawats[$item->no_rawat])) {
                                                    $processedNoRawats[$item->no_rawat] = true;
                                                    $claim = $claims->get($item->no_rawat);
                                                    $totalInacbg = $claim ? $claim->total_inacbg : 0;
                                                    $item->tarif = round(($totalInacbg * 0.09) * ($dokterVisiteCount / $totalVisite), 2);
                                                } else {
                                                    $item->tarif = 0;
                                                }
                                                $hasVisiteFee = true;
                                            }
                                        }
                                    }

                                    if (!$hasVisiteFee) {
                                        $item->tarif = 0;
                                    }
                                }
                            }
                        }

                    }
                    return $item;
                });
            } else {
                $jagaIgdProcessedDetail = [];
                $details = $details->sortBy(function($item) {
                    return ($item->tgl_perawatan ?? '9999-12-31') . ' ' . ($item->jam_rawat ?? '23:59:59');
                })->values();

                // Pre-scan: Jika ada tindakan Punksi Pleural lebih dari 1x pada pasien yang sama, ambil yang terbesar
                $punksiByNoRawatDetail2 = [];
                foreach ($details as $it) {
                    if (stripos($it->nm_perawatan, 'Punksi') !== false && stripos($it->nm_perawatan, 'Blass') === false) {
                        $punksiByNoRawatDetail2[$it->no_rawat][] = $it;
                    }
                }
                foreach ($punksiByNoRawatDetail2 as $pNoRawat => $pList) {
                    if (count($pList) > 1) {
                        usort($pList, function($a, $b) {
                            $tarifA = (float) ($a->tarif ?? 0);
                            $tarifB = (float) ($b->tarif ?? 0);
                            return $tarifB <=> $tarifA;
                        });
                        for ($i = 1; $i < count($pList); $i++) {
                            $pList[$i]->is_duplicate_punksi = true;
                        }
                    }
                }

                // Combine multiple operations per no_rawat + sumber with DIFFERENT nm_perawatan:
                // sum tariffs into the first, zero out the rest.
                // If same nm_perawatan (same kode_paket, different operators), don't combine.
                $opByNoRawatSumber2 = [];
                foreach ($details as $it) {
                    if (stripos($it->sumber ?? '', 'Operasi') !== false) {
                        $key = $it->no_rawat . '|' . $it->sumber;
                        $opByNoRawatSumber2[$key][] = $it;
                    }
                }
                foreach ($opByNoRawatSumber2 as $opKey => $opList) {
                    if (count($opList) > 1) {
                        // Check if they have different nm_perawatan (truly different operations)
                        $uniqueNmPerawatan = array_unique(array_map(function($op) { return $op->nm_perawatan; }, $opList));
                        if (count($uniqueNmPerawatan) > 1) {
                            $totalTarif = 0;
                            foreach ($opList as $op) {
                                $totalTarif += (float) ($op->tarif ?? 0);
                            }
                            $opList[0]->tarif = $totalTarif;
                            for ($i = 1; $i < count($opList); $i++) {
                                $opList[$i]->tarif = 0;
                                $opList[$i]->is_duplicate_operasi = true;
                            }
                        }
                    }
                }

                $internalProcessedDetail2 = [];
                $jasaPeriksaSpRalanProcessed2 = [];

                $details->transform(function ($item) use ($kdDokter, $surgeryDoctors, $operators, $dpjpDoctors, $firstJagaIgdDocs, $firstJasaPeriksaUmumRjDocs, &$jagaIgdProcessedDetail, &$internalProcessedDetail2, &$jasaPeriksaSpRalanProcessed2, $hdRealDoctors, $anestesiDocsMap) {
                    $isVisite = stripos($item->nm_perawatan, 'visite') !== false && stripos($item->nm_perawatan, 'visite hd') === false;
                    $isKonsultasi = stripos($item->nm_perawatan, 'konsultasi') !== false;
                    $isEcho = stripos($item->nm_perawatan, 'echo') !== false;
                    $isJasaDokterJaga = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Jaga') !== false;
                    $isJasaPeriksaSp = stripos($item->nm_perawatan, 'Jasa Periksa Dokter Spesialis') !== false;
                    $isPoolItem = ($isVisite || $isKonsultasi) && stripos($item->nm_perawatan, 'Punksi') === false;

                    // Jasa Periksa Dokter Spesialis di Ralan: hanya 1x per no_rawat per dokter
                    if ($item->status === 'Ralan' && $isJasaPeriksaSp) {
                        if (isset($jasaPeriksaSpRalanProcessed2[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $jasaPeriksaSpRalanProcessed2[$item->no_rawat] = true;
                        }
                    }

                    if ($isJasaDokterJaga) {
                        if (isset($firstJagaIgdDocs[$item->no_rawat]) && trim($firstJagaIgdDocs[$item->no_rawat]) !== trim($kdDokter)) {
                            $item->tarif = 0;
                        } elseif (isset($jagaIgdProcessedDetail[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $jagaIgdProcessedDetail[$item->no_rawat] = true;
                        }
                    }

                    // Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan salah input di pasien Ranap:
                    // Jika sudah ada Jasa Periksa Dokter Jaga (Ranap) => 0; jika belum ada => dapat 50.000 (1x per no_rawat)
                    if ($item->status === 'Ranap' && stripos($item->nm_perawatan, 'Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan') !== false) {
                        if (isset($firstJagaIgdDocs[$item->no_rawat])) {
                            $item->tarif = 0;
                        } elseif (isset($firstJasaPeriksaUmumRjDocs[$item->no_rawat]) && trim($firstJasaPeriksaUmumRjDocs[$item->no_rawat]) !== trim($kdDokter)) {
                            $item->tarif = 0;
                        } elseif (isset($jagaIgdProcessedDetail[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $jagaIgdProcessedDetail[$item->no_rawat] = true;
                            $item->tarif = 50000;
                        }
                    }

                    // Cek manipulasi mapping HD: jika kd_dokter asli di DB tidak sesuai mapping query
                    $isVisiteHD = stripos($item->nm_perawatan, 'Visite HD') !== false;
                    $isDokterUmumHD = stripos($item->nm_perawatan, 'Dokter Umum HD') !== false;

                    if ($isVisiteHD && isset($hdRealDoctors[$item->no_rawat]['HD04-BPJ'])) {
                        if ($hdRealDoctors[$item->no_rawat]['HD04-BPJ'] !== trim($kdDokter)) {
                            $item->tarif = 0;
                        }
                    }
                    if ($isDokterUmumHD && isset($hdRealDoctors[$item->no_rawat]['HD02-BPJ'])) {
                        if ($hdRealDoctors[$item->no_rawat]['HD02-BPJ'] !== trim($kdDokter)) {
                            $item->tarif = 0;
                        }
                    }

                    if (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan operasi ukuran > 3 cm') !== false) {
                        $item->tarif = 180000;
                    } elseif (stripos($item->nm_perawatan, 'HISTOPATOLOGIK') !== false && stripos($item->nm_perawatan, 'Jaringan biopsi') !== false) {
                        $item->tarif = 120000;
                    } elseif (stripos($item->nm_perawatan, 'SITOLOGI') !== false && stripos($item->nm_perawatan, 'Cairan pleura') !== false) {
                        $item->tarif = 120000;
                    }

                    // Pemeriksaan Internal: hanya 1 per no_rawat (Dari + Ke = ambil 1 saja)
                    $isPemeriksaanInternal = stripos($item->nm_perawatan, 'Pemeriksaan Internal') !== false;
                    if ($isPemeriksaanInternal) {
                        if (isset($internalProcessedDetail2[$item->no_rawat])) {
                            $item->tarif = 0;
                        } else {
                            $internalProcessedDetail2[$item->no_rawat] = true;
                        }
                    }

                    // Limit Visite/Konsultasi/Jasa Spesialis untuk Dokter Umum max 15.000 (hanya BPJS murni, bukan COB)
                    $isCob = isset($item->png_jawab) && stripos($item->png_jawab, 'COB') !== false;
                    if ($isPoolItem && $item->tarif > 15000 && !$isCob) {
                        $item->tarif = 15000;
                    }

                    // NGT (Dokter Spesialis) salah input oleh Dokter Umum => max 65.000
                    if (stripos($item->sumber ?? '', 'Paramedis') === false) {
                        $item->tarif = $this->capNgtSpesialisDokterUmum($item->nm_perawatan, $kdDokter ?? null, $item->tarif);
                        // Jasa Periksa Dokter Spesialis (Diskon 50%) => max 50.000
                        $item->tarif = $this->capJasaPeriksaSpDiskon50($item->nm_perawatan, $item->tarif);
                        // On Call Service (BPJS non-COB) & On Call Service R. ICU => max 15.000
                        $item->tarif = $this->capOnCallServiceIcu($item->nm_perawatan, $item->tarif, $item->png_jawab ?? null);
                    }

                    if (!empty($item->is_duplicate_punksi)) {
                        $item->tarif = 0;
                    } elseif (stripos($item->sumber ?? '', 'Paramedis') === false && $this->isTindakanDikecualikan($item->nm_perawatan, $kdDokter ?? null, $item->status ?? null) && stripos($item->nm_perawatan, 'Punksi') === false) {
                        $item->tarif = 0;
                    } elseif ($item->status === 'Ranap' && $isEcho) {
                        if (isset($dpjpDoctors[$item->no_rawat][$kdDokter])) {
                            $item->tarif = 0;
                        }
                    } elseif ($item->status === 'Ranap') {
                        $isOperator = isset($operators[$item->no_rawat][$kdDokter]);
                        $isSurgeryDoc = isset($surgeryDoctors[$item->no_rawat][$kdDokter]);
                        $pasienOperasi = isset($operators[$item->no_rawat]) && !empty($operators[$item->no_rawat]);
                        
                        if ($isOperator && in_array($item->sumber, [
                            'Ranap - Tindakan Dokter',
                            'Ranap - Tindakan DrPr (Dokter)',
                            'Ranap - Tind. Ralan Dokter',
                            'Ranap - Tind. Ralan DrPr'
                        ])) {
                            $item->tarif = 0;
                        } elseif ($isSurgeryDoc && ($isVisite || $isKonsultasi)) {
                            $item->tarif = 0;
                        } elseif ($pasienOperasi && isset($anestesiDocsMap[$kdDokter]) && ($isVisite || $isKonsultasi)) {
                            $item->tarif = 0;
                        }
                    }
                    return $item;
                });
            }
        }
        // Astika tidak boleh dapat tarif tindakan jenis operasi
        if (trim($kdDokter) === '0512010199') {
            foreach ($details as $item) {
                if (stripos($item->sumber, 'Operasi') !== false) {
                    $item->tarif = 0;
                }
            }
        }

        // Set raw HD operator fee to 0 in detail items (since they are redistributed)
        foreach ($details as $item) {
            if (stripos($item->nm_perawatan, 'jasa operator hd') !== false) {
                $item->tarif = 0;
            }
        }

        // Calculate and add redistributed HD operator fee (dijabarkan)
        $pembagianHD = [
            'HD5'  => 4800, // HD Kus (Kuspratiknyo)
            'HD8'  => 2700, // HD Mala
            'HD11' => 2100, // HD Ria
            'HD3'  => 1900, // HD Danu
            'HD12' => 1900, // HD Ronal
            'HD14' => 1900, // HD Sumo
            'HD13' => 1900, // HD Sabtina
            'HD15' => 1600, // HD Sutriyanti
            'HD6'  => 1600, // HD Lili
            'HD16' => 1600, // HD Vina
            'HD18' => 1600, // HD Sayu Putu
            'HD9'  => 450,  // HD Ade
            'HD10' => 1200, // HD Yopi
        ];

        if (isset($pembagianHD[$kodeTemplate])) {
            $nilai = $pembagianHD[$kodeTemplate];
            
            $hdKusNip = '09964020055';
            $beforeCutoffFilter = function($q) {
                // Semua tindakan atas NIP HD Kus (termasuk pembayaran susulan) tetap dibagi sesuai rumus HD Kus
                $q->whereRaw('1 = 1');
            };
            
            $q1 = DB::table('rawat_jl_pr')
                ->select('rawat_jl_pr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_jl_pr.tgl_perawatan as tgl_perawatan', DB::raw("'Ralan' as status"))
                ->join('reg_periksa', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->where('rawat_jl_pr.nip', $hdKusNip)
                ->where('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%')
                ->where($beforeCutoffFilter)
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q2 = DB::table('rawat_jl_drpr')
                ->select('rawat_jl_drpr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_jl_drpr.tgl_perawatan as tgl_perawatan', DB::raw("'Ralan' as status"))
                ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->where('rawat_jl_drpr.nip', $hdKusNip)
                ->where('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%')
                ->where($beforeCutoffFilter)
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q3 = DB::table('rawat_inap_pr')
                ->select('rawat_inap_pr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_inap_pr.tgl_perawatan as tgl_perawatan', DB::raw("'Ranap' as status"))
                ->join('reg_periksa', 'rawat_inap_pr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan_inap', 'rawat_inap_pr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->where('rawat_inap_pr.nip', $hdKusNip)
                ->where('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%')
                ->where($beforeCutoffFilter)
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q4 = DB::table('rawat_inap_drpr')
                ->select('rawat_inap_drpr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_inap_drpr.tgl_perawatan as tgl_perawatan', DB::raw("'Ranap' as status"))
                ->join('reg_periksa', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->where('rawat_inap_drpr.nip', $hdKusNip)
                ->where('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%')
                ->where($beforeCutoffFilter)
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $hdItemsList = $q1->unionAll($q2)->unionAll($q3)->unionAll($q4)->get();
            
            if ($nilai > 0) {
                foreach ($hdItemsList as $hdItem) {
                    $details->push((object) [
                        'no_rawat' => $hdItem->no_rawat,
                        'nm_pasien' => $hdItem->nm_pasien,
                        'penjamin' => $hdItem->penjamin,
                        'tgl_perawatan' => $hdItem->tgl_perawatan,
                        'nm_perawatan' => 'Pembagian Jasa Operator HD (Redistribusi)',
                        'tarif' => $nilai,
                        'sumber' => 'Redistribusi Jasa HD',
                        'status' => $hdItem->status
                    ]);
                }
            }
        }

        // Rumus Baru Pembagian Jasa Operator HD per Nov 2026 (Patokan Nurmalasari / 0597010062)
        $pembagianHDBaru = [
            'HD8'  => 6000, // HD Mala (Nurmalasari)
            'HD11' => 2700, // HD Ria (Choiriah)
            'HD13' => 2100, // HD Sabtina
            'HD3'  => 2000, // HD Danu
            'HD12' => 2000, // HD Ronal
            'HD14' => 2000, // HD Sumo
            'HD15' => 1700, // HD Sutriyanti
            'HD6'  => 1700, // HD Lili
            'HD16' => 1700, // HD Vina
            'HD18' => 1700, // HD Sayu Putu
            'HD9'  => 450,  // HD Ade
            'HD10' => 1200, // HD Yopi
        ];

        if (isset($pembagianHDBaru[$kodeTemplate])) {
            $nilaiBaru = $pembagianHDBaru[$kodeTemplate];
            $hdMalaNips = ['0597010062', '597010062'];

            $q1b = DB::table('rawat_jl_pr')
                ->select('rawat_jl_pr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_jl_pr.tgl_perawatan as tgl_perawatan', 'reg_periksa.status_lanjut as status')
                ->join('reg_periksa', 'rawat_jl_pr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan', 'rawat_jl_pr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->whereIn('rawat_jl_pr.nip', $hdMalaNips)
                ->where('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%')
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q2b = DB::table('rawat_jl_drpr')
                ->select('rawat_jl_drpr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_jl_drpr.tgl_perawatan as tgl_perawatan', 'reg_periksa.status_lanjut as status')
                ->join('reg_periksa', 'rawat_jl_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan', 'rawat_jl_drpr.kd_jenis_prw', '=', 'jns_perawatan.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->whereIn('rawat_jl_drpr.nip', $hdMalaNips)
                ->where('jns_perawatan.nm_perawatan', 'like', '%jasa operator hd%')
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q3b = DB::table('rawat_inap_pr')
                ->select('rawat_inap_pr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_inap_pr.tgl_perawatan as tgl_perawatan', DB::raw("'Ranap' as status"))
                ->join('reg_periksa', 'rawat_inap_pr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan_inap', 'rawat_inap_pr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->whereIn('rawat_inap_pr.nip', $hdMalaNips)
                ->where('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%')
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $q4b = DB::table('rawat_inap_drpr')
                ->select('rawat_inap_drpr.no_rawat', 'pasien.nm_pasien', 'penjab.png_jawab as penjamin', 'rawat_inap_drpr.tgl_perawatan as tgl_perawatan', DB::raw("'Ranap' as status"))
                ->join('reg_periksa', 'rawat_inap_drpr.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('jns_perawatan_inap', 'rawat_inap_drpr.kd_jenis_prw', '=', 'jns_perawatan_inap.kd_jenis_prw')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->whereIn('rawat_inap_drpr.nip', $hdMalaNips)
                ->where('jns_perawatan_inap.nm_perawatan', 'like', '%jasa operator hd%')
                ->where(function($q) use ($penjaminFilter) { $penjaminFilter($q); });

            $hdItemsBaru = $q1b->unionAll($q2b)->unionAll($q3b)->unionAll($q4b)->get();

            if ($nilaiBaru > 0) {
                foreach ($hdItemsBaru as $hdItem) {
                    $details->push((object) [
                        'no_rawat' => $hdItem->no_rawat,
                        'nm_pasien' => $hdItem->nm_pasien,
                        'penjamin' => $hdItem->penjamin,
                        'tgl_perawatan' => $hdItem->tgl_perawatan,
                        'nm_perawatan' => 'Pembagian Jasa Operator HD (Redistribusi Baru)',
                        'tarif' => $nilaiBaru,
                        'sumber' => 'Redistribusi Jasa HD (Baru)',
                        'status' => $hdItem->status
                    ]);
                }
            }
        }

        // Batch load and assign penjamin name to each detail row
        $uniqueNoRawats = $details->pluck('no_rawat')->unique()->filter(function($val) { return $val !== '-'; })->toArray();
        if (!empty($uniqueNoRawats)) {
            $penjamins = DB::table('reg_periksa')
                ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
                ->whereIn('reg_periksa.no_rawat', $uniqueNoRawats)
                ->pluck('penjab.png_jawab', 'reg_periksa.no_rawat');
            
            foreach ($details as $item) {
                if ($item->no_rawat !== '-') {
                    $item->penjamin = $penjamins->get($item->no_rawat) ?? '-';
                } else {
                    $item->penjamin = '-';
                }
            }
        } else {
            foreach ($details as $item) {
                $item->penjamin = '-';
            }
        }

        $filterStatus = $request->get('filter_status', 'all');
        if ($filterStatus !== 'all') {
            $details = $details->filter(function ($item) use ($filterStatus) {
                return stripos($item->status, $filterStatus) !== false;
            })->values();
        }

        if ($isApi) {
            return $details;
        }

        return view('detail-tindakan-umum.jm-bpjs-detail', [
            'details' => $details,
            'nmDokter' => $nmDokter,
            'kdDokter' => $kdDokter,
            'tanggl1' => $tanggl1,
            'tanggl2' => $tanggl2,
        ]);
    }

    /**
     * Cek apakah kode adalah dokter (terdaftar di tabel dokter) dengan spesialis UMUM.
     */
    private function isDokterUmumKhanza($kdDokter)
    {
        static $cache = [];
        if (!$kdDokter) return false;
        if (!array_key_exists($kdDokter, $cache)) {
            $doc = DB::table('dokter')
                ->leftJoin('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                ->where('dokter.kd_dokter', $kdDokter)
                ->select('spesialis.nm_sps')
                ->first();
            if (!$doc) {
                $cache[$kdDokter] = false; // bukan dokter (petugas/paramedis)
            } else {
                $sps = strtoupper(trim($doc->nm_sps ?? ''));
                $cache[$kdDokter] = ($sps === 'UMUM' || $sps === '' || $sps === '-');
            }
        }
        return $cache[$kdDokter];
    }

    /**
     * Pasang NGT / Selang Lambung (Dokter Spesialis) yang salah diinput oleh Dokter Umum
     * => maksimal mendapat 65.000.
     */
    private function capNgtSpesialisDokterUmum($namaPerawatan, $kdDokter, $tarif)
    {
        if (stripos($namaPerawatan ?? '', 'Pasang NGT / Selang Lambung (Dokter Spesialis)') !== false
            && $tarif > 65000
            && $this->isDokterUmumKhanza($kdDokter)) {
            return 65000;
        }
        return $tarif;
    }

    /**
     * Tindakan Jasa Periksa Dokter Spesialis (Diskon 50%) => dimaksimalkan hanya 50.000 saja.
     */
    private function capJasaPeriksaSpDiskon50($namaPerawatan, $tarif)
    {
        if (stripos($namaPerawatan ?? '', 'Jasa Periksa Dokter Spesialis') !== false
            && stripos($namaPerawatan ?? '', 'Diskon 50%') !== false
            && $tarif > 50000) {
            return 50000;
        }
        return $tarif;
    }

    /**
     * Tindakan On Call Service pada pasien BPJS (non-COB) dan On Call Service R. ICU => dimaksimalkan hanya 15.000 saja.
     */
    private function capOnCallServiceIcu($namaPerawatan, $tarif, $pngJawab = null)
    {
        $isCob = $pngJawab !== null && stripos($pngJawab, 'COB') !== false;
        if (stripos($namaPerawatan ?? '', 'On Call Service R. ICU') !== false
            && $tarif > 15000) {
            return 15000;
        }
        if (!$isCob && stripos($namaPerawatan ?? '', 'On Call Service') !== false
            && $tarif > 15000) {
            return 15000;
        }
        return $tarif;
    }

    private function isTindakanDikecualikan($namaPerawatan, $kdDokter = null, $status = null)
    {
        static $docSpsCache = [];
        $getDoctorSps = function($kd) use (&$docSpsCache) {
            if (!$kd) return '';
            if (!isset($docSpsCache[$kd])) {
                $doc = DB::table('dokter')
                    ->join('spesialis', 'dokter.kd_sps', '=', 'spesialis.kd_sps')
                    ->where('dokter.kd_dokter', $kd)
                    ->select('spesialis.nm_sps')
                    ->first();
                $docSpsCache[$kd] = $doc ? strtoupper($doc->nm_sps) : '';
            }
            return $docSpsCache[$kd];
        };

        if (stripos($namaPerawatan, 'Pasang dan Lepas DC') !== false) {
            // Pasang dan Lepas DC di rawat jalan dokter spesialis juga dapat
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false; 
            }

            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                if ($sps === 'UMUM' || $sps === '' || $sps === '-') {
                    return false; // Dokter Umum DAPAT Jasa Medis di Ranap
                }
            }
            return true; // Dokter Spesialis => Excluded di Ranap
        }

        if (stripos($namaPerawatan, 'Pemeriksaan Internal') !== false) {
            // Jika Rawat Jalan (Ralan) => Tetap Dapat (Not Excluded)
            // Jika Rawat Inap (Ranap) => Tidak Dapat (Excluded)
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false;
            }
            return true;
        }

        if (stripos($namaPerawatan, 'Nebulizer') !== false) {
            // Jika Rawat Jalan (Ralan) => Tetap Dapat Jasa Medis (RVP)
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false;
            }
            // Jika Rawat Inap (Ranap) => Dokter Umum DAPAT Jasa Medis, Dokter Spesialis TIDAK DAPAT (Excluded)
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                if ($sps === 'UMUM') {
                    return false; // Dokter Umum DAPAT Jasa Medis
                }
            }
            return true; // Dokter Spesialis / Non-Umum => Excluded
        }

        if (stripos($namaPerawatan, 'Tonometri') !== false || stripos($namaPerawatan, 'Uroflometry') !== false) {
            // Jika Rawat Jalan (Ralan) => Tetap Dapat Jasa Medis
            // Jika Rawat Inap (Ranap) => Tidak Dapat (Excluded)
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false;
            }
            return true;
        }

        if (stripos($namaPerawatan, 'Injeksi obat SC') !== false || stripos($namaPerawatan, 'Lovenox') !== false) {
            // Jika Rawat Jalan (Ralan) => Tetap Dapat Jasa Medis
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false;
            }
            // Jika Rawat Inap (Ranap) => Dokter Umum DAPAT Jasa Medis, Dokter Spesialis TIDAK DAPAT (Excluded)
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                if ($sps === 'UMUM' || $sps === '' || $sps === '-') {
                    return false; // Dokter Umum DAPAT Jasa Medis
                }
            }
            return true;
        }

        if (stripos($namaPerawatan, 'Pasang NGT / Selang Lambung (Dokter Spesialis)') !== false) {
            // Dokter Umum yang salah input NGT (Dokter Spesialis) => tetap DAPAT, tapi dibatasi max 65.000 (lihat capNgtSpesialisDokterUmum)
            if ($this->isDokterUmumKhanza($kdDokter)) {
                return false;
            }
            return true; // Dokter Spesialis => Excluded
        }

        if (stripos($namaPerawatan, 'Pasang NGT / Selang Lambung (Dokter Umum)') !== false) {
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                if ($sps !== '' && $sps !== 'UMUM' && $sps !== '-') {
                    return true; // Dokter Spesialis => Excluded
                }
            }
            return false;
        }

        // Tindakan-tindakan rehabilitasi/fisioterapi khusus dr. Arini Patriharyanti, Sp.KFR (D0000119) DAPAT
        if ($kdDokter === 'D0000119') {
            if (
                stripos($namaPerawatan, 'Fisioterapi TENS') !== false ||
                stripos($namaPerawatan, 'Speech Theraphy') !== false ||
                stripos($namaPerawatan, 'Terapi Wicara') !== false ||
                stripos($namaPerawatan, 'Electrical Stimulation') !== false ||
                stripos($namaPerawatan, 'Fisioterapi IRR') !== false ||
                stripos($namaPerawatan, '(AR)') !== false
            ) {
                return false; // Khusus dr. Arini Patriharyanti, Sp.KFR (D0000119) DAPAT Jasa Medis
            }
        }

        if (stripos($namaPerawatan, 'Fisioterapi TENS 2 - 7') !== false || stripos($namaPerawatan, 'Fisioterapi TENS 2 - 7 (AR)') !== false) {
            return false; // DAPAT Jasa Medis
        }

        if (stripos($namaPerawatan, 'Fisioterapi TENS') !== false) {
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                $isSp = $sps !== '' && $sps !== 'UMUM' && $sps !== '-';
                if ($isSp) {
                    return false; // Dokter Spesialis => DAPAT Jasa Medis
                }
            }
            return true; // Non-spesialis / default => Excluded
        }

        // Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan => Dokter Spesialis TIDAK dapat (0); Dokter Umum tetap dapat (di Ranap ditangani kondisional)
        if (stripos($namaPerawatan, 'Jasa Periksa Dokter Umum / IGD BPJS Rawat Jalan') !== false) {
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                $isSp = trim($sps) !== '' && trim($sps) !== '-' && stripos($sps, 'UMUM') === false;
                if ($isSp) {
                    return true; // Dokter Spesialis => Excluded (0)
                }
            }
            return false;
        }

        // Resusitasi => Dokter Spesialis TIDAK dapat (0), Dokter Umum tetap dapat
        if (stripos($namaPerawatan, 'Resusitasi') !== false) {
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                $isSp = $sps !== '' && $sps !== 'UMUM' && $sps !== '-';
                if ($isSp) {
                    return true; // Dokter Spesialis => Excluded (0)
                }
            }
            return false; // Dokter Umum => Tetap Dapat
        }

        // On Call Dokter Jaga => Dokter Spesialis TIDAK dapat (0), Dokter Umum tetap dapat
        if (stripos($namaPerawatan, 'On Call Dokter Jaga') !== false || stripos($namaPerawatan, 'On Call Service Dokter Jaga') !== false) {
            if ($kdDokter) {
                $sps = $getDoctorSps($kdDokter);
                $isSp = trim($sps) !== '' && trim($sps) !== '-' && stripos($sps, 'UMUM') === false;
                if ($isSp) {
                    return true; // Dokter Spesialis => Excluded (0)
                }
            }
            return false; // Dokter Umum => Tetap Dapat
        }

        // Irigasi Telinga => Ralan DAPAT, Ranap TIDAK
        if (stripos($namaPerawatan, 'Irigasi Telinga') !== false || (stripos($namaPerawatan, 'Irigasi') !== false && stripos($namaPerawatan, 'Telinga') !== false)) {
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false; // Rawat Jalan => Tetap Dapat
            }
            return true; // Rawat Inap => Excluded
        }

        // Telenasolaringoskopi => Ralan DAPAT, Ranap TIDAK
        if (stripos($namaPerawatan, 'Telenasolaringoskopi') !== false || (stripos($namaPerawatan, 'tele') !== false && stripos($namaPerawatan, 'laringo') !== false)) {
            if ($status && (stripos($status, 'Ralan') !== false || stripos($status, 'Jalan') !== false)) {
                return false; // Rawat Jalan => Tetap Dapat
            }
            return true; // Rawat Inap => Excluded
        }

        foreach ($this->tindakanDikecualikan as $keyword) {
            if (stripos($keyword, 'Pasang NGT') !== false || stripos($keyword, 'Fisioterapi TENS') !== false || stripos($keyword, 'Pemeriksaan Internal') !== false || stripos($keyword, 'Nebulizer') !== false || stripos($keyword, 'Tonometri') !== false || stripos($keyword, 'Jasa Periksa Dokter Umum') !== false || stripos($keyword, 'Injeksi obat SC') !== false || stripos($keyword, 'Lovenox') !== false || stripos($keyword, 'Irigasi Telinga') !== false || stripos($keyword, 'Telenasolaringoskopi') !== false) {
                continue;
            }
            if (stripos($namaPerawatan, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }
}