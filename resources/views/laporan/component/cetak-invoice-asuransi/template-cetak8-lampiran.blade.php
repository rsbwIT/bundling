<table border="0px" width="1200px" class="mt-4">
    <tr class="text-center">
        <td>Lampiran</td>
    </tr>
</table>
<table border="1px" width="1200px" class="mt-4 text-xs" style="border-collapse: collapse;">
    <thead>
        <tr class="text-center">
            <th rowspan="2" style="vertical-align: middle;">No.</th>
            <th rowspan="2" style="vertical-align: middle;">Nama</th>
            <th rowspan="2" style="vertical-align: middle;">NIP</th>
            <th rowspan="2" style="vertical-align: middle;">NO.RM</th>
            <th rowspan="2" style="vertical-align: middle;">TANGGAL</th>
            <th colspan="8" style="vertical-align: middle;">RINCIAN BIAYA</th>
            <th rowspan="2" style="vertical-align: middle;">Jumlah</th>
        </tr>
        <tr class="text-center">
            <th>Tindakan</th>
            <th>SEWA RUANG</th>
            <th>EKG</th>
            <th>Jasa periksa</th>
            <th>HD</th>
            <th>laB/RO</th>
            <th>OBAT</th>
            <th>ADM</th>
        </tr>
    </thead>
    <tbody>
        @if ($getPasien)
            @php
                $totTindakan = 0;
                $totSewaRuang = 0;
                $totEkg = 0;
                $totJasaPeriksa = 0;
                $totHd = 0;
                $totLabRo = 0;
                $totObat = 0;
                $totAdm = 0;
                $totJumlah = 0;
            @endphp
            @foreach ($getPasien as $key => $item)
                @php
                    $tindakan = 0;
                    $sewaRuang = (float) ($item->getKamarInap ? $item->getKamarInap->sum('totalbiaya') : 0);
                    $ekg = 0;
                    $jasaPeriksa = 0;

                    $allTindakanItems = collect()
                        ->merge($item->getRalanDokter ?? [])
                        ->merge($item->getRalanParamedis ?? [])
                        ->merge($item->getRalanDrParamedis ?? [])
                        ->merge($item->getRanapDokter ?? [])
                        ->merge($item->getRanapParamedis ?? [])
                        ->merge($item->getRanapDrParamedis ?? [])
                        ->merge($item->getOprasi ?? [])
                        ->merge($item->getTambahan ?? []);

                    foreach ($allTindakanItems as $tRow) {
                        $nm = strtolower($tRow->nm_perawatan ?? '');
                        $biaya = (float) ($tRow->totalbiaya ?? 0);
                        if ($biaya == 0) continue;

                        if (str_contains($nm, 'sewa ruang') || str_contains($nm, 'sewa kamar')) {
                            $sewaRuang += $biaya;
                        } elseif (str_contains($nm, 'ekg') || str_contains($nm, 'ecg')) {
                            $ekg += $biaya;
                        } elseif (
                            str_contains($nm, 'jasa periksa') ||
                            str_contains($nm, 'jasa pemeriksaan') ||
                            str_contains($nm, 'visite') ||
                            str_contains($nm, 'konsul') ||
                            str_contains($nm, 'jasa operator hd')
                        ) {
                            $jasaPeriksa += $biaya;
                        } else {
                            $tindakan += $biaya;
                        }
                    }

                    $hd = 0;
                    $obat = (float) ($item->getReturObat ? $item->getReturObat->sum('totalbiaya') : 0);
                    foreach (($item->getObat ?? []) as $oRow) {
                        $nm = strtolower($oRow->nm_perawatan ?? '');
                        $biaya = (float) ($oRow->totalbiaya ?? 0);
                        if ($biaya == 0) continue;

                        if (str_contains($nm, 'alkes habis pakai') || str_contains($nm, 'hemodialisa')) {
                            $hd += $biaya;
                        } else {
                            $obat += $biaya;
                        }
                    }

                    $labRo = (float) ($item->getLaborat ? $item->getLaborat->sum('totalbiaya') : 0)
                           + (float) ($item->getRadiologi ? $item->getRadiologi->sum('totalbiaya') : 0);
                    $adm = (float) ($item->getRegistrasi ? $item->getRegistrasi->sum('totalbiaya') : 0);
                    $jumlah = (float) ($item->total_biaya ?? 0);

                    $totTindakan += $tindakan;
                    $totSewaRuang += $sewaRuang;
                    $totEkg += $ekg;
                    $totJasaPeriksa += $jasaPeriksa;
                    $totHd += $hd;
                    $totLabRo += $labRo;
                    $totObat += $obat;
                    $totAdm += $adm;
                    $totJumlah += $jumlah;

                    $noNotaStr = '';
                    if (!empty($item->getNomorNota) && count($item->getNomorNota) > 0) {
                        $noNotaStr = trim(str_replace(':', '', $item->getNomorNota->first()->nm_perawatan ?? ''));
                    }
                    $tglDisplay = $noNotaStr ?: ($item->tgl_byr ?? $item->tgl_registrasi ?? '-');
                @endphp
                <tr>
                    <td class="text-center" style="width: 30px;">{{ $key + 1 }}</td>
                    <td>{{ $item->nm_pasien }}</td>
                    <td class="text-center">{{ $item->nomor_kartu }}</td>
                    <td class="text-center">{{ $item->no_rkm_medis }}</td>
                    <td class="text-center">{{ $tglDisplay }}</td>
                    <td class="text-right">{{ $tindakan != 0 ? number_format($tindakan, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $sewaRuang != 0 ? number_format($sewaRuang, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $ekg != 0 ? number_format($ekg, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $jasaPeriksa != 0 ? number_format($jasaPeriksa, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $hd != 0 ? number_format($hd, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $labRo != 0 ? number_format($labRo, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $obat != 0 ? number_format($obat, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $adm != 0 ? number_format($adm, 0, ',', '.') : '-' }}</td>
                    <td class="text-right text-bold">{{ number_format($jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" class="text-right text-bold">Total :</td>
                <td class="text-right text-bold">{{ $totTindakan != 0 ? number_format($totTindakan, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totSewaRuang != 0 ? number_format($totSewaRuang, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totEkg != 0 ? number_format($totEkg, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totJasaPeriksa != 0 ? number_format($totJasaPeriksa, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totHd != 0 ? number_format($totHd, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totLabRo != 0 ? number_format($totLabRo, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totObat != 0 ? number_format($totObat, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ $totAdm != 0 ? number_format($totAdm, 0, ',', '.') : '-' }}</td>
                <td class="text-right text-bold">{{ number_format($totJumlah, 0, ',', '.') }}</td>
            </tr>
        @endif
    </tbody>
</table>

<table border="0px" width="1200px" class="mt-4">
    <tr>
        <td width="100px"></td>
        <td>
            <b>Mengetahui</b><br>
            <b>Direktur Utama</b>
            <br><br><br><br><br><br>
            <b>dr. Arief Yulizar, MARS, FISQua.CHAE</b>
        </td>
        <td width="300px"></td>
        <td>
            <b>Bandar Lampung,
                {{ date('d', strtotime($getListInvoice->tgl_cetak)) }}-{{ \App\Services\BulanRomawi::BulanIndo(date('m', strtotime($getListInvoice->tgl_cetak))) }}-{{ date('Y', strtotime($getListInvoice->tgl_cetak)) }}</b><br>
            <b>Koord. Tagihan Perusahaan</b>
            <br><br><br><br><br><br>
            <b>(....................................................)</b>
        </td>
    </tr>
</table>
