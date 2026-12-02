@extends('layout.layoutDashboard')
@section('title', 'Laporan Operasi')

@push('styles')
<style>
    /* Styling Card & Header */
    .card-laporan {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        background: #ffffff;
    }
    .card-laporan .card-header {
        background: #ffffff;
        border-bottom: 1px solid #edf2f7;
        padding: 16px 20px;
    }

    /* Summary Cards */
    .stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .stat-card.active-total { border-color: #3b82f6; background: #eff6ff; }
    .stat-card.active-sudah { border-color: #16a34a; background: #f0fdf4; }
    .stat-card.active-belum { border-color: #dc2626; background: #fef2f2; }
    .stat-card .stat-title {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .stat-card .stat-value {
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    /* Table Styling */
    .table-laporan thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 2px solid #e2e8f0;
        vertical-align: middle;
        padding: 10px 8px;
    }
    .table-laporan tbody td {
        font-size: 12px;
        vertical-align: top;
        padding: 9px 8px;
        border-color: #e2e8f0;
        color: #334155;
    }
    .table-laporan tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-laporan tbody tr.row-belum-isi {
        background-color: #fff5f5;
    }
    .table-laporan tbody tr.row-belum-isi:hover {
        background-color: #fee2e2;
    }
    .table-laporan tbody tr.row-belum-isi td:first-child {
        border-left: 3px solid #dc2626;
    }

    /* Laporan Operasi Content Box */
    .box-laporan-op {
        max-width: 460px;
        min-width: 300px;
        white-space: pre-wrap;
        word-break: break-word;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 11.5px;
        line-height: 1.5;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 8px 10px;
        color: #1e293b;
        max-height: 220px;
        overflow-y: auto;
    }
    .box-laporan-belum {
        min-width: 240px;
        background-color: #fef2f2;
        border: 1px dashed #fca5a5;
        border-radius: 6px;
        padding: 10px 12px;
        color: #991b1b;
        font-size: 12px;
    }

    /* Badges */
    .badge-soft-primary { background-color: #e0e7ff; color: #3730a3; }
    .badge-soft-success { background-color: #dcfce7; color: #166534; }
    .badge-soft-info { background-color: #e0f2fe; color: #075985; }
    .badge-soft-warning { background-color: #fef3c7; color: #92400e; }
    .badge-soft-danger { background-color: #fee2e2; color: #991b1b; }
    .badge-soft-secondary { background-color: #f1f5f9; color: #475569; }

    /* Filter Form Controls */
    .filter-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px 8px 16px;
    }
    .filter-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
        white-space: nowrap;
        display: block;
    }
    .form-filter-control {
        height: 34px !important;
        font-size: 12.5px;
    }
    .btn-filter-action {
        height: 34px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 12.5px;
    }
</style>
@endpush

@section('konten')
<div class="container-fluid px-3 py-2">
    <div class="card card-laporan mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-dark">
                    <i class="fas fa-procedures text-danger mr-2"></i>Laporan &amp; Monitoring Pengisian Operasi
                </h5>
                <p class="text-muted small mb-0">Data Booking Operasi vs Laporan Operasi untuk memantau template yang belum diisi</p>
            </div>
            <div class="mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" id="copyButton">
                    <i class="fas fa-copy mr-1"></i> Salin Tabel
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- RINGKASAN STATUS (CLICKABLE FILTER) --}}
            @php
                $baseParams = request()->except(['status_laporan', 'page']);
                $currentStatusLaporan = request('status_laporan', $statusLaporan);
            @endphp
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <a href="{{ url('/laporan-operasi') . '?' . http_build_query($baseParams) }}"
                        class="stat-card {{ empty($currentStatusLaporan) ? 'active-total' : '' }}">
                        <div>
                            <div class="stat-title">Total Booking Operasi</div>
                            <div class="stat-value text-primary">{{ number_format($totalBooking, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik untuk tampilkan semua</small>
                        </div>
                        <div class="stat-icon badge-soft-primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-2">
                    <a href="{{ url('/laporan-operasi') . '?' . http_build_query(array_merge($baseParams, ['status_laporan' => 'sudah'])) }}"
                        class="stat-card {{ $currentStatusLaporan === 'sudah' ? 'active-sudah' : '' }}">
                        <div>
                            <div class="stat-title">Sudah Diisi Template</div>
                            <div class="stat-value text-success">{{ number_format($totalSudah, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik untuk filter sudah diisi</small>
                        </div>
                        <div class="stat-icon badge-soft-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-2">
                    <a href="{{ url('/laporan-operasi') . '?' . http_build_query(array_merge($baseParams, ['status_laporan' => 'belum'])) }}"
                        class="stat-card {{ $currentStatusLaporan === 'belum' ? 'active-belum' : '' }}">
                        <div>
                            <div class="stat-title">Belum Diisi Template</div>
                            <div class="stat-value text-danger">{{ number_format($totalBelum, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik untuk filter belum diisi</small>
                        </div>
                        <div class="stat-icon badge-soft-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </a>
                </div>
            </div>

            {{-- FORM FILTER --}}
            <form action="{{ url('/laporan-operasi') }}" method="GET" class="filter-box mb-3">
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Cari Kata Kunci</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" name="cariNomor" class="form-control form-filter-control"
                                placeholder="No Rawat / RM / Pasien / Dokter / Paket" value="{{ request('cariNomor', $cariNomor) }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Status Template Laporan</label>
                        <select name="status_laporan" class="form-control form-filter-control">
                            <option value="">Semua Status Template</option>
                            <option value="belum" {{ $currentStatusLaporan === 'belum' ? 'selected' : '' }}>Belum Diisi Template</option>
                            <option value="sudah" {{ $currentStatusLaporan === 'sudah' ? 'selected' : '' }}>Sudah Diisi Template</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Status Booking Operasi</label>
                        <select name="status_booking" class="form-control form-filter-control">
                            <option value="">Semua Status Booking</option>
                            <option value="Menunggu" {{ request('status_booking', $statusBooking) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Proses Operasi" {{ request('status_booking', $statusBooking) == 'Proses Operasi' ? 'selected' : '' }}>Proses Operasi</option>
                            <option value="Selesai" {{ request('status_booking', $statusBooking) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Status Perawatan</label>
                        <select name="status_lanjut" class="form-control form-filter-control">
                            <option value="">Semua (Ralan &amp; Ranap)</option>
                            <option value="Ralan" {{ request('status_lanjut', $statusLanjut) == 'Ralan' ? 'selected' : '' }}>Rawat Jalan (Ralan)</option>
                            <option value="Ranap" {{ request('status_lanjut', $statusLanjut) == 'Ranap' ? 'selected' : '' }}>Rawat Inap (Ranap)</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Tgl Booking Mulai</label>
                        <input type="date" name="tgl1" class="form-control form-filter-control"
                            value="{{ request('tgl1', $tgl1) }}">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Tgl Booking Sampai</label>
                        <input type="date" name="tgl2" class="form-control form-filter-control"
                            value="{{ request('tgl2', $tgl2) }}">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Penjamin / Cara Bayar</label>
                        <button type="button"
                            class="btn btn-default bg-white border form-filter-control w-100 d-flex justify-content-between align-items-center"
                            data-toggle="modal" data-target="#modal-penjamin">
                            <span class="text-truncate small">
                                @if(request('kdPenjamin'))
                                    {{ count(array_filter(explode(',', request('kdPenjamin')))) }} Penjamin Dipilih
                                @else
                                    Semua Penjamin
                                @endif
                            </span>
                            <i class="fas fa-credit-card text-muted ml-1"></i>
                        </button>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label d-none d-md-block">&nbsp;</label>
                        <div class="d-flex" style="gap: 6px;">
                            <button type="submit" class="btn btn-primary btn-filter-action flex-fill shadow-sm">
                                <i class="fas fa-filter mr-1"></i> Filter Data
                            </button>
                            <a href="{{ url('/laporan-operasi') }}" class="btn btn-outline-secondary btn-filter-action px-3" title="Reset Filter">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- MODAL PENJAMIN DUAL LISTBOX --}}
                <div class="modal fade" id="modal-penjamin" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title font-weight-bold text-dark">
                                    <i class="fas fa-wallet mr-2 text-primary"></i>Pilih Penjamin / Cara Bayar
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <select multiple="multiple" size="10" name="duallistbox[]">
                                    @php
                                        $selectedPj = request('kdPenjamin') ? explode(',', request('kdPenjamin')) : [];
                                    @endphp
                                    @foreach ($penjab as $item)
                                        <option value="{{ $item->kd_pj }}" {{ in_array($item->kd_pj, $selectedPj) ? 'selected' : '' }}>
                                            {{ $item->png_jawab }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="kdPenjamin" id="kdPenjamin" value="{{ request('kdPenjamin') }}">
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary btn-sm" id="btnResetPenjamin">Reset Pilihan</button>
                                <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">Terapkan Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- TOOLBAR INFO DATA --}}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="small text-muted">
                    Menampilkan <strong>{{ $results->firstItem() ?? 0 }} - {{ $results->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($results->total(), 0, ',', '.') }}</strong> data
                    @if($currentStatusLaporan === 'belum')
                        <span class="badge badge-danger ml-1">Filter: Belum Diisi Template</span>
                    @elseif($currentStatusLaporan === 'sudah')
                        <span class="badge badge-success ml-1">Filter: Sudah Diisi Template</span>
                    @endif
                </div>
                <div class="small text-muted">
                    Periode Booking: <strong>{{ date('d-m-Y', strtotime($tgl1)) }}</strong> s.d <strong>{{ date('d-m-Y', strtotime($tgl2)) }}</strong>
                </div>
            </div>

            {{-- TABEL LAPORAN OPERASI --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-laporan" id="tableToCopy">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th style="width: 120px;">Status Template</th>
                            <th style="width: 155px;">No. Rawat &amp; Pasien</th>
                            <th style="width: 190px;">Booking Operasi</th>
                            <th style="width: 150px;">Dokter Operator</th>
                            <th style="width: 170px;">Waktu &amp; Diagnosa</th>
                            <th style="min-width: 320px;">Laporan Operasi (Template)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $key => $item)
                            @php
                                $isFilled = (int) $item->is_template_filled === 1;
                                $hasRow = (int) $item->has_laporan_row === 1;
                                $statusBookingBadge = match ($item->status_booking) {
                                    'Selesai' => 'badge-soft-success',
                                    'Proses Operasi' => 'badge-soft-info',
                                    default => 'badge-soft-warning',
                                };
                            @endphp
                            <tr class="{{ !$isFilled ? 'row-belum-isi' : '' }}">
                                <td class="text-center font-weight-bold text-muted">{{ $results->firstItem() + $key }}</td>

                                {{-- STATUS TEMPLATE --}}
                                <td class="text-center">
                                    @if($isFilled)
                                        <span class="badge badge-soft-success px-2 py-1 d-inline-block mb-1" style="font-size: 11px;">
                                            <i class="fas fa-check-circle mr-1"></i>Sudah Diisi
                                        </span>
                                    @else
                                        <span class="badge badge-danger px-2 py-1 d-inline-block mb-1" style="font-size: 11px;">
                                            <i class="fas fa-exclamation-circle mr-1"></i>Belum Diisi
                                        </span>
                                        <div class="text-danger" style="font-size: 10.5px;">
                                            {{ $hasRow ? 'Isi template kosong' : 'Belum ada laporan' }}
                                        </div>
                                    @endif
                                </td>

                                {{-- NO RAWAT & PASIEN --}}
                                <td>
                                    <div class="font-weight-bold text-primary">{{ $item->no_rawat }}</div>
                                    <div class="font-weight-bold text-dark mt-1">{{ $item->nm_pasien }}</div>
                                    <small class="text-muted d-block">RM: <strong>{{ $item->no_rkm_medis }}</strong></small>
                                    <div class="mt-1">
                                        <span class="badge {{ $item->status_lanjut == 'Ranap' ? 'badge-soft-success' : 'badge-soft-info' }} px-2 py-1">
                                            {{ $item->status_lanjut }}
                                        </span>
                                        <span class="badge badge-soft-secondary px-2 py-1 text-truncate" style="max-width: 100px; vertical-align: middle;" title="{{ $item->png_jawab }}">
                                            {{ $item->png_jawab }}
                                        </span>
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        Reg: {{ date('d-m-Y', strtotime($item->tgl_registrasi)) }}
                                    </small>
                                </td>

                                {{-- BOOKING OPERASI --}}
                                <td>
                                    <div class="mb-1">
                                        <span class="badge {{ $statusBookingBadge }} px-2 py-1">
                                            {{ $item->status_booking ?: '-' }}
                                        </span>
                                        @if(!empty($item->nm_ruang_ok))
                                            <span class="badge badge-soft-secondary px-2 py-1">{{ $item->nm_ruang_ok }}</span>
                                        @endif
                                    </div>
                                    <div class="font-weight-bold text-dark">
                                        <i class="far fa-calendar-alt text-primary mr-1"></i>{{ date('d-m-Y', strtotime($item->tgl_booking)) }}
                                    </div>
                                    <small class="text-muted d-block">
                                        <i class="far fa-clock mr-1"></i>{{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                                    </small>
                                    @if(!empty($item->nm_paket))
                                        <div class="small text-dark mt-1 font-weight-bold" style="line-height: 1.3;">
                                            {{ $item->nm_paket }}
                                        </div>
                                    @endif
                                </td>

                                {{-- DOKTER OPERATOR --}}
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $item->nm_dokter ?? '-' }}</div>
                                    @if(!empty($item->kategori_operasi))
                                        <small class="badge badge-soft-secondary mt-1">{{ $item->kategori_operasi }}</small>
                                    @endif
                                    @if(!empty($item->jenis_anasthesi))
                                        <small class="text-muted d-block mt-1">Anestesi: {{ $item->jenis_anasthesi }}</small>
                                    @endif
                                </td>

                                {{-- WAKTU & DIAGNOSA OPERASI --}}
                                <td>
                                    @if($hasRow)
                                        <div class="small font-weight-bold text-dark mb-1">
                                            <i class="far fa-clock text-info mr-1"></i>{{ date('d-m-Y H:i', strtotime($item->tgl_operasi)) }}
                                        </div>
                                        @if(!empty($item->selesaioperasi))
                                            <small class="text-muted d-block mb-1">
                                                Selesai: {{ date('d-m-Y H:i', strtotime($item->selesaioperasi)) }}
                                            </small>
                                        @endif
                                        <div class="mb-1">
                                            <span class="badge badge-soft-warning">Pre-Op</span>
                                            <span class="small text-dark d-block">{{ $item->diagnosa_preop ?: '-' }}</span>
                                        </div>
                                        <div class="mb-1">
                                            <span class="badge badge-soft-primary">Post-Op</span>
                                            <span class="small text-dark d-block">{{ $item->diagnosa_postop ?: '-' }}</span>
                                        </div>
                                        <div class="small text-muted">
                                            PA:
                                            @if($item->permintaan_pa == 'Ya')
                                                <span class="badge badge-warning px-1">Ya</span>
                                            @else
                                                <span>Tidak</span>
                                            @endif
                                            @if(!empty($item->jaringan_dieksekusi) && $item->jaringan_dieksekusi != '-')
                                                | Jar: {{ $item->jaringan_dieksekusi }}
                                            @endif
                                            @if(!empty($item->nomor_implan) && $item->nomor_implan != '-')
                                                | Implan: {{ $item->nomor_implan }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted font-italic small">- Belum ada data laporan -</span>
                                    @endif
                                </td>

                                {{-- LAPORAN OPERASI --}}
                                <td>
                                    @if($isFilled)
                                        <div class="box-laporan-op">{!! nl2br(e($item->laporan_operasi)) !!}</div>
                                    @else
                                        <div class="box-laporan-belum">
                                            <div class="font-weight-bold mb-1">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Belum Diisi Template
                                            </div>
                                            <small class="d-block">
                                                @if($hasRow)
                                                    Data header laporan operasi sudah tersimpan, namun isi template laporan operasi masih kosong.
                                                @else
                                                    Pasien sudah terjadwal di Booking Operasi, namun Laporan Operasi belum diinput di SIMRS.
                                                @endif
                                            </small>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-file-medical-alt fa-3x text-muted mb-3 d-block"></i>
                                    <h6 class="font-weight-bold">Data Booking / Laporan Operasi Tidak Ditemukan</h6>
                                    <p class="small text-muted mb-0">Silakan sesuaikan filter tanggal atau kata kunci pencarian Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                <small class="text-muted">
                    Menampilkan halaman {{ $results->currentPage() }} dari {{ $results->lastPage() }}
                </small>
                <div>
                    {{ $results->links('pagination::bootstrap-4') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Init Dual Listbox if available
        if (typeof $.fn.bootstrapDualListbox !== 'undefined') {
            var dualList = $('select[name="duallistbox[]"]').bootstrapDualListbox({
                nonSelectedListLabel: 'Daftar Penjamin',
                selectedListLabel: 'Penjamin Terpilih',
                preserveSelectionOnMove: 'moved',
                moveOnSelect: false,
                infoText: 'Menampilkan {0}',
                infoTextEmpty: 'Kosong',
                filterPlaceHolder: 'Cari penjamin...'
            });

            $('#modal-penjamin .btn-primary').on('click', function() {
                var selected = $('select[name="duallistbox[]"]').val();
                $('#kdPenjamin').val(selected ? selected.join(',') : '');
            });

            $('#btnResetPenjamin').on('click', function() {
                $('select[name="duallistbox[]"]').val([]).trigger('change');
                $('#kdPenjamin').val('');
                dualList.bootstrapDualListbox('refresh');
            });
        }

        // Copy Table
        var copyBtn = document.getElementById("copyButton");
        if (copyBtn) {
            copyBtn.addEventListener("click", function() {
                copyTableToClipboard("tableToCopy");
            });
        }
    });

    function copyTableToClipboard(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return;
        const range = document.createRange();
        range.selectNode(table);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
        try {
            document.execCommand("copy");
            window.getSelection().removeAllRanges();
            alert("Tabel laporan operasi berhasil disalin ke clipboard!");
        } catch (err) {
            console.error("Gagal menyalin tabel:", err);
            alert("Gagal menyalin tabel. Silakan gunakan shortcut Ctrl+C.");
        }
    }
</script>
@endpush
