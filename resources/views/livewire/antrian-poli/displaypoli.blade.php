<div class="tv-stage">
    <div class="container-fluid px-2">
        <div class="row justify-content-center align-items-stretch" wire:poll.1000ms>
            @php
                $totalPoli = count($getPoli ?? []);
                $colClass = $totalPoli === 1 ? 'col-12' : ($totalPoli === 3 ? 'col-lg-4 col-md-6' : 'col-md-6');
            @endphp
            @foreach ($getPoli as $item)
                <div class="{{ $colClass }} pb-2 d-flex">
                    <div class="poli-card w-100 h-100 {{ $totalPoli === 1 ? 'single-poli' : '' }}">
                        @php $activePasien = $item->getPasien->first(); @endphp
                        <div class="poli-card-header">
                            <div class="poli-title-wrap">
                                <span class="poli-icon-pill"><i class="fas fa-stethoscope"></i></span>
                                <div>
                                    <h2 class="poli-card-title">{{ $item->nama_ruang_poli }}</h2>
                                    @if(!empty($activePasien->nm_poli))
                                        <div style="font-size: 0.92rem; font-weight: 700; color: #059669; margin-top: 1px;">
                                            {{ $activePasien->nm_poli }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if (!$item->getPasien->isEmpty())
                                <span class="live-badge">
                                    <span class="live-dot"></span> Sedang Dilayani
                                </span>
                            @else
                                <span class="live-badge standby">
                                    <span class="live-dot"></span> Standby
                                </span>
                            @endif
                        </div>

                        <div class="poli-card-body">
                            @if ($item->getPasien->isEmpty())
                                <div class="empty-queue-box">
                                    <div class="empty-queue-icon">
                                        <i class="fas fa-user-clock"></i>
                                    </div>
                                    <div class="empty-queue-title">Belum Ada Antrian Dipanggil</div>
                                    <div class="empty-queue-sub">Silakan menunggu panggilan sesuai nomor antrian Anda</div>
                                </div>
                            @else
                                @foreach ($item->getPasien as $pasien)
                                    <div class="queue-number-box">
                                        <div class="queue-number-label">Nomor Antrian</div>
                                        <div class="queue-number-val">{{ $pasien->no_reg }}</div>
                                    </div>
                                    <div class="patient-name">{{ $pasien->nm_pasien }}</div>
                                    <div class="doctor-name mb-0">
                                        <i class="fas fa-user-md text-success mr-1"></i> {{ $pasien->nama_dokter }}
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        @if (!$item->getPasien->isEmpty())
                            @php $firstPasien = $item->getPasien->first(); @endphp
                            <div class="poli-card-footer">
                                <span class="jam-badge">
                                    <i class="far fa-clock text-success"></i> Jam Mulai: {{ date('H:i', strtotime($firstPasien->jam_mulai)) }} WIB
                                </span>
                                <span><i class="fas fa-door-open text-success mr-1"></i> Silakan menuju ruang periksa</span>
                            </div>
                        @else
                            <div class="poli-card-footer">
                                <span class="jam-badge text-muted">
                                    <i class="far fa-clock"></i> Menunggu Antrian
                                </span>
                                <span>Harap menunggu panggilan</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const kdRuangPoli = urlParams.get('kd_display');
        const pusherKey = @json($pusher_key);

        // Unlock Chrome speechSynthesis on first click anywhere on the display
        document.addEventListener('click', function unlockSpeech() {
            if ('speechSynthesis' in window) {
                var u = new SpeechSynthesisUtterance('');
                u.volume = 0;
                window.speechSynthesis.speak(u);
            }
            document.removeEventListener('click', unlockSpeech);
        }, { once: true });

        var pusher = new Pusher(pusherKey, {
            cluster: 'ap1'
        });
        var channel = pusher.subscribe('messages' + kdRuangPoli);
        channel.bind('message', function(data) {
            console.log(data['message']['no_reg']);
            document.querySelectorAll('.poli-card').forEach(function(card) {
                card.classList.remove('is-calling');
                void card.offsetWidth;
                card.classList.add('is-calling');
            });

            // TEXT TO SPEECH
            function numberToText(number) {
                const ones = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan"];
                const teens = ["sepuluh", "sebelas", "dua belas", "tiga belas", "empat belas", "lima belas",
                    "enam belas", "tujuh belas", "delapan belas", "sembilan belas"
                ];
                const tens = ["", "puluh", "dua puluh", "tiga puluh", "empat puluh", "lima puluh", "enam puluh",
                    "tujuh puluh", "delapan puluh", "sembilan puluh"
                ];
                const hundreds = ["", "seratus", "dua ratus", "tiga ratus", "empat ratus", "lima ratus",
                    "enam ratus", "tujuh ratus", "delapan ratus", "sembilan ratus"
                ];

                number = parseInt(number);

                if (number < 10) return ones[number];
                if (number < 20) return teens[number - 10];
                if (number < 100) return tens[Math.floor(number / 10)] + (number % 10 ? " " + ones[number % 10] : "");
                return hundreds[Math.floor(number / 100)] + (number % 100 ? " " + numberToText(number % 100) : "");
            }

            function speakText(text) {
                if ('speechSynthesis' in window) {
                    var speech = new SpeechSynthesisUtterance(text);
                    speech.lang = 'id-ID';
                    speech.pitch = 1;
                    speech.rate = 1.1;
                    speech.volume = 1;
                    window.speechSynthesis.speak(speech);
                } else {
                    alert("Browser Anda tidak mendukung teks ke suara.");
                }
            }
            speakText('antrian ' + numberToText(data['message']['no_reg']));
            speakText('atas nama ' + data['message']['nm_pasien']);
            speakText(data['message']['nm_poli']);
        });
    </script>
@endpush
