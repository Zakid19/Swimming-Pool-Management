{{-- resources/views/booth/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Check-in Booth</title>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- QR Scanner Library --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

    <style>
        body { background: #0f172a; }

        /* Animasi result */
        .result-card {
            animation: slideUp .35s cubic-bezier(.16,1,.3,1);
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Scanner viewport */
        #qr-reader video {
            border-radius: 12px !important;
            width: 100% !important;
        }
        #qr-reader {
            border: none !important;
        }

        /* Override html5-qrcode default style */
        #qr-reader__scan_region {
            border-radius: 12px;
            overflow: hidden;
        }
        #qr-reader__dashboard {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen text-white">
<div class="min-h-screen flex flex-col items-center justify-center px-4 py-8"
     x-data="boothApp()"
     x-init="init()">

    {{-- Header --}}
    <div class="text-center mb-8">
        <p class="text-blue-400 text-sm font-semibold tracking-widest uppercase mb-1">
            🏊 Swimming Pool Management
        </p>
        <h1 class="text-3xl font-bold text-white">Check-in Booth</h1>
        <p class="text-slate-400 text-sm mt-1" x-text="currentTime"></p>
    </div>

    {{-- Main Card --}}
    <div class="w-full max-w-md">

        {{-- Result Card --}}
        <div x-show="result" x-cloak class="result-card mb-5">
            <div :class="result?.success
                    ? 'bg-green-500/20 border-green-500/50'
                    : 'bg-red-500/20 border-red-500/50'"
                 class="border rounded-2xl p-6 text-center">

                <div class="text-5xl mb-3"
                     x-text="result?.success ? '✓' : '✗'"></div>

                <p class="font-bold text-lg"
                   :class="result?.success ? 'text-green-400' : 'text-red-400'"
                   x-text="result?.message"></p>

                <template x-if="result?.data">
                    <div class="mt-4 text-sm text-slate-300 space-y-1">
                        <p class="text-white font-semibold text-base"
                           x-text="result.data.member?.name"></p>
                        <p x-text="result.data.payment?.package?.name"></p>
                    </div>
                </template>

                {{-- Auto close countdown --}}
                <p class="text-xs text-slate-400 mt-4">
                    Menutup dalam <span x-text="countdown"></span>s...
                </p>
            </div>
        </div>

        {{-- Scanner / Input Area --}}
        <div x-show="!result"
             class="bg-slate-800/80 backdrop-blur border border-slate-700
                    rounded-2xl overflow-hidden">

            {{-- Tab Toggle --}}
            <div class="flex border-b border-slate-700">
                <button @click="activeTab = 'qr'"
                        :class="activeTab === 'qr'
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-400 hover:text-white'"
                        class="flex-1 py-3 text-sm font-medium transition">
                    <i class="fa-solid fa-qrcode mr-2"></i>Scan QR
                </button>
                <button @click="activeTab = 'manual'"
                        :class="activeTab === 'manual'
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-400 hover:text-white'"
                        class="flex-1 py-3 text-sm font-medium transition">
                    <i class="fa-solid fa-keyboard mr-2"></i>Manual
                </button>
            </div>

            {{-- QR Scanner Tab --}}
            <div x-show="activeTab === 'qr'" class="p-5">
                <div id="qr-reader" class="w-full rounded-xl overflow-hidden mb-3"></div>
                <p class="text-slate-400 text-xs text-center">
                    Arahkan kamera ke QR Code member
                </p>

                {{-- Scanner status --}}
                <div class="mt-3 text-center">
                    <span x-show="scannerReady"
                          class="text-xs text-green-400">
                        ● Kamera aktif
                    </span>
                    <span x-show="!scannerReady"
                          class="text-xs text-slate-500">
                        Memuat kamera...
                    </span>
                </div>
            </div>

            {{-- Manual Input Tab --}}
            <div x-show="activeTab === 'manual'" class="p-5">
                <label class="block text-slate-400 text-sm mb-2">
                    Member Code
                </label>
                <div class="flex gap-2">
                    <input type="text"
                           x-model="manualCode"
                           @keydown.enter="submitManual()"
                           placeholder="SPM-XXXXXX"
                           maxlength="10"
                           class="flex-1 bg-slate-700 border border-slate-600 rounded-xl
                                  px-4 py-3 text-white font-mono text-lg tracking-widest
                                  focus:outline-none focus:ring-2 focus:ring-blue-500
                                  placeholder-slate-500 uppercase">
                    <button @click="submitManual()"
                            :disabled="loading"
                            class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50
                                   px-5 rounded-xl transition font-medium">
                        <span x-show="!loading">Go</span>
                        <span x-show="loading">...</span>
                    </button>
                </div>

                {{-- Live Lookup --}}
                <div x-show="memberPreview" x-cloak
                     class="mt-3 bg-slate-700/50 rounded-xl p-3 text-sm">
                    <p class="text-white font-medium" x-text="memberPreview?.name"></p>
                    <p class="text-slate-400 text-xs mt-0.5">
                        <span x-text="memberPreview?.package_name ?? 'Tidak ada paket aktif'"></span>
                        <template x-if="memberPreview?.quota_remaining">
                            <span> · Sisa
                                <strong class="text-blue-400"
                                        x-text="memberPreview.quota_remaining"></strong> sesi
                            </span>
                        </template>
                    </p>
                </div>

                <p class="text-slate-500 text-xs mt-3 text-center">
                    Tekan Enter atau tombol Go
                </p>
            </div>

        </div>

        {{-- Admin Link --}}
        <div class="text-center mt-6">
            <a href="{{ route('admin.dashboard') }}"
               class="text-slate-600 hover:text-slate-400 text-xs transition">
                ← Admin Dashboard
            </a>
        </div>

    </div>
</div>

{{-- Alpine + Logic --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<script>
function boothApp() {
    return {
        activeTab:     'qr',
        manualCode:    '',
        loading:       false,
        result:        null,
        countdown:     5,
        countdownTimer: null,
        scannerReady:  false,
        memberPreview: null,
        currentTime:   '',
        scanner:       null,
        lookupTimer:   null,

        init() {
            this.updateTime();
            setInterval(() => this.updateTime(), 1000);

            this.$watch('activeTab', (tab) => {
                if (tab === 'qr') {
                    this.$nextTick(() => this.startScanner());
                } else {
                    this.stopScanner();
                    this.$nextTick(() => {
                        document.querySelector('[placeholder="SPM-XXXXXX"]')?.focus();
                    });
                }
            });

            // Start scanner on load
            this.$nextTick(() => this.startScanner());

            // Live lookup on manual input
            this.$watch('manualCode', (val) => {
                clearTimeout(this.lookupTimer);
                this.memberPreview = null;
                if (val.length >= 8) {
                    this.lookupTimer = setTimeout(() => this.lookupMember(val), 400);
                }
            });
        },

        updateTime() {
            this.currentTime = new Date().toLocaleString('id-ID', {
                weekday: 'long', day: 'numeric',
                month: 'long', year: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        },

        // ---------------------------------------------------
        // QR SCANNER
        // ---------------------------------------------------
        startScanner() {
            if (this.scanner) return;

            this.scanner = new Html5Qrcode('qr-reader');

            Html5Qrcode.getCameras().then(cameras => {
                if (!cameras || cameras.length === 0) return;

                // Prefer back camera
                const cam = cameras.find(c =>
                    c.label.toLowerCase().includes('back')
                    || c.label.toLowerCase().includes('rear')
                ) || cameras[cameras.length - 1];

                this.scanner.start(
                    cam.id,
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    (decodedText) => {
                        this.processCode(decodedText.trim().toUpperCase(), 'qr_code');
                    },
                    () => {}
                ).then(() => {
                    this.scannerReady = true;
                }).catch(err => {
                    console.warn('Scanner error:', err);
                });
            }).catch(() => {
                this.scannerReady = false;
            });
        },

        stopScanner() {
            if (this.scanner) {
                this.scanner.stop().catch(() => {});
                this.scanner = null;
                this.scannerReady = false;
            }
        },

        // ---------------------------------------------------
        // MANUAL INPUT
        // ---------------------------------------------------
        submitManual() {
            const code = this.manualCode.trim().toUpperCase();
            if (!code) return;
            this.processCode(code, 'member_code');
        },

        // ---------------------------------------------------
        // LIVE LOOKUP
        // ---------------------------------------------------
        async lookupMember(code) {
            try {
                const res = await fetch(
                    `{{ route('booth.status') }}?member_code=${encodeURIComponent(code)}`,
                    { headers: { 'Accept': 'application/json' } }
                );
                const data = await res.json();
                this.memberPreview = data.found ? data : null;
            } catch {
                this.memberPreview = null;
            }
        },

        // ---------------------------------------------------
        // PROCESS CHECK-IN
        // ---------------------------------------------------
        async processCode(code, method) {
            if (this.loading || this.result) return;
            this.loading = true;

            // Pause scanner selama proses
            if (this.scanner && method === 'qr_code') {
                this.scanner.pause();
            }

            try {
                const res = await fetch('{{ route('booth.checkin') }}', {
                    method:  'POST',
                    headers: {
                        'Content-Type':  'application/json',
                        'Accept':        'application/json',
                        'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ member_code: code, method }),
                });

                this.result = await res.json();
                this.manualCode    = '';
                this.memberPreview = null;

                // Auto close
                this.countdown = 5;
                clearInterval(this.countdownTimer);
                this.countdownTimer = setInterval(() => {
                    this.countdown--;
                    if (this.countdown <= 0) {
                        clearInterval(this.countdownTimer);
                        this.result = null;

                        // Resume scanner
                        if (this.scanner && this.activeTab === 'qr') {
                            this.scanner.resume();
                        }
                    }
                }, 1000);

            } catch {
                this.result = {
                    success: false,
                    message: 'Koneksi error. Coba lagi.',
                    data:    null,
                };
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
</body>
</html>
