@extends('layout.layoutDashboard')
@section('title', 'Rekap Pasien Baru per Bulan')

@section('konten')
<div class="container-fluid px-3 py-3">

    {{-- HEADER & FILTER --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
        <div>
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-user-plus text-success mr-2"></i> Rekap Pasien Baru per Bulan
            </h4>
            <small class="text-muted">
                Periode: <strong>{{ date('d-m-Y', strtotime($tgl1)) }}</strong> s/d <strong>{{ date('d-m-Y', strtotime($tgl2)) }}</strong>
                &bull;
                @if($sumber === 'reg_periksa')
                    Sumber: <code>reg_periksa.stts_daftar = 'Baru'</code>
                @else
                    Sumber: Master <code>pasien.tgl_daftar</code>
                @endif
            </small>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
            <form action="{{ route('rm.pasien-baru-tahunan') }}" method="GET" class="d-flex align-items-center flex-wrap m-0" style="gap: 6px;">
                <input type="date" name="tgl1" class="form-control form-control-sm font-weight-bold" value="{{ $tgl1 }}" title="Dari Tanggal">
                <span class="text-muted small">s/d</span>
                <input type="date" name="tgl2" class="form-control form-control-sm font-weight-bold" value="{{ $tgl2 }}" title="Sampai Tanggal">
                <select name="sumber" class="form-control form-control-sm" style="width: 210px;">
                    <option value="pasien" {{ $sumber === 'pasien' ? 'selected' : '' }}>Master Pasien (tgl_daftar)</option>
                    <option value="reg_periksa" {{ $sumber === 'reg_periksa' ? 'selected' : '' }}>Registrasi (stts_daftar = Baru)</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                    <i class="fas fa-search mr-1"></i> Tampilkan
                </button>
            </form>
            <a href="{{ route('rm.pasien-baru-tahunan.export-excel', request()->query()) }}" class="btn btn-success btn-sm font-weight-bold">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
            <button type="button" class="btn btn-outline-success btn-sm font-weight-bold" id="btnCopyTable">
                <i class="fas fa-copy mr-1"></i> Salin Tabel
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm font-weight-bold" onclick="window.print()">
                <i class="fas fa-print mr-1"></i> Cetak
            </button>
        </div>
    </div>

    {{-- 4 SUMMARY CARDS --}}
    <div class="row mb-3">
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #16a34a !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-xs font-weight-bold text-muted text-uppercase">Total Pasien Baru</div>
                    <div class="h4 font-weight-bold text-success mb-0">{{ number_format($grandTotal, 0, ',', '.') }}</div>
                    <small class="text-muted">{{ count($bulanan) }} bulan terpilih</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-xs font-weight-bold text-muted text-uppercase">Rata-Rata / Bulan</div>
                    <div class="h4 font-weight-bold text-primary mb-0">{{ number_format($rataRata, 1, ',', '.') }}</div>
                    <small class="text-muted">Dari bulan yang ada data</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-xs font-weight-bold text-muted text-uppercase">Bulan Tertinggi</div>
                    <div class="h5 font-weight-bold text-warning mb-0">{{ $bulanTertinggi['nama'] }}</div>
                    <small class="text-muted">{{ number_format($bulanTertinggi['total'], 0, ',', '.') }} pasien baru</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #0891b2 !important;">
                <div class="card-body py-2 px-3">
                    <div class="text-xs font-weight-bold text-muted text-uppercase">Laki-Laki / Perempuan</div>
                    <div class="h5 font-weight-bold text-info mb-0">
                        {{ number_format($grandLaki, 0, ',', '.') }} <span class="text-muted">/</span> {{ number_format($grandPerempuan, 0, ',', '.') }}
                    </div>
                    <small class="text-muted">
                        @if($grandTotal > 0)
                            L: {{ round(($grandLaki / $grandTotal) * 100, 1) }}% &bull; P: {{ round(($grandPerempuan / $grandTotal) * 100, 1) }}%
                        @else
                            -
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK + TABEL --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2">
                    <span class="font-weight-bold text-dark"><i class="fas fa-chart-bar text-success mr-1"></i> Grafik Pasien Baru per Bulan</span>
                </div>
                <div class="card-body">
                    <canvas id="chartPasienBaru" height="230"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2">
                    <span class="font-weight-bold text-dark"><i class="fas fa-table text-primary mr-1"></i> Rincian per Bulan</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 62vh; overflow: auto;">
                        <table class="table table-sm table-bordered table-hover mb-0 text-sm" id="tblPasienBaru">
                            <thead class="thead-light" style="position: sticky; top: 0; z-index: 5;">
                                <tr class="text-center">
                                    <th style="width: 45px;">No</th>
                                    <th>Bulan</th>
                                    <th class="text-right">Laki-Laki</th>
                                    <th class="text-right">Perempuan</th>
                                    <th class="text-right text-info">RJ</th>
                                    <th class="text-right text-primary">RI</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-right" style="width: 70px;">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bulanan as $b)
                                    @php
                                        $pct = $grandTotal > 0 ? round(($b['total'] / $grandTotal) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted">{{ $b['no'] }}</td>
                                        <td class="font-weight-bold">{{ $b['nama'] }}</td>
                                        <td class="text-right">{{ number_format($b['laki'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($b['perempuan'], 0, ',', '.') }}</td>
                                        <td class="text-right text-info font-weight-bold">{{ number_format($b['ralan'], 0, ',', '.') }}</td>
                                        <td class="text-right text-primary font-weight-bold">{{ number_format($b['ranap'], 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold text-success">{{ number_format($b['total'], 0, ',', '.') }}</td>
                                        <td class="text-right text-muted">{{ $pct }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-right">TOTAL</td>
                                    <td class="text-right">{{ number_format($grandLaki, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format($grandPerempuan, 0, ',', '.') }}</td>
                                    <td class="text-right text-info">{{ number_format($grandRalan, 0, ',', '.') }}</td>
                                    <td class="text-right text-primary">{{ number_format($grandRanap, 0, ',', '.') }}</td>
                                    <td class="text-right text-success">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                                    <td class="text-right">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="/plugins/chart.js/Chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const labels = @json(array_column($bulanan, 'nama'));
    const totals = @json(array_column($bulanan, 'total'));
    const ctx = document.getElementById('chartPasienBaru');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pasien Baru',
                    data: totals,
                    backgroundColor: 'rgba(22, 163, 74, 0.78)',
                    borderColor: 'rgba(21, 128, 61, 1)',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                legend: { display: false },
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true } }]
                }
            }
        });
    }

    document.getElementById('btnCopyTable').addEventListener('click', function() {
        const table = document.getElementById('tblPasienBaru');
        const range = document.createRange();
        range.selectNode(table);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
        document.execCommand('copy');
        sel.removeAllRanges();
        alert('Tabel rekap pasien baru berhasil disalin! Silakan paste di Excel.');
    });
});
</script>
@endpush
