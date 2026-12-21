@extends('..layout.layoutDashboard')
@section('title', 'JM PIUTANG ASURANSI MURNI (TGL NOTA)')

@section('konten')
    <div class="card">
        <div class="card-body">
            <form action="{{ url($actionCari) }}" method="GET">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Cari Pasien</label>
                            <div class="input-group input-group-xs">
                                <input type="text" name="cariNomor" class="form-control form-control-xs"
                                    placeholder="Cari Nama/RM/No Rawat" value="{{ request('cariNomor') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Tgl Cetak Nota (Dari)</label>
                            <div class="input-group input-group-xs">
                                <input type="date" name="tgl1" class="form-control form-control-xs"
                                    value="{{ request('tgl1', $tanggl1) }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Tgl Cetak Nota (Sampai)</label>
                            <div class="input-group input-group-xs">
                                <input type="date" name="tgl2" class="form-control form-control-xs"
                                    value="{{ request('tgl2', $tanggl2) }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Status Piutang</label>
                            <div class="input-group input-group-xs">
                                <select name="statusLunas" class="form-control form-control-xs">
                                    <option value="Semua" {{ ($statusLunas ?? 'Semua') == 'Semua' ? 'selected' : '' }}>Semua Status</option>
                                    <option value="Lunas" {{ ($statusLunas ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="Belum Lunas" {{ ($statusLunas ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Penjamin (Asuransi Murni)</label>
                            <div class="input-group input-group-xs">
                                <button type="button"
                                    class="btn btn-default form-control form-control-xs d-flex justify-content-between"
                                    data-toggle="modal" data-target="#modal-lg-penjab">
                                    <p class="mb-0">Pilih Penjamin</p>
                                    <p class="mb-0"><i class="nav-icon fas fa-credit-card"></i></p>
                                </button>
                            </div>
                            <div class="modal fade" id="modal-lg-penjab">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Pilih Penjamin / Asuransi Murni</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            @php
                                                $selectedPenjamin = request('kdPenjamin') ? explode(',', request('kdPenjamin')) : [];
                                            @endphp
                                            <select multiple="multiple" size="10" name="duallistbox_penjab[]">
                                                @foreach ($penjab ?? [] as $item)
                                                    <option value="{{ $item->kd_pj }}" {{ in_array($item->kd_pj, $selectedPenjamin) ? 'selected' : '' }}>
                                                        {{ $item->png_jawab }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="kdPenjamin" value="{{ request('kdPenjamin') }}">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="text-xs mb-1">Dokter</label>
                            <div class="input-group input-group-xs">
                                <button type="button"
                                    class="btn btn-default form-control form-control-xs d-flex justify-content-between"
                                    data-toggle="modal" data-target="#modal-lg2">
                                    <p class="mb-0">Pilih Dokter</p>
                                    <p class="mb-0"><i class="nav-icon fas fa-hospital-user"></i></p>
                                </button>
                            </div>
                            <div class="modal fade" id="modal-lg2">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Pilih Dokter</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            @php
                                                $selectedDokter = request('kdDokter') ? explode(',', request('kdDokter')) : [];
                                            @endphp
                                            <select multiple="multiple" size="10" name="duallistbox2[]">
                                                @foreach ($dokter as $item)
                                                    <option value="{{ $item->kd_dokter }}" {{ in_array($item->kd_dokter, $selectedDokter) ? 'selected' : '' }}>
                                                        {{ $item->nm_dokter }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="kdDokter" value="{{ request('kdDokter') }}">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row no-print mb-2">
                    <div class="col-md-6 d-flex align-items-center">
                        <button type="submit" class="btn btn-sm btn-primary mr-2">
                            <i class="fa fa-search"></i> Cari
                        </button>
                        <a href="{{ url($actionCari) }}" class="btn btn-sm btn-outline-secondary mr-3">
                            <i class="fas fa-sync-alt"></i> Reset
                        </a>
                        <span class="badge badge-info mr-2">Tgl Nota: {{ $tanggl1 }} s/d {{ $tanggl2 }}</span>
                        <span class="badge {{ ($statusLunas ?? 'Semua') == 'Lunas' ? 'badge-success' : (($statusLunas ?? 'Semua') == 'Belum Lunas' ? 'badge-warning' : 'badge-secondary') }}">
                            Status: {{ $statusLunas ?? 'Semua' }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-sm btn-default float-right" id="copyButton">
                            <i class="fas fa-copy"></i> Copy table
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped text-xs text-center w-100" style="white-space: nowrap; width: 100%;" id="tableToCopy">
                    <thead style="background-color: #b4a7d6; color: black;">
                        <tr>
                            <th rowspan="3" class="align-middle">No</th>
                            <th rowspan="3" class="align-middle">Kode</th>
                            <th rowspan="3" class="align-middle">KODE ID KHANZA</th>
                            <th rowspan="3" class="align-middle">Nama</th>
                            <th colspan="3" class="align-middle text-center">PIUTANG ASURANSI MURNI ({{ strtoupper($statusLunas ?? 'SEMUA') }})</th>
                        </tr>
                        <tr>
                            <th colspan="2" class="align-middle text-center">ASURANSI MURNI</th>
                            <th rowspan="2" class="align-middle">TOTAL</th>
                        </tr>
                        <tr>
                            <th class="align-middle">Rawat Inap</th>
                            <th class="align-middle">Rawat Jalan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse ($mappedTemplate as $item)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $item->kode_template }}</td>
                                <td>{{ $item->kode_id_khanza }}</td>
                                <td class="text-left">
                                    @if($item->kode_id_khanza)
                                        <a href="{{ url('/jm-piutang-asuransi/detail') }}?kd_dokter={{ $item->kode_id_khanza }}&tgl1={{ $tanggl1 }}&tgl2={{ $tanggl2 }}&kdPenjamin={{ request('kdPenjamin') }}&statusLunas={{ urlencode($statusLunas ?? 'Semua') }}" target="_blank" title="Lihat detail tindakan">
                                            {{ $item->nama_template }} <i class="fas fa-external-link-alt text-xs text-muted"></i>
                                        </a>
                                    @else
                                        {{ $item->nama_template }}
                                    @endif
                                </td>
                                <td class="text-right">{{ number_format($item->total_ranap) }}</td>
                                <td class="text-right">{{ number_format($item->total_ralan) }}</td>
                                <td class="text-right">{{ number_format($item->grand_total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Tidak ada data di rentang waktu ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot style="background-color: #e9ecef; color: black; font-weight: bold;">
                        <tr>
                            <td colspan="4" class="text-right align-middle">TOTAL KESELURUHAN</td>
                            <td class="text-right">{{ number_format($mappedTemplate->sum('total_ranap')) }}</td>
                            <td class="text-right">{{ number_format($mappedTemplate->sum('total_ralan')) }}</td>
                            <td class="text-right">{{ number_format($mappedTemplate->sum('grand_total')) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <style>
        #tableToCopy thead th {
            border: 1px solid #777;
        }
    </style>

    <script>
        var demoPenjab = $('select[name="duallistbox_penjab[]"]').bootstrapDualListbox();
        var demo2 = $('select[name="duallistbox2[]"]').bootstrapDualListbox();

        $('form').submit(function(e) {
            var penjabVal = $('select[name="duallistbox_penjab[]"]').val();
            $('input[name="kdPenjamin"]').val(penjabVal ? penjabVal.join(',') : '');

            var dokterVal = $('select[name="duallistbox2[]"]').val();
            $('input[name="kdDokter"]').val(dokterVal ? dokterVal.join(',') : '');
        });

        document.getElementById("copyButton").addEventListener("click", function() {
            copyTableToClipboard("tableToCopy");
        });

        function copyTableToClipboard(tableId) {
            const table = document.getElementById(tableId);
            const copyHeaders = ['No', 'Kode', 'KODE ID KHANZA', 'Nama', 'Rawat Inap (Asuransi Murni)', 'Rawat Jalan (Asuransi Murni)', 'Total'];

            const lines = [];
            lines.push(copyHeaders.join('\t'));

            table.querySelectorAll('tbody tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                const rowData = [];
                cells.forEach(cell => {
                    rowData.push(cell.innerText.trim());
                });
                lines.push(rowData.join('\t'));
            });

            table.querySelectorAll('tfoot tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                const rowData = [];
                cells.forEach(cell => {
                    const colspan = parseInt(cell.getAttribute('colspan')) || 1;
                    rowData.push(cell.innerText.trim());
                    for (let i = 1; i < colspan; i++) {
                        rowData.push('');
                    }
                });
                lines.push(rowData.join('\t'));
            });

            const plainText = lines.join('\n');

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(plainText).then(() => {
                    alert("Tabel telah berhasil disalin ke clipboard.");
                }).catch(err => {
                    console.error("Clipboard API gagal, menggunakan fallback:", err);
                    fallbackCopyText(plainText);
                });
            } else {
                fallbackCopyText(plainText);
            }
        }

        function fallbackCopyText(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.left = '-9999px';
            textarea.style.top = '-9999px';
            document.body.appendChild(textarea);
            textarea.focus();
            textarea.select();
            try {
                document.execCommand('copy');
                alert("Tabel telah berhasil disalin ke clipboard.");
            } catch (err) {
                console.error("Tidak dapat menyalin tabel:", err);
            }
            document.body.removeChild(textarea);
        }
    </script>
@endsection
