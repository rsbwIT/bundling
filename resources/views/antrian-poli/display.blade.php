@extends('layout.layoutpendaftaran')
@section('title', 'DISPLAY ANTRIAN POLI - RS BUMI WARAS')
@push('styles')
    @livewireStyles
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background:
                radial-gradient(circle at 12% 18%, rgba(16, 185, 129, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(14, 165, 233, 0.07) 0%, transparent 42%),
                linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
            min-height: 100vh;
            padding-bottom: 52px;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            color: #0f172a;
        }

        /* Clean Minimalist Header */
        .tv-header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            color: #0f172a;
            padding: 14px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 16px;
        }
        .tv-header-left { display: flex; align-items: center; gap: 16px; justify-content: flex-start; }
        .tv-header-center { text-align: center; }
        .tv-header-right { display: flex; align-items: center; gap: 12px; justify-content: flex-end; }
        .tv-logo-box {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tv-title-main {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            line-height: 1.1;
            margin: 0;
            color: #0f172a;
        }
        .tv-title-sub {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .tv-clock-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 8px 18px;
            text-align: right;
            min-width: 196px;
        }
        .tv-clock-time {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.5px;
        }
        .tv-clock-date {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 600;
            margin-top: 3px;
        }
        .tv-bpjs-pill {
            padding-left: 14px;
            border-left: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
        }

        /* Full-viewport stage between header & ticker */
        .tv-stage {
            height: calc(100vh - 148px);
            min-height: 520px;
            display: flex;
            flex-direction: column;
            justify-content: stretch;
            padding: 22px 28px;
        }
        .tv-stage > .container-fluid,
        .tv-stage > .container-fluid > .row {
            height: 100%;
        }
        .poli-card.single-poli .queue-number-val {
            font-size: 11rem;
        }
        .poli-card.single-poli .patient-name {
            font-size: 2.8rem;
        }
        .poli-card.single-poli .doctor-name {
            font-size: 1.45rem;
        }

        /* Minimalist Elevated Card with Refined Top Accent */
        .poli-card {
            background: #ffffff;
            border-radius: 28px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.07);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .poli-card::before {
            content: '';
            display: block;
            height: 5px;
            width: 100%;
            background: linear-gradient(90deg, #10b981 0%, #14b8a6 55%, #0ea5e9 100%);
        }
        .poli-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .poli-icon-pill {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #ecfdf5;
            color: #059669;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .poli-card-header {
            background: #ffffff;
            padding: 22px 30px 16px 30px;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .poli-card-body {
            padding: 28px 30px 32px 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .poli-card-title {
            font-size: 1.65rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.3px;
            color: #0f172a;
        }
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            white-space: nowrap;
            color: #047857;
        }
        .live-badge.standby {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #64748b;
        }
        .live-badge.standby .live-dot {
            background: #94a3b8;
            animation: none;
        }
        @keyframes callHighlight {
            0%, 100% { box-shadow: 0 20px 50px rgba(15, 23, 42, 0.07); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.28), 0 24px 60px rgba(16, 185, 129, 0.18); }
        }
        .poli-card.is-calling {
            animation: callHighlight 1.1s ease-in-out 3;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            animation: pulseDot 2s infinite;
        }
        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55); }
            70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .queue-number-box {
            background: linear-gradient(180deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1.5px solid #bbf7d0;
            border-radius: 30px;
            padding: 22px 72px;
            margin-bottom: 26px;
            min-width: 320px;
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.12), inset 0 2px 0 rgba(255, 255, 255, 0.8);
        }
        .queue-number-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #059669;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .queue-number-val {
            font-size: 8.8rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-variant-numeric: tabular-nums;
            letter-spacing: -3px;
        }
        .patient-name {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.2;
            letter-spacing: -0.4px;
        }
        .doctor-name {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 7px 20px;
            font-size: 1.15rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .jam-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.95rem;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .poli-card-footer {
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 600;
        }

        .empty-queue-box {
            padding: 40px 20px;
            color: #94a3b8;
            text-align: center;
        }
        .empty-queue-icon {
            font-size: 3.5rem;
            color: #cbd5e1;
            margin-bottom: 14px;
        }
        .empty-queue-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }
        .empty-queue-sub {
            font-size: 0.98rem;
            color: #94a3b8;
            font-weight: 500;
        }

        /* Calm Minimalist Running Text Footer */
        .footer-tv {
            background: #0f172a;
            color: #e2e8f0;
            height: 48px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 9999;
            display: flex;
            align-items: center;
        }
        .footer-tv-tag {
            background: #059669;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 0 22px;
            height: 100%;
            display: flex;
            align-items: center;
            white-space: nowrap;
            z-index: 2;
        }
        .footer-tv-track {
            flex: 1;
            overflow: hidden;
            font-size: 1.15rem;
        }
        .footer-tv-track span {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: marquee 55s linear infinite;
            font-weight: 600;
        }
        @keyframes marquee {
            0%   { transform: translateX(0%); }
            100% { transform: translateX(-100%); }
        }
    </style>
@endpush
@section('konten')
    {{-- BROADCAST HEADER --}}
    <div class="tv-header">
        <div class="tv-header-left">
            <div class="tv-logo-box">
                <img src="data:image/png;base64,{{ base64_encode($getSetting->logo) }}"
                    alt="Logo RS" width="64" height="64" style="object-fit: contain;">
            </div>
            <div class="tv-bpjs-pill">
                <img src="/img/bpjs.png" height="34" alt="BPJS Kesehatan" style="object-fit: contain;">
            </div>
        </div>
        <div class="tv-header-center">
            <h1 class="tv-title-main">Antrian Poliklinik</h1>
            <div class="tv-title-sub">{{ $getSetting->nama_instansi ?? 'RS. BUMI WARAS' }}</div>
        </div>
        <div class="tv-header-right">
            <div class="tv-clock-box" wire:ignore>
                <div class="tv-clock-time" id="tvClockTime">--:--:--</div>
                <div class="tv-clock-date" id="tvClockDate">-</div>
            </div>
        </div>
    </div>

    @livewire('antrian-poli.displaypoli')

    {{-- RUNNING TEXT TICKER --}}
    <div class="footer-tv" wire:ignore>
        <div class="footer-tv-tag">INFO RSBW</div>
        <div class="footer-tv-track">
            <span>Selamat datang di Rumah Sakit Bumi Waras | Layanan cepat, nyaman, dan profesional | Terima kasih telah menunggu dengan sabar &nbsp;&bull;&nbsp; <strong>5 JANJI LAYANAN JAMINAN KESEHATAN NASIONAL (JKN):</strong> 1. Tanpa Fotokopi Dokumen (Menerima KTP/KK/KIS/KIS Digital) &bull; 2. Pelayanan Sesuai Jadwal Praktik Dokter &bull; 3. Obat Sesuai Indikasi Medis &amp; Formularium Nasional &bull; 4. Tanpa Biaya Tambahan di Luar Ketentuan &bull; 5. Pelayanan Ramah, Responsif, dan Informatif tanpa diskriminasi &nbsp;&bull;&nbsp; <strong>INFORMASI LAYANAN KURANG JELAS?</strong> Sampaikan kepada kami dengan Scan QR POROS (1 QR Code untuk 3 Akses Layanan: SIPP Informasi &amp; Pengaduan, KESSAN Kesan &amp; Pesan, dan Web Skrining Riwayat Kesehatan) | Suara Anda membantu kami memperbaiki kualitas pelayanan JKN | PANDAWA: 0811 8 165 165 | Care Center: 165 | Mobile JKN</span>
        </div>
    </div>
@endsection
@push('scripts')
    @livewireScripts
    <script>
        (function() {
            const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            function updateTvClock() {
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const ss = String(now.getSeconds()).padStart(2, '0');
                const elTime = document.getElementById('tvClockTime');
                const elDate = document.getElementById('tvClockDate');
                if (elTime) elTime.textContent = hh + ':' + mm + ':' + ss;
                if (elDate) elDate.textContent = hari[now.getDay()] + ', ' + now.getDate() + ' ' + bulan[now.getMonth()] + ' ' + now.getFullYear();
            }
            updateTvClock();
            setInterval(updateTvClock, 1000);
        })();
    </script>
@endpush
