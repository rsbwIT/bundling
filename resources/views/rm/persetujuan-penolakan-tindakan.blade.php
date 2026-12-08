@extends('layout.layoutDashboard')
@section('title', 'Laporan Persetujuan & Penolakan Tindakan')

@push('styles')
<style>
    .card-laporan {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        background: #ffffff;
        overflow: hidden;
    }
    .card-laporan .card-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 22px;
        color: #0f172a;
    }
    .card-laporan .card-header::after {
        display: none !important;
    }
    .card-laporan .card-header h5 {
        color: #0f172a !important;
        font-size: 1.08rem;
        letter-spacing: -0.01em;
    }
    .card-laporan .card-header p {
        color: #64748b !important;
    }
    .header-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .header-glass-badge {
        background: #e0f2fe;
        color: #0369a1;
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 600;
    }
    .btn-header-copy {
        background: #f0fdf4;
        color: #15803d !important;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 7px 14px;
        font-weight: 600;
        font-size: 12.5px;
        transition: all 0.2s ease;
    }
    .btn-header-copy:hover {
        background: #16a34a;
        color: #ffffff !important;
        border-color: #16a34a;
        transform: translateY(-1px);
    }

    /* Summary Cards */
    .stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        text-decoration: none !important;
        transition: all 0.2s ease;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    }
    .stat-card.active-total { border-color: #3b82f6; background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); box-shadow: 0 6px 16px rgba(59, 130, 246, 0.14); }
    .stat-card.active-sudah { border-color: #16a34a; background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%); box-shadow: 0 6px 16px rgba(22, 163, 74, 0.14); }
    .stat-card.active-belum { border-color: #dc2626; background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%); box-shadow: 0 6px 16px rgba(220, 38, 38, 0.14); }
    .stat-card .stat-title {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-card .stat-value {
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
        margin: 2px 0;
    }
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    /* Table Styling */
    .table-wrap-modern {
        max-height: 68vh;
        overflow: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .table-laporan {
        margin-bottom: 0;
    }
    .table-laporan thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        border-bottom: 2px solid #cbd5e1;
        vertical-align: middle;
        padding: 11px 9px;
        white-space: nowrap;
    }
    .table-laporan tbody td {
        font-size: 12px;
        vertical-align: top;
        padding: 10px 9px;
        border-color: #e2e8f0;
        color: #334155;
    }
    .table-laporan tbody tr {
        transition: background-color 0.12s ease;
    }
    .table-laporan tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-laporan tbody tr.row-ranap td:first-child {
        border-left: 4px solid #16a34a;
    }
    .table-laporan tbody tr.row-ralan td:first-child {
        border-left: 4px solid #0284c7;
    }
    .table-laporan tbody tr.row-belum-buat {
        background-color: #fff5f5;
    }
    .table-laporan tbody tr.row-belum-buat:hover {
        background-color: #fee2e2;
    }
    .table-laporan tbody tr.row-belum-buat td:first-child {
        border-left: 4px solid #dc2626;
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
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px 10px 18px;
    }
    .filter-label {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        margin-bottom: 5px;
        white-space: nowrap;
        display: block;
    }
    .form-filter-control {
        height: 36px !important;
        font-size: 12.5px;
        border-radius: 9px !important;
        border-color: #cbd5e1;
        transition: all 0.15s ease;
    }
    .form-filter-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .input-group-sm .input-group-text {
        border-radius: 9px 0 0 9px;
        border-color: #cbd5e1;
    }
    .input-group-sm .form-filter-control {
        border-radius: 0 9px 9px 0 !important;
    }
    .btn-filter-action {
        height: 36px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 12.5px;
        border-radius: 9px !important;
    }
    .btn-filter-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff;
    }
    .btn-filter-primary:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-1px);
    }
    .pill-switch {
        display: flex;
        align-items: center;
        background: #e2e8f0;
        border-radius: 999px;
        padding: 3px;
        height: 36px;
        gap: 2px;
    }
    .pill-switch label {
        flex: 1;
        margin: 0;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.18s ease;
        user-select: none;
        white-space: nowrap;
        padding: 0 10px;
    }
    .pill-switch label:hover {
        color: #0f172a;
    }
    .pill-switch label.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15);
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
        <div class="card-body">
            {{-- 3 KARTU RINGKASAN (CLICKABLE FILTER) --}}
            @php
                $modeLabel = $currentStatusLanjut === 'Ranap' ? 'Rawat Inap' : 'Rawat Jalan';
            @endphp
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <a href="{{ url('/persetujuan-penolakan-tindakan') . '?' . http_build_query($paramsNoBuat) }}"
                        class="stat-card {{ empty($currentStatusBuat) ? 'active-total' : '' }}">
                        <div>
                            <div class="stat-title">Total Pasien ({{ $modeLabel }})</div>
                            <div class="stat-value text-primary">{{ number_format($totalScope, 0, ',', '.') }}</div>
                            <small class="text-muted">Klik tampilkan semua {{ strtolower($modeLabel) }}</small>
                        </div>
                        <div class="stat-icon badge-soft-primary">
                            <i class="fas {{ $currentStatusLanjut === 'Ranap' ? 'fa-procedures' : 'fa-walking' }}"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-2">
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
                <div class="col-md-4 mb-2">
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
                        <div class="pill-switch" role="group" aria-label="Jenis Perawatan">
                            <input type="radio" class="d-none" name="status_lanjut" id="status_lanjut_ralan" value="Ralan"
                                {{ $currentStatusLanjut === 'Ralan' ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="{{ $currentStatusLanjut === 'Ralan' ? 'active text-info' : '' }}" for="status_lanjut_ralan">
                                <i class="fas fa-walking mr-1"></i>Rawat Jalan
                            </label>

                            <input type="radio" class="d-none" name="status_lanjut" id="status_lanjut_ranap" value="Ranap"
                                {{ $currentStatusLanjut === 'Ranap' ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="{{ $currentStatusLanjut === 'Ranap' ? 'active text-success' : '' }}" for="status_lanjut_ranap">
                                <i class="fas fa-procedures mr-1"></i>Rawat Inap
                            </label>
                        </div>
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

                    @if($currentStatusLanjut === 'Ranap')
                        @php $curJenisTglPpt = $jenisTanggal ?? 'tgl_masuk'; @endphp
                        <div class="col-lg-3 col-md-6 mb-2">
                            <label class="filter-label">Filter Tanggal Berdasarkan</label>
                            <div class="pill-switch" role="group" aria-label="Filter Tanggal">
                                <input type="radio" class="d-none" name="jenis_tanggal" id="ppt_tgl_masuk" value="tgl_masuk"
                                    {{ $curJenisTglPpt === 'tgl_masuk' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="{{ $curJenisTglPpt === 'tgl_masuk' ? 'active text-success' : '' }}" for="ppt_tgl_masuk">
                                    <i class="fas fa-sign-in-alt mr-1"></i>Tgl Masuk
                                </label>

                                <input type="radio" class="d-none" name="jenis_tanggal" id="ppt_tgl_pulang" value="tgl_pulang"
                                    {{ $curJenisTglPpt === 'tgl_pulang' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="{{ $curJenisTglPpt === 'tgl_pulang' ? 'active text-danger' : '' }}" for="ppt_tgl_pulang">
                                    <i class="fas fa-sign-out-alt mr-1"></i>Tgl Pulang
                                </label>
                            </div>
                        </div>
                    @endif

                    @php
                        $pptLabelTgl = $currentStatusLanjut === 'Ranap'
                            ? (($jenisTanggal ?? 'tgl_masuk') === 'tgl_pulang' ? 'Tgl Pulang' : 'Tgl Masuk')
                            : 'Tgl Registrasi';
                    @endphp
                    <div class="col-lg-2 col-md-6 mb-2">
                        <label class="filter-label">{{ $pptLabelTgl }} Mulai</label>
                        <input type="date" name="tgl1" class="form-control form-filter-control"
                            value="{{ request('tgl1', $tgl1) }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label class="filter-label">{{ $pptLabelTgl }} Sampai</label>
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
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <span class="small text-muted">
                        Periode: <strong>{{ date('d-m-Y', strtotime($tgl1)) }}</strong> s.d <strong>{{ date('d-m-Y', strtotime($tgl2)) }}</strong>
                    </span>
                    <button type="button" class="btn btn-sm btn-header-copy" id="copyButton">
                        <i class="fas fa-copy mr-1"></i> Salin Tabel
                    </button>
                </div>
            </div>

            {{-- TABEL DATA --}}
            <div class="table-responsive table-wrap-modern">
                <table class="table table-bordered table-hover table-laporan" id="tableToCopy">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th style="width: 115px;">Status Buat</th>
                            <th style="width: 170px;">No. Rawat &amp; Pasien</th>
                            <th style="width: 170px;">Jenis Rawat &amp; Unit</th>
                            @if($currentStatusLanjut === 'Ranap')
                                <th style="width: 100px;">Tgl Masuk</th>
                                <th style="width: 110px;">Tgl Pulang</th>
                            @endif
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

                                @if($currentStatusLanjut === 'Ranap')
                                    @php
                                        $kiInfo = $kamarInapMap[$item->no_rawat] ?? null;
                                    @endphp
                                    <td class="text-center text-nowrap">
                                        {{ !empty($kiInfo['tgl_masuk']) ? date('d-m-Y', strtotime($kiInfo['tgl_masuk'])) : '-' }}
                                    </td>
                                    <td class="text-center text-nowrap">
                                        @if(!empty($kiInfo['tgl_keluar']))
                                            {{ date('d-m-Y', strtotime($kiInfo['tgl_keluar'])) }}
                                        @elseif(!empty($kiInfo['masih_dirawat']))
                                            <span class="badge badge-soft-warning px-2 py-1">Masih Dirawat</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endif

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
                                <td colspan="{{ $currentStatusLanjut === 'Ranap' ? 12 : 10 }}" class="text-center py-5 text-muted">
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
