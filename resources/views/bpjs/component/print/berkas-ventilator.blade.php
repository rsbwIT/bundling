@if(isset($getVentilatorData) && $getVentilatorData !== null && count($getVentilatorData['rows'] ?? []) > 0)
@php
    $vPasien = $getVentilatorData['pasien'] ?? null;
    $vRows = $getVentilatorData['rows'] ?? collect();
    $vTglMasuk = $getVentilatorData['tgl_masuk'] ?? null;
    $vJamMasuk = $getVentilatorData['jam_masuk'] ?? null;
    $vDokter = $getVentilatorData['nm_dokter'] ?? '-';
@endphp
<div class="vent-sheet-wrap" style="font-family: Arial, Helvetica, sans-serif; color: #000; font-size: 11px; page-break-before: always;">
    <style>
        .vent-kop-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .vent-kop-table td { border: none; padding: 2px; vertical-align: middle; }
        .vent-box { width: 100%; border-collapse: collapse; border: 1.5px solid #000; }
        .vent-title-cell {
            background-color: #d9d9d9;
            text-align: center;
            font-weight: bold;
            font-size: 12.5px;
            letter-spacing: 0.3px;
            padding: 5px 8px;
            border: 1px solid #000;
        }
        .vent-info-table { width: 100%; border-collapse: collapse; }
        .vent-info-table td { border: none; padding: 2px 4px; font-size: 11px; vertical-align: top; }
        .vent-data-table { width: 100%; border-collapse: collapse; margin-top: 0; }
        .vent-data-table th, .vent-data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 11px;
            vertical-align: top;
        }
        .vent-data-table th {
            background-color: #d9d9d9;
            text-align: center;
            font-weight: bold;
            vertical-align: middle;
        }
        .vent-center { text-align: center; }
        body.dark-mode .vent-title-cell,
        body.dark-mode .vent-data-table th {
            background-color: #4b545c !important;
            color: #fff !important;
        }
    </style>

    {{-- KOP SURAT --}}
    <table class="vent-kop-table">
        <tr>
            <td style="width: 75px; text-align: left;">
                @if(isset($getSetting) && !empty($getSetting->logo))
                    <img src="data:image/png;base64,{{ base64_encode($getSetting->logo) }}" style="height: 58px; width: auto;">
                @else
                    <img src="{{ public_path('img/bw2.png') }}" style="height: 58px; width: auto;">
                @endif
            </td>
            <td style="text-align: center; padding-right: 75px;">
                <div style="font-size: 16px; font-weight: bold;">
                    {{ $getSetting->nama_instansi ?? 'RS. BUMI WARAS' }}
                </div>
                @php
                    $vAlamat = trim(implode(', ', array_filter([
                        $getSetting->alamat_instansi ?? '',
                        $getSetting->kabupaten ?? '',
                        $getSetting->propinsi ?? '',
                    ])));
                @endphp
                <div style="font-size: 11px; line-height: 1.35;">
                    {{ $vAlamat }}<br>
                    {{ $getSetting->kontak ?? '' }}<br>
                    E-mail : {{ $getSetting->email ?? '-' }}
                </div>
            </td>
        </tr>
    </table>

    <div style="border-top: 2px solid #000; margin-bottom: 6px;"></div>

    {{-- JUDUL + IDENTITAS PASIEN --}}
    <table class="vent-box">
        <tr>
            <td class="vent-title-cell">
                CATATAN OBSERVASI &amp; PEMASANGAN VENTILATOR INSTALASI INTENSIF TERPADU
            </td>
        </tr>
        <tr>
            <td style="padding: 4px 6px; border: 1px solid #000;">
                <table class="vent-info-table">
                    <tr>
                        <td style="width: 11%;">No. RM</td>
                        <td style="width: 2%;">:</td>
                        <td style="width: 24%;"><strong>{{ $vPasien->no_rkm_medis ?? '-' }}</strong></td>
                        <td style="width: 13%;">Jenis Kelamin</td>
                        <td style="width: 2%;">:</td>
                        <td style="width: 16%;">{{ $vPasien->jk ?? '-' }}</td>
                        <td style="width: 10%;">Tgl.Masuk</td>
                        <td style="width: 2%;">:</td>
                        <td style="width: 20%;">
                            {{ $vTglMasuk ? date('d/m/Y', strtotime($vTglMasuk)) : '-' }}
                            @if($vJamMasuk) &nbsp; {{ $vJamMasuk }} @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>:</td>
                        <td><strong>{{ $vPasien->nm_pasien ?? '-' }}</strong></td>
                        <td>Tgl.Lahir/Umur</td>
                        <td>:</td>
                        <td>{{ !empty($vPasien->tgl_lahir) ? date('d/m/Y', strtotime($vPasien->tgl_lahir)) : '-' }}</td>
                        <td>Dokter</td>
                        <td>:</td>
                        <td>{{ $vDokter }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- TABEL OBSERVASI VENTILATOR --}}
    <table class="vent-data-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 14%;">Tanggal &amp; Jam</th>
                <th colspan="6">Monitoring</th>
                <th rowspan="2" style="width: 23%;">Keterangan</th>
                <th rowspan="2" style="width: 15%;">Petugas</th>
            </tr>
            <tr>
                <th style="width: 11%;">Mode</th>
                <th style="width: 6%;">VT</th>
                <th style="width: 13%;">Pakar</th>
                <th style="width: 5%;">RR</th>
                <th style="width: 7%;">REF/PS</th>
                <th style="width: 6%;">EE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vRows as $row)
                <tr>
                    <td class="vent-center" style="white-space: nowrap;">
                        {{ !empty($row->tgl_perawatan) ? date('d/m/Y', strtotime($row->tgl_perawatan)) : '-' }}
                        &nbsp;{{ $row->jam_rawat ?? '' }}
                    </td>
                    <td class="vent-center">{{ $row->mode ?: '-' }}</td>
                    <td class="vent-center">{{ $row->vt ?: '-' }}</td>
                    <td class="vent-center">{{ $row->pakar ?: '-' }}</td>
                    <td class="vent-center">{{ $row->rr ?: '-' }}</td>
                    <td class="vent-center">{{ $row->reefps ?: '-' }}</td>
                    <td class="vent-center">{{ $row->ee ?: '-' }}</td>
                    <td style="white-space: pre-line; text-align: center;">{{ $row->keterangan ?: '-' }}</td>
                    <td class="vent-center">{{ $row->nama_petugas ?: ($row->nip ?: '-') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
