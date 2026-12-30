@extends('layout.layoutDashboard')
@section('title', 'Cek Template Laboratorium per Jenis Perawatan')

@section('konten')
<link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<div class="container-fluid px-3 py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 8px;">
        <div>
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-flask text-primary mr-2"></i> Cek Isi Template Laboratorium per Jenis
            </h4>
            <small class="text-muted">Memeriksa daftar <code>template_laboratorium</code> berdasarkan <code>jns_perawatan_lab</code> &amp; penjamin/asuransi</small>
        </div>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <span class="badge badge-light border px-3 py-2 text-sm shadow-sm">
                <i class="fas fa-list text-info mr-1"></i> Total Baris: <strong>{{ number_format($totalBaris, 0, ',', '.') }}</strong>
            </span>
            <a href="{{ route('lab.cek-template-lab.export-excel', request()->query()) }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                <i class="fas fa-file-excel mr-1"></i> Export Excel (Per Sheet Jenis Bayar)
            </a>
            <button type="button" class="btn btn-success btn-sm font-weight-bold shadow-sm" id="btnCopyTable">
                <i class="fas fa-copy mr-1"></i> Salin Tabel
            </button>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3">
        <div class="card-body py-2 px-3 bg-light">
            <form action="{{ route('lab.cek-template-lab') }}" method="GET" id="formFilter">
                <input type="hidden" name="submitted" value="1">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-2">
                        <label class="text-xs font-weight-bold text-muted mb-1">Penjamin / Asuransi (Multi-Pilih)</label>
                        <select name="kd_pj[]" class="form-control form-control-sm select2-multi" multiple="multiple" data-placeholder="Semua Penjamin / Asuransi...">
                            @foreach($penjabList as $pj)
                                <option value="{{ $pj->kd_pj }}" {{ in_array($pj->kd_pj, $selectedPj) ? 'selected' : '' }}>
                                    {{ $pj->kd_pj }} - {{ $pj->png_jawab }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="text-xs font-weight-bold text-muted mb-1">Cari Kode / Nama Perawatan / Pemeriksaan</label>
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Ketik kata kunci..." value="{{ $cari }}">
                    </div>

                    <div class="col-md-1 mb-2">
                        <label class="text-xs font-weight-bold text-muted mb-1">Kategori</label>
                        <select name="kategori" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="PK" {{ $kategori === 'PK' ? 'selected' : '' }}>PK</option>
                            <option value="PA" {{ $kategori === 'PA' ? 'selected' : '' }}>PA</option>
                            <option value="MB" {{ $kategori === 'MB' ? 'selected' : '' }}>MB</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label class="text-xs font-weight-bold text-muted mb-1">Status Template</label>
                        <select name="status_template" class="form-control form-control-sm">
                            <option value="ada" {{ $statusTemplate === 'ada' ? 'selected' : '' }}>Ada Template</option>
                            <option value="kosong" {{ $statusTemplate === 'kosong' ? 'selected' : '' }}>Belum Ada Template</option>
                            <option value="semua" {{ $statusTemplate === 'semua' ? 'selected' : '' }}>Semua</option>
                        </select>
                    </div>

                    <div class="col-md-1 mb-2">
                        <label class="text-xs font-weight-bold text-muted mb-1">Per Hal</label>
                        <select name="per_page" class="form-control form-control-sm">
                            @foreach([100, 200, 500, 1000] as $pp)
                                <option value="{{ $pp }}" {{ (string)$perPage === (string)$pp ? 'selected' : '' }}>{{ $pp }}</option>
                            @endforeach
                            <option value="all" {{ $perPage === 'all' ? 'selected' : '' }}>Semua</option>
                        </select>
                    </div>

                    <div class="col-md-1 mb-2 d-flex" style="gap: 4px;">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold" title="Filter">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('lab.cek-template-lab') }}" class="btn btn-outline-secondary btn-sm" title="Reset ke 10 Asuransi Default">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 68vh; overflow: auto;">
                <table class="table table-sm table-bordered table-hover mb-0 text-xs" id="tblTemplateLab">
                    <thead class="thead-light" style="position: sticky; top: 0; z-index: 5;">
                        <tr class="text-center">
                            <th style="width: 36px;">No</th>
                            <th>Kode PJ</th>
                            <th>Nama Asuransi</th>
                            <th>Kode Jenis</th>
                            <th>Nama Perawatan Lab</th>
                            <th>Kat</th>
                            <th>Urut</th>
                            <th>ID Tmpl</th>
                            <th>Pemeriksaan (Template)</th>
                            <th>Satuan</th>
                            <th>Rujukan LD</th>
                            <th>Rujukan LA</th>
                            <th>Rujukan PD</th>
                            <th>Rujukan PA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $prevKdJenis = null;
                            $groupNo = 0;
                        @endphp
                        @forelse($rows as $r)
                            @php
                                $isFirst = ($r->kd_jenis_prw !== $prevKdJenis);
                                if ($isFirst) {
                                    $groupNo++;
                                    $prevKdJenis = $r->kd_jenis_prw;
                                }
                            @endphp
                            <tr class="{{ $isFirst ? 'border-top' : '' }}">
                                <td class="text-center text-muted">{{ $isFirst ? $groupNo : '' }}</td>
                                <td class="text-center font-weight-bold">{{ $isFirst ? $r->kd_pj : '' }}</td>
                                <td class="text-nowrap">{{ $isFirst ? ($r->nama_asuransi ?? '-') : '' }}</td>
                                <td class="font-weight-bold text-primary text-nowrap">{{ $isFirst ? $r->kd_jenis_prw : '' }}</td>
                                <td class="font-weight-bold">{{ $isFirst ? $r->nm_perawatan : '' }}</td>
                                <td class="text-center">
                                    @if($isFirst)
                                        <span class="badge badge-info">{{ $r->kategori }}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $r->urut ?? '-' }}</td>
                                <td class="text-center text-muted">{{ $r->id_template ?? '-' }}</td>
                                <td>
                                    @if(!empty($r->Pemeriksaan))
                                        {{ $r->Pemeriksaan }}
                                    @else
                                        <span class="badge badge-danger">Belum ada template</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $r->satuan ?? '-' }}</td>
                                <td>{{ $r->nilai_rujukan_ld ?? '-' }}</td>
                                <td>{{ $r->nilai_rujukan_la ?? '-' }}</td>
                                <td>{{ $r->nilai_rujukan_pd ?? '-' }}</td>
                                <td>{{ $r->nilai_rujukan_pa ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center py-4 text-muted">
                                    Tidak ada data template laboratorium untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($rows->hasPages())
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top bg-light flex-wrap" style="gap: 8px;">
                    <small class="text-muted">
                        Menampilkan <strong>{{ $rows->firstItem() }}</strong> - <strong>{{ $rows->lastItem() }}</strong>
                        dari <strong>{{ number_format($rows->total(), 0, ',', '.') }}</strong> baris
                    </small>
                    <div>{{ $rows->links('pagination::bootstrap-4') }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/plugins/select2/js/select2.full.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2-multi').select2({ theme: 'bootstrap4', width: '100%' });
    }
    document.getElementById('btnCopyTable').addEventListener('click', function() {
        const table = document.getElementById('tblTemplateLab');
        const range = document.createRange();
        range.selectNode(table);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
        document.execCommand('copy');
        sel.removeAllRanges();
        alert('Tabel berhasil disalin ke clipboard! Silakan paste di Excel.');
    });
});
</script>
@endpush
