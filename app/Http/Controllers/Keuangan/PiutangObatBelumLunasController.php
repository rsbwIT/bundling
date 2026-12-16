<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PiutangObatBelumLunasController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;
        $tgl1 = $request->tgl1;
        $tgl2 = $request->tgl2;
        $jns_jual = $request->jns_jual;
        $kd_bangsal = $request->kd_bangsal;

        // Default rentang tanggal jika belum ada filter apa pun (agar cepat, tidak scan 139rb baris)
        $noNotaList = $request->no_nota_list;
        $hasAnyFilter = !empty($cari) || !empty($tgl1) || !empty($tgl2) || !empty($jns_jual) || !empty($kd_bangsal) || !empty($noNotaList);
        if (!$hasAnyFilter) {
            $tgl1 = date('Y-m-01');
            $tgl2 = date('Y-m-d');
        }

        // Master Akun Bayar, Set Akun, Bangsal, dan Jenis Jual
        $akunBayar = DB::table('akun_bayar')->orderBy('nama_bayar')->get();
        $setAkun = DB::table('set_akun')->first();
        $kdRekPiutangObat = $setAkun->Piutang_Obat ?? '117000';

        $bangsalList = DB::table('bangsal')
            ->where('status', '1')
            ->select('kd_bangsal', 'nm_bangsal')
            ->orderBy('nm_bangsal')
            ->get();

        $jnsJualList = [
            'Karyawan',
            'Rawat Jalan',
            'Jual Bebas',
            'Beli Luar',
            'Kelas 1',
            'Kelas 2',
            'Kelas 3',
            'Utama',
            'VIP',
            'VVIP',
        ];

        // Subquery total bayar dari bayar_piutang agar filter Belum Lunas & pagination 100% akurat di SQL
        $bayarSub = DB::table('bayar_piutang')
            ->select(
                'no_rawat',
                DB::raw('IFNULL(SUM(besar_cicilan),0) as sum_cicilan'),
                DB::raw('IFNULL(SUM(diskon_piutang),0) as sum_diskon'),
                DB::raw('IFNULL(SUM(tidak_terbayar),0) as sum_tidak_terbayar'),
                DB::raw('IFNULL(SUM(besar_cicilan + diskon_piutang + tidak_terbayar),0) as total_sudah_bayar')
            )
            ->groupBy('no_rawat');

        // Query Utama Piutang Obat (tabel piutang)
        $query = DB::table('piutang')
            ->leftJoin('bangsal', 'piutang.kd_bangsal', '=', 'bangsal.kd_bangsal')
            ->leftJoin('petugas', 'piutang.nip', '=', 'petugas.nip')
            ->leftJoinSub($bayarSub, 'bp', function ($join) {
                $join->on('piutang.nota_piutang', '=', 'bp.no_rawat');
            })
            ->select(
                'piutang.nota_piutang',
                'piutang.tgl_piutang',
                'piutang.nip',
                'petugas.nama as nama_petugas',
                'piutang.no_rkm_medis',
                'piutang.nm_pasien',
                'piutang.catatan',
                'piutang.jns_jual',
                'piutang.ppn',
                'piutang.ongkir',
                'piutang.uangmuka',
                'piutang.sisapiutang',
                'piutang.tgltempo',
                'piutang.kd_bangsal',
                'bangsal.nm_bangsal',
                DB::raw('IFNULL(bp.sum_cicilan, 0) as sum_cicilan'),
                DB::raw('IFNULL(bp.sum_diskon, 0) as sum_diskon'),
                DB::raw('IFNULL(bp.sum_tidak_terbayar, 0) as sum_tidak_terbayar'),
                DB::raw('IFNULL(bp.total_sudah_bayar, 0) as sudah_dibayar'),
                DB::raw('(piutang.sisapiutang - IFNULL(bp.total_sudah_bayar, 0)) as sisa_piutang_aktual')
            )
            ->where('piutang.sisapiutang', '>', 0)
            ->whereRaw('(piutang.sisapiutang - IFNULL(bp.total_sudah_bayar, 0)) > 1');

        // Filter Daftar No. Nota Khusus (Import Excel / Paste)
        $notaArr = [];
        if (!empty($noNotaList)) {
            $rawArr = is_array($noNotaList) ? $noNotaList : preg_split('/[\r\n,]+/', $noNotaList);
            $cleanNotas = [];
            foreach ($rawArr as $r) {
                $item = trim(str_replace(['"', "'"], '', $r));
                if (!empty($item)) {
                    $cleanNotas[] = $item;
                    $cleanNotas[] = str_replace('-', '/', $item);
                }
            }
            $notaArr = array_values(array_unique(array_filter($cleanNotas)));
            if (!empty($notaArr)) {
                $query->whereIn('piutang.nota_piutang', $notaArr);
                $tgl1 = null;
                $tgl2 = null;
            }
        }

        if (empty($notaArr) && !empty($jns_jual)) {
            $query->where('piutang.jns_jual', $jns_jual);
        }

        if (empty($notaArr) && !empty($kd_bangsal)) {
            $query->where('piutang.kd_bangsal', $kd_bangsal);
        }

        if (empty($notaArr)) {
            if (!empty($tgl1) && !empty($tgl2)) {
                $query->whereBetween('piutang.tgl_piutang', [$tgl1, $tgl2]);
            } elseif (!empty($tgl1)) {
                $query->where('piutang.tgl_piutang', '>=', $tgl1);
            } elseif (!empty($tgl2)) {
                $query->where('piutang.tgl_piutang', '<=', $tgl2);
            }
        }

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('piutang.nota_piutang', 'like', "%{$cari}%")
                    ->orWhere('piutang.no_rkm_medis', 'like', "%{$cari}%")
                    ->orWhere('piutang.nm_pasien', 'like', "%{$cari}%")
                    ->orWhere('piutang.catatan', 'like', "%{$cari}%");
            });
        }

        $perPageParam = $request->per_page ?: '200';
        $query->orderBy('piutang.tgl_piutang', 'asc')->orderBy('piutang.nota_piutang', 'asc');

        if ($perPageParam === 'all') {
            $perPage = 'all';
            $allRows = $query->get();
            $perPageNum = max(1, $allRows->count());
            $piutangData = new \Illuminate\Pagination\LengthAwarePaginator(
                $allRows,
                $allRows->count(),
                $perPageNum,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $perPage = (int) $perPageParam;
            if (!in_array($perPage, [100, 200, 500, 1000], true)) {
                $perPage = 200;
            }
            $piutangData = $query->paginate($perPage)->withQueryString();
        }

        $piutangData->getCollection()->transform(function ($item) use ($kdRekPiutangObat) {
            $item->sudah_dibayar = (float) $item->sudah_dibayar;
            $item->sum_cicilan = (float) $item->sum_cicilan;
            $item->sum_diskon = (float) $item->sum_diskon;
            $item->sum_tidak_terbayar = (float) $item->sum_tidak_terbayar;
            $item->total_piutang_awal = (float) $item->sisapiutang + (float) $item->uangmuka;
            $item->sisa_piutang_aktual = max(0, (float) $item->sisa_piutang_aktual);
            $item->kd_rek_kontra = $kdRekPiutangObat;

            return $item;
        });

        // Daftar petugas aktif
        $petugasList = DB::table('petugas')
            ->where('status', '1')
            ->select('nip', 'nama')
            ->orderBy('nama', 'asc')
            ->get();

        $user = Auth::user();
        $defaultNip = '';
        if ($user) {
            $match = DB::table('petugas')->where('nip', $user->username)->first();
            if (!$match && !empty($user->name)) {
                $match = DB::table('petugas')->where('nama', 'like', '%' . $user->name . '%')->first();
            }
            if ($match) {
                $defaultNip = $match->nip;
            }
        }

        // Hitung pelunasan piutang obat hari ini untuk rollback
        $todayBayarCount = DB::table('bayar_piutang')
            ->where('tgl_bayar', date('Y-m-d'))
            ->where('kd_rek_kontra', $kdRekPiutangObat)
            ->count();

        return view('keuangan.piutangObatBelumLunas', [
            'piutangData'      => $piutangData,
            'akunBayar'        => $akunBayar,
            'petugasList'      => $petugasList,
            'defaultNip'       => $defaultNip,
            'todayBayarCount'  => $todayBayarCount,
            'setAkun'          => $setAkun,
            'kdRekPiutangObat' => $kdRekPiutangObat,
            'bangsalList'      => $bangsalList,
            'jnsJualList'      => $jnsJualList,
            'cari'             => $cari,
            'tgl1'             => $tgl1,
            'tgl2'             => $tgl2,
            'jns_jual'         => $jns_jual,
            'kd_bangsal'       => $kd_bangsal,
            'per_page'         => $perPage,
            'no_nota_list'     => is_array($noNotaList) ? implode("\n", $noNotaList) : $noNotaList,
        ]);
    }

    /**
     * Simpan Pelunasan Piutang Obat ke bayar_piutang
     */
    public function simpanBayar(Request $request)
    {
        $request->validate([
            'tgl_bayar'                => 'required|date',
            'kd_rek'                   => 'required|string',
            'nip_petugas'              => 'nullable|string',
            'items'                    => 'required|array|min:1',
            'items.*.nota_piutang'     => 'required|string',
            'items.*.no_rkm_medis'     => 'required|string',
            'items.*.bayar'            => 'required|numeric|min:0',
            'items.*.diskon'           => 'nullable|numeric|min:0',
            'items.*.tidak_terbayar'   => 'nullable|numeric|min:0',
        ]);

        $tglBayar = $request->tgl_bayar;
        $kdRekBayar = $request->kd_rek;
        $nipPetugas = $request->nip_petugas;
        $items = $request->items;

        $setAkun = DB::table('set_akun')->first();
        $kdRekPiutangObat = $setAkun->Piutang_Obat ?? '117000';
        $diskonPiutangRek = $setAkun->Diskon_Piutang ?? '';
        $tidakTerbayarRek = $setAkun->Piutang_Tidak_Terbayar ?? '';

        $petugasRow = !empty($nipPetugas) ? DB::table('petugas')->where('nip', $nipPetugas)->first() : null;
        $kodePetugas = $petugasRow ? $petugasRow->nip : (Auth::user()->username ?? 'Admin');
        $catatan = 'diverifikasi oleh ' . $kodePetugas;

        $suksesCount = 0;
        $totalBayarSemua = 0;

        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                $notaPiutang = $item['nota_piutang'];
                $noRkmMedis = $item['no_rkm_medis'];
                $besarCicilan = (float) ($item['bayar'] ?? 0);
                $diskonPiutang = (float) ($item['diskon'] ?? 0);
                $tidakTerbayar = (float) ($item['tidak_terbayar'] ?? 0);

                $totalPelunasanBaris = $besarCicilan + $diskonPiutang + $tidakTerbayar;
                if ($totalPelunasanBaris <= 0) {
                    continue;
                }

                $piutangRow = DB::table('piutang')->where('nota_piutang', $notaPiutang)->first();
                if (!$piutangRow) {
                    continue;
                }

                $sudahDibayarSebelumnya = (float) DB::table('bayar_piutang')
                    ->where('no_rawat', $notaPiutang)
                    ->sum(DB::raw('besar_cicilan + diskon_piutang + tidak_terbayar'));

                $sisaSebelumBayar = (float) $piutangRow->sisapiutang - $sudahDibayarSebelumnya;

                if ($totalPelunasanBaris > ($sisaSebelumBayar + 1)) {
                    throw new \Exception("Nilai pelunasan untuk Nota {$notaPiutang} (" . number_format($totalPelunasanBaris, 0, ',', '.') . ") melebihi sisa piutang (" . number_format($sisaSebelumBayar, 0, ',', '.') . ")!");
                }

                DB::table('bayar_piutang')->insert([
                    'tgl_bayar'             => $tglBayar,
                    'no_rkm_medis'          => $noRkmMedis,
                    'besar_cicilan'         => $besarCicilan,
                    'catatan'               => $catatan,
                    'no_rawat'              => $notaPiutang,
                    'kd_rek'                => $kdRekBayar,
                    'kd_rek_kontra'         => $kdRekPiutangObat,
                    'diskon_piutang'        => $diskonPiutang,
                    'kd_rek_diskon_piutang' => $diskonPiutangRek,
                    'tidak_terbayar'        => $tidakTerbayar,
                    'kd_rek_tidak_terbayar' => $tidakTerbayarRek,
                ]);

                $suksesCount++;
                $totalBayarSemua += $totalPelunasanBaris;
            }

            DB::commit();

            return response()->json([
                'success'      => true,
                'message'      => "Berhasil memproses pelunasan {$suksesCount} nota piutang obat dengan total Rp " . number_format($totalBayarSemua, 0, ',', '.'),
                'sukses_count' => $suksesCount,
                'total_bayar'  => $totalBayarSemua,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Simpan Pelunasan Piutang Obat: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Batalkan Pelunasan Piutang Obat Hari Ini (Khusus kd_rek_kontra = Piutang_Obat)
     */
    public function batalBayarHariIni(Request $request)
    {
        $tglBayar = $request->tgl_bayar ?? date('Y-m-d');
        $setAkun = DB::table('set_akun')->first();
        $kdRekPiutangObat = $setAkun->Piutang_Obat ?? '117000';

        $todayCount = DB::table('bayar_piutang')
            ->where('tgl_bayar', $tglBayar)
            ->where('kd_rek_kontra', $kdRekPiutangObat)
            ->count();

        if ($todayCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan transaksi pelunasan piutang obat pada tanggal ' . $tglBayar . ' untuk dibatalkan.',
            ], 404);
        }

        DB::beginTransaction();
        try {
            DB::table('bayar_piutang')
                ->where('tgl_bayar', $tglBayar)
                ->where('kd_rek_kontra', $kdRekPiutangObat)
                ->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil membatalkan {$todayCount} transaksi pelunasan piutang obat tanggal {$tglBayar}.",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Batal Pelunasan Piutang Obat: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
