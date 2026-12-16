@extends('layout.layoutDashboard')
@section('title', 'Pelunasan Piutang Obat Belum Lunas')

@section('konten')
<link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<div class="container-fluid px-3 py-3">

    {{-- HEADER & TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 8px;">
        <div>
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-pills text-success mr-2"></i> Pelunasan Piutang Obat Belum Lunas
            </h4>
            <span class="text-muted text-xs">
                Khusus pelunasan piutang obat (tabel <code>piutang</code> &rarr; <code>bayar_piutang</code>, Kontra: <code>{{ $kdRekPiutangObat }}</code>)
            </span>
        </div>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <span class="badge badge-light border px-3 py-2 text-sm shadow-sm">
                <i class="fas fa-database text-info mr-1"></i> Total Belum Lunas: <strong id="lblTotalTampil">{{ number_format($piutangData->total(), 0, ',', '.') }}</strong>
            </span>
            <span class="badge badge-success px-3 py-2 text-sm shadow-sm" id="badgeSelectedCount">
                <i class="fas fa-check-double mr-1"></i> 0 Nota Dipilih
            </span>
        </div>
    </div>

    {{-- STATS SUMMARY WIDGETS --}}
    <div class="row mb-3">
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-0 shadow-sm rounded-lg bg-white h-100" style="border-left: 4px solid #17a2b8 !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-muted text-xs font-weight-bold text-uppercase">Total Piutang Dipilih</div>
                    <div class="h5 font-weight-bold text-info mb-0" id="statTotalPiutangDipilih">Rp 0</div>
                    <small class="text-muted" id="statCountDipilih">0 dari {{ count($piutangData) }} nota</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-0 shadow-sm rounded-lg bg-white h-100" style="border-left: 4px solid #28a745 !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-muted text-xs font-weight-bold text-uppercase">Total Akan Dibayar</div>
                    <div class="h5 font-weight-bold text-success mb-0" id="statTotalAkanDibayar">Rp 0</div>
                    <small class="text-muted">Masuk ke kas / rekening bayar</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-0 shadow-sm rounded-lg bg-white h-100" style="border-left: 4px solid #ffc107 !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-muted text-xs font-weight-bold text-uppercase">Total Diskon Bayar</div>
                    <div class="h5 font-weight-bold text-warning mb-0" id="statTotalDiskon">Rp 0</div>
                    <small class="text-muted">Akun: {{ $setAkun->Diskon_Piutang ?? '-' }}</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-0 shadow-sm rounded-lg bg-white h-100" style="border-left: 4px solid #dc3545 !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-muted text-xs font-weight-bold text-uppercase">Total Tidak Terbayar</div>
                    <div class="h5 font-weight-bold text-danger mb-0" id="statTotalTidakTerbayar">Rp 0</div>
                    <small class="text-muted">Akun: {{ $setAkun->Piutang_Tidak_Terbayar ?? '-' }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER PENCARIAN (COLLAPSIBLE) --}}
    <div class="card border-0 shadow-sm rounded-lg mb-2">
        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center" id="headingFilter" style="cursor: pointer;">
            <div class="d-flex align-items-center">
                <span class="font-weight-bold text-dark"><i class="fas fa-filter text-primary mr-1"></i> Filter Pencarian Piutang Obat</span>
                @if(!empty($no_nota_list) || !empty($cari) || !empty($jns_jual) || !empty($kd_bangsal) || !empty($tgl1))
                    <span class="badge badge-info ml-2 font-weight-normal py-1 px-2">
                        <i class="fas fa-check mr-1"></i> Filter Aktif
                    </span>
                @endif
            </div>
            <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold px-3 py-1 shadow-sm" id="btnToggleCollapseFilter">
                <i class="fas fa-chevron-up mr-1" id="iconFilterCollapse"></i> <span id="textFilterCollapse">Sembunyikan Filter</span>
            </button>
        </div>
        <div id="collapseFilter">
            <div class="card-body py-2 px-3 bg-light border-top">
                <form action="{{ route('keuangan.piutang-obat.belum-lunas') }}" method="GET" id="formFilter">
                    <input type="hidden" name="no_nota_list" id="filterNoNotaList" value="{{ $no_nota_list ?? '' }}">
                    @if(!empty($no_nota_list))
                        <div class="alert alert-info py-2 px-3 text-xs mb-2 d-flex justify-content-between align-items-center shadow-sm">
                            <span><i class="fas fa-filter text-primary mr-1"></i> Memfilter berdasarkan daftar No. Nota khusus. Ditemukan <strong>{{ count($piutangData) }} nota</strong> belum lunas.</span>
                            <button type="button" class="btn btn-xs btn-danger font-weight-bold" id="btnClearNotaFilter">
                                <i class="fas fa-times mr-1"></i> Hapus Filter No. Nota
                            </button>
                        </div>
                    @endif
                    <div class="row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label class="text-xs font-weight-bold text-muted mb-1">Cari No.Nota / RM / Nama / Catatan</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="cari" class="form-control" placeholder="Ketik kata kunci..." value="{{ $cari }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="text-xs font-weight-bold text-muted mb-1">Jenis Jual</label>
                            <select name="jns_jual" class="form-control form-control-sm">
                                <option value="">-- Semua Jenis --</option>
                                @foreach($jnsJualList as $jj)
                                    <option value="{{ $jj }}" {{ $jns_jual == $jj ? 'selected' : '' }}>{{ $jj }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="text-xs font-weight-bold text-muted mb-1">Depo / Bangsal</label>
                            <select name="kd_bangsal" class="form-control form-control-sm">
                                <option value="">-- Semua Depo --</option>
                                @foreach($bangsalList as $b)
                                    <option value="{{ $b->kd_bangsal }}" {{ $kd_bangsal == $b->kd_bangsal ? 'selected' : '' }}>
                                        {{ $b->nm_bangsal }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="text-xs font-weight-bold text-muted mb-1">Tgl Piutang Dari</label>
                            <input type="date" name="tgl1" class="form-control form-control-sm" value="{{ $tgl1 }}">
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="text-xs font-weight-bold text-muted mb-1">Sampai</label>
                            <input type="date" name="tgl2" class="form-control form-control-sm" value="{{ $tgl2 }}">
                        </div>

                        <div class="col-md-1 mb-2 d-flex" style="gap: 4px;">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold" title="Terapkan Filter">
                                <i class="fas fa-filter"></i>
                            </button>
                            <a href="{{ route('keuangan.piutang-obat.belum-lunas') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-1 flex-wrap" style="gap: 8px;">
                        <button type="button" class="btn btn-xs btn-outline-success font-weight-bold" data-toggle="modal" data-target="#modalPasteNota">
                            <i class="fas fa-paste mr-1"></i> Paste Daftar No. Nota Piutang
                        </button>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <span class="text-xs text-muted">Tampil per halaman:</span>
                            <select name="per_page" class="form-control form-control-sm" style="width: 95px; height: 26px; font-size: 11px; padding: 0 6px;" onchange="this.form.submit()">
                                @foreach([100, 200, 500, 1000] as $pp)
                                    <option value="{{ $pp }}" {{ ($per_page ?? 200) == $pp ? 'selected' : '' }}>{{ $pp }}</option>
                                @endforeach
                                <option value="all" {{ ($per_page ?? '') === 'all' ? 'selected' : '' }}>Semua</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- BAR PENGATURAN PELUNASAN --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3">
        <div class="card-body py-2 px-3 bg-white">
            <div class="row align-items-end">
                <div class="col-md-2 mb-2">
                    <label class="text-xs font-weight-bold text-dark mb-1">Tanggal Bayar</label>
                    <input type="date" id="tglBayar" class="form-control form-control-sm font-weight-bold" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="text-xs font-weight-bold text-dark mb-1">Akun Bayar (Kas / Bank)</label>
                    <select id="kdRekBayar" class="form-control form-control-sm select2-bs4">
                        <option value="">-- Pilih Akun Bayar --</option>
                        @foreach($akunBayar as $ab)
                            <option value="{{ $ab->kd_rek }}">{{ $ab->nama_bayar }} ({{ $ab->kd_rek }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="text-xs font-weight-bold text-dark mb-1">Petugas Verifikasi</label>
                    <select id="nipPetugas" class="form-control form-control-sm select2-bs4">
                        <option value="">-- Pilih Petugas --</option>
                        @foreach($petugasList as $ptg)
                            <option value="{{ $ptg->nip }}" {{ $defaultNip == $ptg->nip ? 'selected' : '' }}>
                                {{ $ptg->nama }} ({{ $ptg->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-2 d-flex justify-content-end align-items-center flex-wrap" style="gap: 6px;">
                    <div class="px-2 py-1 rounded border bg-light text-right" style="line-height: 1.15;">
                        <div class="text-muted" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase;">Total Dilunaskan</div>
                        <div class="font-weight-bold text-success" style="font-size: 13px;" id="barTotalDilunaskan">Rp 0</div>
                    </div>
                    <button type="button" class="btn btn-success btn-sm font-weight-bold px-3 shadow-sm" id="btnSimpanBayar">
                        <i class="fas fa-check-circle mr-1"></i> Proses Pelunasan (<span id="btnCountBayar">0</span>)
                    </button>
                    @if($todayBayarCount > 0)
                        <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold" id="btnBatalHariIni"
                            title="Batalkan semua pelunasan piutang obat hari ini">
                            <i class="fas fa-history mr-1"></i> Batal Hari Ini ({{ $todayBayarCount }})
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DATA PIUTANG OBAT BELUM LUNAS --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 62vh; overflow: auto;">
                <table class="table table-sm table-bordered table-hover mb-0 text-xs" id="tblPiutangObat">
                    <thead class="thead-light" style="position: sticky; top: 0; z-index: 5;">
                        <tr class="text-center">
                            <th style="width: 36px;">
                                <input type="checkbox" id="checkAll" title="Pilih Semua">
                            </th>
                            <th style="width: 36px;">No</th>
                            <th>No. Nota Piutang</th>
                            <th>Tgl Piutang</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Jual</th>
                            <th>Depo</th>
                            <th>Catatan</th>
                            <th class="text-right">Piutang</th>
                            <th class="text-right">Sudah Bayar</th>
                            <th class="text-right">Sisa Piutang</th>
                            <th style="width: 125px;">Bayar (Cicilan)</th>
                            <th style="width: 105px;">Diskon</th>
                            <th style="width: 115px;">Tdk Terbayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($piutangData as $row)
                            <tr class="row-piutang"
                                data-nota="{{ $row->nota_piutang }}"
                                data-rm="{{ $row->no_rkm_medis }}"
                                data-sisa="{{ $row->sisa_piutang_aktual }}">
                                <td class="text-center align-middle">
                                    <input type="checkbox" class="chk-item">
                                </td>
                                <td class="text-center align-middle text-muted">{{ $piutangData->firstItem() + $loop->index }}</td>
                                <td class="align-middle font-weight-bold text-primary text-nowrap">{{ $row->nota_piutang }}</td>
                                <td class="text-center align-middle text-nowrap">{{ $row->tgl_piutang }}</td>
                                <td class="text-center align-middle text-nowrap">{{ $row->no_rkm_medis }}</td>
                                <td class="align-middle font-weight-bold">{{ $row->nm_pasien }}</td>
                                <td class="text-center align-middle">
                                    <span class="badge badge-info">{{ $row->jns_jual }}</span>
                                </td>
                                <td class="align-middle text-nowrap">{{ $row->nm_bangsal ?? $row->kd_bangsal }}</td>
                                <td class="align-middle">{{ $row->catatan ?: '-' }}</td>
                                <td class="text-right align-middle text-nowrap">{{ number_format($row->sisapiutang, 0, ',', '.') }}</td>
                                <td class="text-right align-middle text-nowrap text-success">{{ number_format($row->sudah_dibayar, 0, ',', '.') }}</td>
                                <td class="text-right align-middle font-weight-bold text-danger text-nowrap">{{ number_format($row->sisa_piutang_aktual, 0, ',', '.') }}</td>
                                <td class="align-middle p-1">
                                    <input type="number" class="form-control form-control-sm text-right inp-bayar" min="0" step="1" value="0">
                                </td>
                                <td class="align-middle p-1">
                                    <input type="number" class="form-control form-control-sm text-right inp-diskon" min="0" step="1" value="0">
                                </td>
                                <td class="align-middle p-1">
                                    <input type="number" class="form-control form-control-sm text-right inp-tdk-terbayar" min="0" step="1" value="0">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">
                                    <i class="fas fa-check-circle fa-2x text-success mb-2 d-block"></i>
                                    Tidak ada data piutang obat belum lunas untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($piutangData->hasPages())
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top bg-light flex-wrap" style="gap: 8px;">
                    <small class="text-muted">
                        Menampilkan <strong>{{ $piutangData->firstItem() }}</strong> - <strong>{{ $piutangData->lastItem() }}</strong>
                        dari <strong>{{ number_format($piutangData->total(), 0, ',', '.') }}</strong> nota belum lunas
                        (Halaman {{ $piutangData->currentPage() }} dari {{ $piutangData->lastPage() }})
                    </small>
                    <div>
                        {{ $piutangData->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL PASTE DAFTAR NO. NOTA --}}
<div class="modal fade" id="modalPasteNota" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title font-weight-bold"><i class="fas fa-paste text-success mr-1"></i> Paste Daftar No. Nota Piutang</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <textarea id="txtPasteNota" class="form-control form-control-sm" rows="8" placeholder="Paste daftar No. Nota (1 baris 1 nota atau pisahkan dengan koma)...">{{ $no_nota_list ?? '' }}</textarea>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btnApplyPasteNota">Terapkan Filter</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/plugins/select2/js/select2.full.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2-bs4').select2({ theme: 'bootstrap4', width: '100%' });
    }

    // Toggle collapse filter
    $('#headingFilter').on('click', function() {
        $('#collapseFilter').slideToggle(180);
        const isUp = $('#iconFilterCollapse').hasClass('fa-chevron-up');
        $('#iconFilterCollapse').toggleClass('fa-chevron-up fa-chevron-down');
        $('#textFilterCollapse').text(isUp ? 'Tampilkan Filter' : 'Sembunyikan Filter');
    });

    // Paste No. Nota
    $('#btnApplyPasteNota').on('click', function() {
        $('#filterNoNotaList').val($('#txtPasteNota').val());
        $('#formFilter').submit();
    });
    $('#btnClearNotaFilter').on('click', function() {
        $('#filterNoNotaList').val('');
        $('#formFilter').submit();
    });

    function fmtRp(n) {
        return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
    }

    function recalcSummary() {
        let count = 0, sumPiutang = 0, sumBayar = 0, sumDiskon = 0, sumTdk = 0;
        const totalRows = $('.row-piutang').length;

        $('.row-piutang').each(function() {
            const $tr = $(this);
            const checked = $tr.find('.chk-item').is(':checked');
            $tr.toggleClass('table-success', checked);
            if (checked) {
                count++;
                sumPiutang += parseFloat($tr.data('sisa')) || 0;
                sumBayar += parseFloat($tr.find('.inp-bayar').val()) || 0;
                sumDiskon += parseFloat($tr.find('.inp-diskon').val()) || 0;
                sumTdk += parseFloat($tr.find('.inp-tdk-terbayar').val()) || 0;
            }
        });

        $('#badgeSelectedCount').html('<i class="fas fa-check-double mr-1"></i> ' + count + ' Nota Dipilih');
        $('#btnCountBayar').text(count);
        $('#statTotalPiutangDipilih').text(fmtRp(sumPiutang));
        $('#statCountDipilih').text(count + ' dari ' + totalRows + ' nota');
        $('#statTotalAkanDibayar').text(fmtRp(sumBayar));
        $('#statTotalDiskon').text(fmtRp(sumDiskon));
        $('#statTotalTidakTerbayar').text(fmtRp(sumTdk));
        $('#barTotalDilunaskan').text(fmtRp(sumBayar + sumDiskon + sumTdk));
    }

    // Check individual item -> auto-fill bayar = sisa piutang
    $(document).on('change', '.chk-item', function() {
        const $tr = $(this).closest('tr');
        const sisa = parseFloat($tr.data('sisa')) || 0;
        if ($(this).is(':checked')) {
            if ((parseFloat($tr.find('.inp-bayar').val()) || 0) === 0) {
                $tr.find('.inp-bayar').val(Math.round(sisa));
            }
        } else {
            $tr.find('.inp-bayar').val(0);
            $tr.find('.inp-diskon').val(0);
            $tr.find('.inp-tdk-terbayar').val(0);
        }
        recalcSummary();
    });

    // Check all
    $('#checkAll').on('change', function() {
        const checked = $(this).is(':checked');
        $('.chk-item').each(function() {
            $(this).prop('checked', checked).trigger('change');
        });
    });

    // Input change -> auto-check row if > 0
    $(document).on('input', '.inp-bayar, .inp-diskon, .inp-tdk-terbayar', function() {
        const $tr = $(this).closest('tr');
        const total = (parseFloat($tr.find('.inp-bayar').val()) || 0)
            + (parseFloat($tr.find('.inp-diskon').val()) || 0)
            + (parseFloat($tr.find('.inp-tdk-terbayar').val()) || 0);
        $tr.find('.chk-item').prop('checked', total > 0);
        recalcSummary();
    });

    // Simpan Pelunasan
    $('#btnSimpanBayar').on('click', function() {
        const tglBayar = $('#tglBayar').val();
        const kdRek = $('#kdRekBayar').val();
        const nipPetugas = $('#nipPetugas').val();

        if (!tglBayar) { alert('Tanggal bayar wajib diisi.'); return; }
        if (!kdRek) { alert('Silakan pilih Akun Bayar (Kas / Bank) terlebih dahulu.'); return; }

        const items = [];
        $('.row-piutang').each(function() {
            const $tr = $(this);
            if ($tr.find('.chk-item').is(':checked')) {
                items.push({
                    nota_piutang: $tr.data('nota'),
                    no_rkm_medis: String($tr.data('rm')),
                    bayar: parseFloat($tr.find('.inp-bayar').val()) || 0,
                    diskon: parseFloat($tr.find('.inp-diskon').val()) || 0,
                    tidak_terbayar: parseFloat($tr.find('.inp-tdk-terbayar').val()) || 0,
                });
            }
        });

        if (items.length === 0) {
            alert('Silakan centang minimal 1 nota piutang obat untuk dilunasi.');
            return;
        }

        const totalNominal = items.reduce((acc, it) => acc + it.bayar + it.diskon + it.tidak_terbayar, 0);
        if (!confirm('Proses pelunasan untuk ' + items.length + ' nota piutang obat dengan total ' + fmtRp(totalNominal) + '?')) return;

        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: '{{ route("keuangan.piutang-obat.simpan-bayar") }}',
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: JSON.stringify({ tgl_bayar: tglBayar, kd_rek: kdRek, nip_petugas: nipPetugas, items: items }),
            success: function(res) {
                alert(res.message || 'Pelunasan berhasil disimpan.');
                location.reload();
            },
            error: function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menyimpan.';
                alert(msg);
                $btn.prop('disabled', false);
            }
        });
    });

    // Batal Bayar Hari Ini
    $('#btnBatalHariIni').on('click', function() {
        if (!confirm('Batalkan SEMUA transaksi pelunasan piutang obat hari ini ({{ date("Y-m-d") }})?')) return;
        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: '{{ route("keuangan.piutang-obat.batal-bayar") }}',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: { tgl_bayar: '{{ date("Y-m-d") }}' },
            success: function(res) {
                alert(res.message || 'Transaksi hari ini berhasil dibatalkan.');
                location.reload();
            },
            error: function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal membatalkan transaksi.';
                alert(msg);
                $btn.prop('disabled', false);
            }
        });
    });
});
</script>
@endpush
