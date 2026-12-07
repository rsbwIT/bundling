@extends('layout.layoutDashboard')
@section('title', 'Laporan Persetujuan & Penolakan Tindakan')

@push('styles')
<style>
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
        padding: 11px 14px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        text-decoration: none !important;
        transition: all 0.15s ease;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .stat-card.active-total { border-color: #6366f1; background: #eef2ff; }
    .stat-card.active-sudah { border-color: #16a34a; background: #f0fdf4; }
    .stat-card.active-belum { border-color: #dc2626; background: #fef2f2; }
    .stat-card.active-ralan { border-color: #0284c7; background: #f0f9ff; }
    .stat-card.active-ranap { border-color: #059669; background: #ecfdf5; }
    .stat-card .stat-title {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .stat-card .stat-value {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.25;
    }
    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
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
    .table-laporan tbody tr.row-ranap td:first-child {
        border-left: 3px solid #16a34a;
    }
    .table-laporan tbody tr.row-ralan td:first-child {
        border-left: 3px solid #0284c7;
    }
    .table-laporan tbody tr.row-belum-buat {
        background-color: #fff5f5;
    }
    .table-laporan tbody tr.row-belum-buat:hover {
        background-color: #fee2e2;
    }
    .table-laporan tbody tr.row-belum-buat td:first-child {
        border-left: 3px solid #dc2626;
    }

    .detail-text-cell {
        min-width: 155px;
        max-width: 230px;
        white-space: pre-wrap;
        word-break: break-word;
        line-height: 1.45;
        font-size: 11.5px;
    }
    .tindakan-list-box {
        min-width: 210px;
        max-width: 270px;
        max-height: 150px;
        overflow-y: auto;
        font-size: 11.5px;
        line-height: 1.4;
    }
    .tindakan-list-box ul {
        padding-left: 15px;
        margin-bottom: 0;
    }
    .tindakan-list-box li {
        margin-bottom: 2px;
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
@php
    $renderKonfirmasi = function ($val) {
        $v = strtolower(trim((string) $val));
        if (in_array($v, ['true', 'ya', '1', 'sudah'], true)) {
            return '<span class="badge badge-soft-success px-2 py-1 mt-1"><i class="fas fa-check mr-1"></i>' . e($val) . '</span>';
        }
        if ($v === '' || $v === '-') {
            return '<span class="badge badge-soft-secondary px-2 py-1 mt-1">-</span>';
        }
        return '<span class="badge badge-soft-danger px-2 py-1 mt-1"><i class="fas fa-times mr-1"></i>' . e($val) . '</span>';
    };

    $currentStatusLanjut = request('status_lanjut', $statusLanjut);
    $currentStatusBuat = request('status_buat', $statusBuat);
    $paramsNoBuat = request()->except(['status_buat', 'page']);
    $paramsNoLanjut = request()->except(['status_lanjut', 'page']);
    $paramsResetCards = request()->except(['status_buat', 'status_lanjut', 'page']);
@endphp

<div class="container-fluid px-3 py-2">
    <div class="card card-laporan mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-dark">
                    <i class="fas fa-file-signature text-primary mr-2"></i>Laporan &amp; Monitoring Persetujuan / Penolakan Tindakan
                </h5>
                <p class="text-muted small mb-0">
                    Memantau pasien Rawat Jalan &amp; Rawat Inap yang sudah maupun belum dibuat persetujuan/penolakan tindakan
                    <span class="badge badge-soft-info ml-1">Poliklinik Rehabilitasi Medik: khusus Kunjungan 1 (Fisio)</span>
                </p>
            </div>
            <div class="mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" id="copyButton">
                    <i class="fas fa-copy mr-1"></i> Salin Tabel
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- 5 KARTU RINGKASAN (CLICKABLE FILTER) --}}
            <div class="row mb-3">
                <div class="col-lg col-md-4 col-sm-6 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query($paramsResetCards) }}"
                        class="stat-card {{ empty($currentStatusBuat) && empty($currentStatusLanjut) ? 'active-total' : '' }}">
                        <div>
                            <div class="stat-title">Total Pasien</div>
                            <div class="stat-value text-primary">{{ number_format($totalAll, 0, ',', '.') }}</div>
                            <small class="text-muted">Semua data</small>
                        </div>
                        <div class="stat-icon badge-soft-primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-4 col-sm-6 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query(array_merge($paramsNoBuat, ['status_buat' => 'sudah'])) }}"
                        class="stat-card {{ $currentStatusBuat === 'sudah' ? 'active-sudah' : '' }}">
                        <div>
                            <div class="stat-title">Sudah Buat</div>
                            <div class="stat-value text-success">{{ number_format($totalSudah, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik filter sudah buat</small>
                        </div>
                        <div class="stat-icon badge-soft-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-4 col-sm-6 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query(array_merge($paramsNoBuat, ['status_buat' => 'belum'])) }}"
                        class="stat-card {{ $currentStatusBuat === 'belum' ? 'active-belum' : '' }}">
                        <div>
                            <div class="stat-title">Belum Buat</div>
                            <div class="stat-value text-danger">{{ number_format($totalBelum, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik filter belum buat</small>
                        </div>
                        <div class="stat-icon badge-soft-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-6 col-sm-6 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query(array_merge($paramsNoLanjut, ['status_lanjut' => $currentStatusLanjut === 'Ralan' ? '' : 'Ralan'])) }}"
                        class="stat-card {{ $currentStatusLanjut === 'Ralan' ? 'active-ralan' : '' }}">
                        <div>
                            <div class="stat-title">Rawat Jalan</div>
                            <div class="stat-value text-info">{{ number_format($totalRalan, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik filter Ralan</small>
                        </div>
                        <div class="stat-icon badge-soft-info">
                            <i class="fas fa-walking"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-6 col-sm-12 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query(array_merge($paramsNoLanjut, ['status_lanjut' => $currentStatusLanjut === 'Ranap' ? '' : 'Ranap'])) }}"
                        class="stat-card {{ $currentStatusLanjut === 'Ranap' ? 'active-ranap' : '' }}">
                        <div>
                            <div class="stat-title">Rawat Inap</div>
                            <div class="stat-value text-success">{{ number_format($totalRanap, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik filter Ranap</small>
                        </div>
                        <div class="stat-icon badge-soft-success">
                            <i class="fas fa-procedures"></i>
                        </div>
                    </a>
                </div>
            </div>

            {{-- FORM FILTER --}}
            <form action="{{ url('/persetujuan-penolakan-tindakan') }}" method="GET" class="filter-box mb-3">
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Cari Kata Kunci</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" name="cariNomor" class="form-control form-filter-control"
                                placeholder="No Rawat / RM / Pasien / Diagnosa" value="{{ request('cariNomor', $cariNomor) }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Cari Tindakan (Jns Perawatan)</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-notes-medical text-muted"></i></span>
                            </div>
                            <input type="text" name="cariTindakan" class="form-control form-filter-control"
                                placeholder="Contoh: infus, jahit, terapi..." value="{{ request('cariTindakan', $cariTindakan) }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Status Pembuatan</label>
                        <select name="status_buat" class="form-control form-filter-control">
                            <option value="">Semua (Sudah &amp; Belum Buat)</option>
                            <option value="belum" {{ $currentStatusBuat === 'belum' ? 'selected' : '' }}>Belum Buat</option>
                            <option value="sudah" {{ $currentStatusBuat === 'sudah' ? 'selected' : '' }}>Sudah Buat</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Jenis Perawatan (Ralan / Ranap)</label>
                        <select name="status_lanjut" class="form-control form-filter-control">
                            <option value="">Semua (Rawat Jalan &amp; Rawat Inap)</option>
                            <option value="Ralan" {{ $currentStatusLanjut === 'Ralan' ? 'selected' : '' }}>Rawat Jalan (Ralan)</option>
                            <option value="Ranap" {{ $currentStatusLanjut === 'Ranap' ? 'selected' : '' }}>Rawat Inap (Ranap)</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="filter-label">Poliklinik</label>
                        <select name="kd_poli" class="form-control form-filter-control">
                            <option value="">Semua Poliklinik</option>
                            @foreach($poliklinikList as $poli)
                                <option value="{{ $poli->kd_poli }}" {{ request('kd_poli', $kdPoli) == $poli->kd_poli ? 'selected' : '' }}>
                                    {{ $poli->nm_poli }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label class="filter-label">Tgl Registrasi Mulai</label>
                        <input type="date" name="tgl1" class="form-control form-filter-control"
                            value="{{ request('tgl1', $tgl1) }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label class="filter-label">Tgl Registrasi Sampai</label>
                        <input type="date" name="tgl2" class="form-control form-filter-control"
                            value="{{ request('tgl2', $tgl2) }}">
                    </div>

                    @if($hasPernyataan)
                        <div class="col-lg-2 col-md-6 mb-2">
                            <label class="filter-label">Status Pernyataan</label>
                            <select name="pernyataan" class="form-control form-filter-control">
                                <option value="">Semua</option>
                                <option value="Persetujuan" {{ request('pernyataan', $pernyataan) === 'Persetujuan' ? 'selected' : '' }}>Persetujuan</option>
                                <option value="Penolakan" {{ request('pernyataan', $pernyataan) === 'Penolakan' ? 'selected' : '' }}>Penolakan</option>
                                <option value="Belum Dikonfirmasi" {{ request('pernyataan', $pernyataan) === 'Belum Dikonfirmasi' ? 'selected' : '' }}>Belum Dikonfirmasi</option>
                            </select>
                        </div>
                    @endif

                    <div class="{{ $hasPernyataan ? 'col-lg-3' : 'col-lg-2' }} col-md-6 mb-2">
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

                    <div class="{{ $hasPernyataan ? 'col-lg-12' : 'col-lg-3' }} col-md-6 mb-2">
                        <label class="filter-label d-none d-md-block">&nbsp;</label>
                        <div class="d-flex justify-content-end" style="gap: 6px;">
                            <button type="submit" class="btn btn-primary btn-filter-action {{ $hasPernyataan ? 'px-4' : 'flex-fill' }} shadow-sm">
                                <i class="fas fa-filter mr-1"></i> Filter Data
                            </button>
                            <a href="{{ url('/persetujuan-penolakan-tindakan') }}" class="btn btn-outline-secondary btn-filter-action px-3" title="Reset Filter">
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
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div class="small text-muted">
                    Menampilkan <strong>{{ $results->firstItem() ?? 0 }} - {{ $results->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($results->total(), 0, ',', '.') }}</strong> data
                    @if($currentStatusBuat === 'belum')
                        <span class="badge badge-danger ml-1">Filter: Belum Buat</span>
                    @elseif($currentStatusBuat === 'sudah')
                        <span class="badge badge-success ml-1">Filter: Sudah Buat</span>
                    @endif
                    @if($currentStatusLanjut === 'Ralan')
                        <span class="badge badge-info ml-1">Rawat Jalan</span>
                    @elseif($currentStatusLanjut === 'Ranap')
                        <span class="badge badge-success ml-1">Rawat Inap</span>
                    @endif
                </div>
                <div class="small text-muted">
                    Periode Registrasi: <strong>{{ date('d-m-Y', strtotime($tgl1)) }}</strong> s.d <strong>{{ date('d-m-Y', strtotime($tgl2)) }}</strong>
                </div>
            </div>

            {{-- TABEL DATA --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-laporan" id="tableToCopy">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th style="width: 115px;">Status Buat</th>
                            <th style="width: 170px;">No. Rawat &amp; Pasien</th>
                            <th style="width: 170px;">Jenis Rawat &amp; Unit</th>
                            <th style="width: 220px;">Tindakan (Jns Perawatan)</th>
                            <th>Diagnosa &amp; Konfirmasi</th>
                            <th>Tindakan &amp; Konfirmasi</th>
                            <th>Indikasi Tindakan &amp; Konfirmasi</th>
                            <th>Tata Cara &amp; Konfirmasi</th>
                            <th>Tujuan &amp; Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $key => $item)
                            @php
                                $sudahBuat = (int) $item->sudah_buat === 1;
                                $isRanap = $item->status_lanjut === 'Ranap';
                                $unitNama = $isRanap
                                    ? ($item->nm_bangsal ?: 'Rawat Inap')
                                    : ($item->nm_poli ?: 'Rawat Jalan');
                                $rowClass = !$sudahBuat ? 'row-belum-buat' : ($isRanap ? 'row-ranap' : 'row-ralan');
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="text-center font-weight-bold text-muted">{{ $results->firstItem() + $key }}</td>

                                {{-- STATUS BUAT --}}
                                <td class="text-center">
                                    @if($sudahBuat)
                                        <span class="badge badge-soft-success px-2 py-1 d-inline-block mb-1" style="font-size: 11px;">
                                            <i class="fas fa-check-circle mr-1"></i>Sudah Buat
                                        </span>
                                        @if($hasPernyataan && !empty($item->pernyataan))
                                            @php
                                                $pBadge = match ($item->pernyataan) {
                                                    'Persetujuan' => 'badge-soft-success',
                                                    'Penolakan' => 'badge-soft-danger',
                                                    default => 'badge-soft-warning',
                                                };
                                            @endphp
                                            <div><span class="badge {{ $pBadge }} px-2 py-1">{{ $item->pernyataan }}</span></div>
                                        @endif
                                    @else
                                        <span class="badge badge-danger px-2 py-1 d-inline-block" style="font-size: 11px;">
                                            <i class="fas fa-exclamation-circle mr-1"></i>Belum Buat
                                        </span>
                                    @endif
                                </td>

                                {{-- NO RAWAT & PASIEN --}}
                                <td>
                                    <div class="font-weight-bold text-primary">{{ $item->no_rawat }}</div>
                                    <div class="font-weight-bold text-dark mt-1">{{ $item->nm_pasien }}</div>
                                    <small class="text-muted d-block">RM: <strong>{{ $item->no_rkm_medis }}</strong></small>
                                    <small class="text-muted d-block">Reg: {{ date('d-m-Y', strtotime($item->tgl_registrasi)) }} {{ $item->jam_reg ?? '' }}</small>
                                    <span class="badge badge-soft-secondary px-2 py-1 mt-1 text-truncate" style="max-width: 150px;" title="{{ $item->png_jawab }}">
                                        {{ $item->png_jawab ?: '-' }}
                                    </span>
                                    @if($sudahBuat && $hasPenerima && !empty($item->penerima_informasi))
                                        <small class="text-muted d-block mt-1">Penerima: {{ $item->penerima_informasi }}</small>
                                    @endif
                                </td>

                                {{-- JENIS RAWAT & UNIT --}}
                                <td>
                                    <div class="mb-1">
                                        @if($isRanap)
                                            <span class="badge badge-success px-2 py-1" style="font-size: 11px;">
                                                <i class="fas fa-procedures mr-1"></i>Rawat Inap
                                            </span>
                                        @else
                                            <span class="badge badge-info px-2 py-1" style="font-size: 11px;">
                                                <i class="fas fa-walking mr-1"></i>Rawat Jalan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="font-weight-bold text-dark">{{ $unitNama }}</div>
                                    @if(!empty($item->nm_dokter))
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-user-md mr-1"></i>{{ $item->nm_dokter }}
                                        </small>
                                    @endif
                                    @if($sudahBuat && !empty($item->tgl_pernyataan))
                                        <small class="text-muted d-block">
                                            <i class="far fa-calendar-alt mr-1"></i>Tgl Form: {{ date('d-m-Y', strtotime($item->tgl_pernyataan)) }}
                                        </small>
                                    @endif
                                    @if($sudahBuat && $hasNoPernyataan && !empty($item->no_pernyataan))
                                        <small class="text-muted d-block">No: {{ $item->no_pernyataan }}</small>
                                    @endif
                                </td>

                                {{-- TINDAKAN JNS PERAWATAN --}}
                                <td>
                                    @php
                                        $listTindakan = $tindakanMap[$item->no_rawat] ?? [];
                                    @endphp
                                    @if(!empty($listTindakan))
                                        <div class="tindakan-list-box">
                                            <ul>
                                                @foreach($listTindakan as $nmTind => $qty)
                                                    <li>
                                                        <span class="text-dark">{{ $nmTind }}</span>
                                                        @if($qty > 1)
                                                            <span class="badge badge-soft-primary px-1">x{{ $qty }}</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <span class="text-muted small font-italic">- Tidak ada billing tindakan -</span>
                                    @endif
                                </td>

                                {{-- DIAGNOSA --}}
                                <td class="detail-text-cell">
                                    @if($sudahBuat)
                                        <div class="text-dark">{{ $item->diagnosa ?: '-' }}</div>
                                        <div>{!! $renderKonfirmasi($item->diagnosa_konfirmasi) !!}</div>
                                    @else
                                        <span class="text-danger font-italic small">Belum diisi</span>
                                    @endif
                                </td>

                                {{-- TINDAKAN --}}
                                <td class="detail-text-cell">
                                    @if($sudahBuat)
                                        <div class="text-dark font-weight-bold">{{ $item->tindakan ?: '-' }}</div>
                                        <div>{!! $renderKonfirmasi($item->tindakan_konfirmasi) !!}</div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>

                                {{-- INDIKASI TINDAKAN --}}
                                <td class="detail-text-cell">
                                    @if($sudahBuat)
                                        <div class="text-dark">{{ $item->indikasi_tindakan ?: '-' }}</div>
                                        <div>{!! $renderKonfirmasi($item->indikasi_tindakan_konfirmasi) !!}</div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>

                                {{-- TATA CARA --}}
                                <td class="detail-text-cell">
                                    @if($sudahBuat)
                                        <div class="text-dark">{{ $item->tata_cara ?: '-' }}</div>
                                        <div>{!! $renderKonfirmasi($item->tata_cara_konfirmasi) !!}</div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>

                                {{-- TUJUAN --}}
                                <td class="detail-text-cell">
                                    @if($sudahBuat)
                                        <div class="text-dark">{{ $item->tujuan ?: '-' }}</div>
                                        <div>{!! $renderKonfirmasi($item->tujuan_konfirmasi) !!}</div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-file-signature fa-3x text-muted mb-3 d-block"></i>
                                    <h6 class="font-weight-bold">Data Pasien Tidak Ditemukan</h6>
                                    <p class="small text-muted mb-0">Silakan sesuaikan filter tanggal, status pembuatan, jenis rawat, atau kata kunci pencarian Anda.</p>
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
            alert("Tabel persetujuan/penolakan tindakan berhasil disalin ke clipboard!");
        } catch (err) {
            console.error("Gagal menyalin tabel:", err);
            alert("Gagal menyalin tabel. Silakan gunakan shortcut Ctrl+C.");
        }
    }
</script>
@endpush
