@extends('layout.layoutDashboard')
@section('title', 'Laporan Operasi')

@push('styles')
<style>
    /* Styling Card & Header */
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
        background: #fee2e2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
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
    .table-laporan tbody tr.row-belum-isi {
        background-color: #fff5f5;
    }
    .table-laporan tbody tr.row-belum-isi:hover {
        background-color: #fee2e2;
    }
    .table-laporan tbody tr.row-belum-isi td:first-child {
        border-left: 4px solid #dc2626;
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
        border-radius: 8px;
        padding: 8px 10px;
        color: #1e293b;
        max-height: 220px;
        overflow-y: auto;
    }
    .box-laporan-belum {
        min-width: 240px;
        background-color: #fef2f2;
        border: 1px dashed #fca5a5;
        border-radius: 8px;
        padding: 10px 12px;
        color: #991b1b;
        font-size: 12px;
    }
    /* Circular OK Status Badges + Progress Bar */
    .cell-ok-status {
        text-align: center;
        vertical-align: middle !important;
        padding: 6px 4px !important;
    }
    .ok-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
        transition: transform 0.15s ease;
    }
    .ok-dot:hover {
        transform: scale(1.18);
    }
    .ok-dot.done {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
        box-shadow: 0 2px 5px rgba(22, 163, 74, 0.16);
    }
    .ok-dot.missing {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fecaca;
    }
    .ok-progress-wrap {
        min-width: 76px;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .ok-progress-wrap:hover {
        background-color: #eff6ff !important;
    }
    .ok-ring-svg {
        width: 34px;
        height: 34px;
        transform: rotate(-90deg);
    }
    .ok-ring-bg {
        fill: none;
        stroke: #e2e8f0;
        stroke-width: 3.5;
    }
    .ok-ring-val {
        fill: none;
        stroke-width: 3.5;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.35s ease;
    }
    .ok-ring-container {
        position: relative;
        width: 34px;
        height: 34px;
        margin: 0 auto 2px auto;
    }
    .ok-ring-text {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        font-weight: 800;
        color: #1e293b;
    }
    /* Quick client-side filter chips */
    .quick-chip-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .quick-chip {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .quick-chip:hover {
        border-color: #94a3b8;
        color: #0f172a;
    }
    .quick-chip.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
    }
    /* Sleek custom scrollbar */
    .table-wrap-modern::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    .table-wrap-modern::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .table-wrap-modern::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .table-wrap-modern::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    /* Phase Header Colors */
    .th-phase-pre { background: #dbeafe !important; color: #1e40af !important; }
    .th-phase-intra { background: #ede9fe !important; color: #5b21b6 !important; }
    .th-phase-pasca { background: #ccfbf1 !important; color: #115e59 !important; }
    .table-laporan thead tr:nth-child(2) th {
        top: 38px;
        font-size: 10px;
        padding: 6px 6px;
    }
    /* Sticky Patient Column on Horizontal Scroll */
    .table-laporan th.sticky-col-pasien,
    .table-laporan td.sticky-col-pasien {
        position: sticky;
        left: 0;
        z-index: 4;
        background: #ffffff;
        box-shadow: 3px 0 8px rgba(15, 23, 42, 0.06);
    }
    .table-laporan thead th.sticky-col-pasien {
        z-index: 8;
        background: #f1f5f9;
    }
    .table-laporan tbody tr.row-belum-isi td.sticky-col-pasien {
        background: #fff5f5;
    }
    .table-laporan tbody tr:hover td.sticky-col-pasien {
        background: #f8fafc;
    }
    .table-laporan tbody tr.row-belum-isi:hover td.sticky-col-pasien {
        background: #fee2e2;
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
<div class="container-fluid px-3 py-2">
    <div class="card card-laporan mb-3">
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
                        @php
                            $currentStatusLanjut = request('status_lanjut', $statusLanjut);
                        @endphp
                        <div class="pill-switch" role="group" aria-label="Status Perawatan">
                            <input type="radio" class="d-none" name="status_lanjut" id="op_status_ranap" value="Ranap"
                                {{ $currentStatusLanjut === 'Ranap' ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="{{ $currentStatusLanjut === 'Ranap' ? 'active text-success' : '' }}" for="op_status_ranap">
                                <i class="fas fa-procedures mr-1"></i>Rawat Inap
                            </label>

                            <input type="radio" class="d-none" name="status_lanjut" id="op_status_ralan" value="Ralan"
                                {{ $currentStatusLanjut === 'Ralan' ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="{{ $currentStatusLanjut === 'Ralan' ? 'active text-info' : '' }}" for="op_status_ralan">
                                <i class="fas fa-walking mr-1"></i>Rawat Jalan
                            </label>
                        </div>
                    </div>

                    @if($currentStatusLanjut === 'Ranap')
                        @php $curJenisTgl = $jenisTanggal ?? 'tgl_booking'; @endphp
                        <div class="col-lg-3 col-md-6 mb-2">
                            <label class="filter-label">Filter Tanggal Berdasarkan</label>
                            <div class="pill-switch" role="group" aria-label="Filter Tanggal">
                                <input type="radio" class="d-none" name="jenis_tanggal" id="op_tgl_booking" value="tgl_booking"
                                    {{ $curJenisTgl === 'tgl_booking' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="{{ $curJenisTgl === 'tgl_booking' ? 'active text-primary' : '' }}" for="op_tgl_booking">
                                    Booking
                                </label>

                                <input type="radio" class="d-none" name="jenis_tanggal" id="op_tgl_masuk" value="tgl_masuk"
                                    {{ $curJenisTgl === 'tgl_masuk' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="{{ $curJenisTgl === 'tgl_masuk' ? 'active text-success' : '' }}" for="op_tgl_masuk">
                                    Tgl Masuk
                                </label>

                                <input type="radio" class="d-none" name="jenis_tanggal" id="op_tgl_pulang" value="tgl_pulang"
                                    {{ $curJenisTgl === 'tgl_pulang' ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="{{ $curJenisTgl === 'tgl_pulang' ? 'active text-danger' : '' }}" for="op_tgl_pulang">
                                    Tgl Pulang
                                </label>
                            </div>
                        </div>
                    @endif

                    @php
                        $labelTgl = match ($jenisTanggal ?? 'tgl_booking') {
                            'tgl_masuk' => 'Tgl Masuk',
                            'tgl_pulang' => 'Tgl Pulang',
                            default => 'Tgl Booking',
                        };
                    @endphp
                    <div class="{{ $currentStatusLanjut === 'Ranap' ? 'col-lg-2' : 'col-lg-3' }} col-md-6 mb-2">
                        <label class="filter-label">{{ $labelTgl }} Mulai</label>
                        <input type="date" name="tgl1" class="form-control form-filter-control"
                            value="{{ request('tgl1', $tgl1) }}">
                    </div>

                    <div class="{{ $currentStatusLanjut === 'Ranap' ? 'col-lg-2' : 'col-lg-3' }} col-md-6 mb-2">
                        <label class="filter-label">{{ $labelTgl }} Sampai</label>
                        <input type="date" name="tgl2" class="form-control form-filter-control"
                            value="{{ request('tgl2', $tgl2) }}">
                    </div>

                    <div class="{{ $currentStatusLanjut === 'Ranap' ? 'col-lg-2' : 'col-lg-3' }} col-md-6 mb-2">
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

            {{-- TOOLBAR INFO DATA + QUICK FILTER KELENGKAPAN --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 10px;">
                <div class="quick-chip-bar">
                    <span class="small text-muted mr-1">
                        <strong>{{ $results->firstItem() ?? 0 }}–{{ $results->lastItem() ?? 0 }}</strong> / {{ number_format($results->total(), 0, ',', '.') }}
                    </span>
                    <button type="button" class="quick-chip active" data-ok-filter="all">Semua</button>
                    <button type="button" class="quick-chip" data-ok-filter="full">
                        <i class="fas fa-check-circle text-success mr-1"></i>Lengkap 100%
                    </button>
                    <button type="button" class="quick-chip" data-ok-filter="partial">
                        <i class="fas fa-adjust text-warning mr-1"></i>Sebagian
                    </button>
                    <button type="button" class="quick-chip" data-ok-filter="empty">
                        <i class="fas fa-times-circle text-danger mr-1"></i>Belum Ada (0/14)
                    </button>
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

            {{-- TABEL LAPORAN OPERASI --}}
            <div class="table-responsive table-wrap-modern">
                <table class="table table-bordered table-hover table-laporan" id="tableToCopy">
                    @php
                        $phaseGroups = [
                            'pre' => [
                                'label' => 'Pre-Operasi',
                                'class' => 'th-phase-pre',
                                'keys'  => ['penilaian_pre_induksi', 'checklist_pre_operasi', 'penilaian_pre_operasi', 'penilaian_pre_anestesi', 'checklist_kesiapan_anestesi'],
                            ],
                            'intra' => [
                                'label' => 'Intra-Operasi',
                                'class' => 'th-phase-intra',
                                'keys'  => ['signin_sebelum_anestesi', 'timeout_sebelum_insisi', 'signout_sebelum_menutup_luka', 'catatan_anestesi_sedasi', 'catatan_observasi_ruang_ok'],
                            ],
                            'pasca' => [
                                'label' => 'Pasca-Operasi',
                                'class' => 'th-phase-pasca',
                                'keys'  => ['skor_aldrette_pasca_anestesi', 'skor_steward_pasca_anestesi', 'skor_bromage_pasca_anestesi', 'catatan_pengkajian_paska_operasi'],
                            ],
                        ];
                        $orderedOkKeys = array_merge($phaseGroups['pre']['keys'], $phaseGroups['intra']['keys'], $phaseGroups['pasca']['keys']);
                    @endphp
                    <thead>
                        <tr class="text-center">
                            <th rowspan="2" style="width: 40px;">No</th>
                            <th rowspan="2" style="width: 120px;">Status Template</th>
                            <th rowspan="2" class="sticky-col-pasien" style="width: 165px;">No. Rawat &amp; Pasien</th>
                            <th rowspan="2" style="width: 100px;">Tgl Masuk</th>
                            <th rowspan="2" style="width: 110px;">Tgl Pulang</th>
                            <th rowspan="2" style="width: 78px;">Skor OK</th>
                            <th colspan="{{ count($phaseGroups['pre']['keys']) }}" class="{{ $phaseGroups['pre']['class'] }}">Pre-Operasi (5)</th>
                            <th colspan="{{ count($phaseGroups['intra']['keys']) }}" class="{{ $phaseGroups['intra']['class'] }}">Intra-Operasi (5)</th>
                            <th colspan="{{ count($phaseGroups['pasca']['keys']) }}" class="{{ $phaseGroups['pasca']['class'] }}">Pasca-Operasi (4)</th>
                            <th rowspan="2" style="width: 190px;">Booking Operasi</th>
                            <th rowspan="2" style="width: 150px;">Dokter Operator</th>
                            <th rowspan="2" style="width: 170px;">Waktu &amp; Diagnosa</th>
                            <th rowspan="2" style="min-width: 320px;">Laporan Operasi (Template)</th>
                        </tr>
                        <tr class="text-center">
                            @foreach($phaseGroups as $pg)
                                @foreach($pg['keys'] as $fKey)
                                    @php $fMeta = $berkasOkList[$fKey] ?? ['short' => $fKey, 'label' => $fKey]; @endphp
                                    <th class="{{ $pg['class'] }}" title="{{ $fMeta['label'] }}" style="min-width: 68px;">{{ $fMeta['short'] }}</th>
                                @endforeach
                            @endforeach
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
                                $okStatusRow = $kelengkapanOkMap[$item->no_rawat] ?? [];
                                $okCountRow = count($okStatusRow);
                                $okTotalRow = count($orderedOkKeys);
                                $okTier = $okCountRow >= $okTotalRow && $okTotalRow > 0
                                    ? 'full'
                                    : ($okCountRow > 0 ? 'partial' : 'empty');
                            @endphp
                            <tr class="op-data-row {{ !$isFilled ? 'row-belum-isi' : '' }}" data-ok-tier="{{ $okTier }}">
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
                                <td class="sticky-col-pasien">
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

                                {{-- TGL MASUK & TGL PULANG (RANAP) --}}
                                @php
                                    $kiInfo = $kamarInapMap[$item->no_rawat] ?? null;
                                @endphp
                                <td class="text-center text-nowrap">
                                    @if($item->status_lanjut === 'Ranap' && !empty($kiInfo['tgl_masuk']))
                                        {{ date('d-m-Y', strtotime($kiInfo['tgl_masuk'])) }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    @if($item->status_lanjut === 'Ranap')
                                        @if(!empty($kiInfo['tgl_keluar']))
                                            {{ date('d-m-Y', strtotime($kiInfo['tgl_keluar'])) }}
                                        @elseif(!empty($kiInfo['masih_dirawat']))
                                            <span class="badge badge-soft-warning px-2 py-1">Masih Dirawat</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- 14 KOLOM KELENGKAPAN BERKAS OK --}}
                                @php
                                    $okStatus = $okStatusRow;
                                    $totalForms = $okTotalRow;
                                    $filledForms = $okCountRow;
                                    $pct = $totalForms > 0 ? round(($filledForms / $totalForms) * 100) : 0;
                                    $barColor = $pct >= 100 ? '#16a34a' : ($pct >= 50 ? '#f59e0b' : '#ef4444');
                                    $txtColor = $pct >= 100 ? 'text-success' : ($pct >= 50 ? 'text-warning' : 'text-danger');
                                    $circumference = 87.96; // 2 * pi * 14
                                    $dashOffset = round($circumference * (1 - ($pct / 100)), 2);
                                @endphp
                                <td class="text-center align-middle ok-progress-wrap btn-inspect-ok"
                                    title="Klik untuk melihat detail 14 berkas OK"
                                    data-norawat="{{ $item->no_rawat }}"
                                    data-pasien="{{ $item->nm_pasien }}"
                                    data-dokter="{{ $item->nm_dokter ?? '-' }}"
                                    data-pct="{{ $pct }}"
                                    data-filled="{{ $filledForms }}"
                                    data-total="{{ $totalForms }}"
                                    data-status='@json($okStatus)'>
                                    <div class="ok-ring-container">
                                        <svg class="ok-ring-svg" viewBox="0 0 36 36">
                                            <circle class="ok-ring-bg" cx="18" cy="18" r="14"></circle>
                                            <circle class="ok-ring-val" cx="18" cy="18" r="14"
                                                stroke="{{ $barColor }}"
                                                stroke-dasharray="{{ $circumference }}"
                                                stroke-dashoffset="{{ $dashOffset }}"></circle>
                                        </svg>
                                        <div class="ok-ring-text">{{ $pct }}%</div>
                                    </div>
                                    <div class="font-weight-bold {{ $txtColor }}" style="font-size: 10.5px;">
                                        {{ $filledForms }}/{{ $totalForms }}
                                    </div>
                                </td>
                                @foreach($orderedOkKeys as $fKey)
                                    @php
                                        $fMeta = $berkasOkList[$fKey] ?? ['label' => $fKey];
                                        $ada = !empty($okStatus[$fKey]);
                                    @endphp
                                    <td class="cell-ok-status">
                                        <span class="ok-dot {{ $ada ? 'done' : 'missing' }}"
                                            title="{{ $fMeta['label'] }}: {{ $ada ? 'Terisi' : 'Belum Terisi' }}">
                                            {{ $ada ? 'Terisi' : 'Belum Terisi' }}
                                        </span>
                                    </td>
                                @endforeach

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
                                <td colspan="{{ 10 + count($berkasOkList ?? []) }}" class="text-center py-5 text-muted">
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

{{-- MODAL DETAIL KELENGKAPAN 14 BERKAS OK --}}
<div class="modal fade" id="modalDetailOk" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-light border-bottom py-3 px-4">
                <div>
                    <h6 class="modal-title font-weight-bold text-dark mb-0" id="detailOkTitle">Detail Kelengkapan Berkas OK</h6>
                    <small class="text-muted" id="detailOkSub">-</small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" id="detailOkBody"></div>
            <div class="modal-footer bg-light py-2 px-4">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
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

        // Quick client-side filter chips (Semua / Lengkap 100% / Sebagian / Belum Ada)
        document.querySelectorAll('.quick-chip').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.quick-chip').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                var mode = this.getAttribute('data-ok-filter');
                document.querySelectorAll('.op-data-row').forEach(function(tr) {
                    var tier = tr.getAttribute('data-ok-tier');
                    tr.style.display = (mode === 'all' || tier === mode) ? '' : 'none';
                });
            });
        });

        // Click Skor OK ring -> Modal Detail 14 Berkas OK
        var phaseConfig = @json($phaseGroups);
        var berkasMeta = @json($berkasOkList);
        $(document).on('click', '.btn-inspect-ok', function() {
            var noRawat = $(this).data('norawat');
            var pasien = $(this).data('pasien');
            var dokter = $(this).data('dokter');
            var filled = $(this).data('filled');
            var total = $(this).data('total');
            var pct = $(this).data('pct');
            var statusObj = $(this).data('status') || {};

            $('#detailOkTitle').text(pasien + ' (' + noRawat + ')');
            $('#detailOkSub').text('Operator: ' + dokter + '  •  Kelengkapan: ' + filled + '/' + total + ' (' + pct + '%)');

            var html = '<div class="row">';
            Object.keys(phaseConfig).forEach(function(pk) {
                var pg = phaseConfig[pk];
                html += '<div class="col-md-4 mb-3"><div class="border rounded p-2 h-100">';
                html += '<div class="font-weight-bold small mb-2 pb-1 border-bottom">' + pg.label + '</div>';
                pg.keys.forEach(function(fk) {
                    var meta = berkasMeta[fk] || { label: fk };
                    var ada = !!statusObj[fk];
                    html += '<div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="font-size: 11.5px;">';
                    html += '<span class="pr-2">' + meta.label + '</span>';
                    html += ada
                        ? '<span class="badge badge-soft-success px-2 py-1">Lengkap</span>'
                        : '<span class="badge badge-soft-danger px-2 py-1">Belum</span>';
                    html += '</div>';
                });
                html += '</div></div>';
            });
            html += '</div>';

            $('#detailOkBody').html(html);
            $('#modalDetailOk').modal('show');
        });
    });

    function copyTableToClipboard(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return;

        // Clone tabel supaya hasil paste ke Excel bersih (tanpa SVG, tanpa baris tersembunyi, ceklis hijau/merah jelas)
        const clone = table.cloneNode(true);
        clone.querySelectorAll('tbody tr').forEach(function(tr) {
            if (tr.style.display === 'none') {
                tr.remove();
            }
        });
        clone.querySelectorAll('svg').forEach(function(svg) {
            svg.remove();
        });
        clone.querySelectorAll('.ok-dot.done').forEach(function(el) {
            el.setAttribute('style', 'color:#15803d; font-weight:bold;');
            el.textContent = 'Terisi';
        });
        clone.querySelectorAll('.ok-dot.missing').forEach(function(el) {
            el.setAttribute('style', 'color:#dc2626; font-weight:bold;');
            el.textContent = 'Belum Terisi';
        });

        const tempWrap = document.createElement('div');
        tempWrap.style.position = 'fixed';
        tempWrap.style.left = '-99999px';
        tempWrap.style.top = '0';
        tempWrap.appendChild(clone);
        document.body.appendChild(tempWrap);

        const range = document.createRange();
        range.selectNode(clone);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
        try {
            document.execCommand("copy");
            window.getSelection().removeAllRanges();
            document.body.removeChild(tempWrap);
            alert("Tabel laporan operasi berhasil disalin ke clipboard!");
        } catch (err) {
            document.body.removeChild(tempWrap);
            console.error("Gagal menyalin tabel:", err);
            alert("Gagal menyalin tabel. Silakan gunakan shortcut Ctrl+C.");
        }
    }
</script>
@endpush
