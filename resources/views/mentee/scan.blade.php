@extends('layouts.app')

@section('title', 'Scan Absensi')
@section('heading', 'Scan Absensi')
@section('subheading', 'Arahkan kamera ke QR Code mentor atau masukkan PIN 6 digit')

@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('content')
<div class="max-w-2xl mx-auto" x-data="scanPanel()">

    @if ($session)
        <div class="rounded-2xl p-4 mb-4 bg-emerald-500/10 border border-emerald-500/30 text-sm">
            <p class="font-bold text-emerald-600 dark:text-emerald-400">
                Pertemuan {{ $session->meeting_number }} - {{ $session->title }}
            </p>
            <p class="text-xs text-emerald-600/80 dark:text-emerald-400/70">{{ $session->group->name }} &middot; {{ $session->group->program->name ?? '-' }}</p>
        </div>
    @else
        <div class="rounded-2xl p-4 mb-4 bg-amber-500/10 border border-amber-500/30 text-sm text-amber-600 dark:text-amber-400">
            Pilih sesi dari dashboard atau buka link scan yang diberikan mentor.
        </div>
    @endif

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600">1</span>
                <h2 class="font-bold text-slate-800 dark:text-white">Scan QR Code</h2>
            </div>
        </div>

        <div class="p-5">
            <div id="reader" class="w-full rounded-xl overflow-hidden bg-slate-900/5 dark:bg-black/30 min-h-[260px]"></div>

            <div class="flex gap-2 mt-4">
                <button type="button" @click="startScanner()" x-show="!scanning"
                        class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">
                    Nyalakan Kamera
                </button>
                <button type="button" @click="stopScanner()" x-show="scanning"
                        class="flex-1 py-2.5 rounded-xl text-sm font-bold text-rose-500 bg-rose-500/10 hover:bg-rose-500/20">
                    Hentikan Kamera
                </button>
            </div>
            <p class="text-xs text-slate-400 mt-2 text-center" x-show="status" x-text="status"></p>
        </div>

        <div class="p-5 border-t border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center gap-3 mb-4">
                <span class="w-8 h-8 rounded-lg grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-slate-500 to-slate-700">2</span>
                <h2 class="font-bold text-slate-800 dark:text-white">atau Masukkan PIN</h2>
            </div>

            <form method="POST" action="{{ route('mentee.scan.checkin') }}" @submit="onSubmit($event)" class="space-y-3">
                @csrf
                <input type="hidden" name="session_id" :value="sessionId" value="{{ $session->id ?? '' }}">
                <input type="hidden" name="token" :value="token">

                <input type="text" name="pin" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="000000"
                       class="w-full text-center text-2xl font-mono font-extrabold tracking-[0.5em] rounded-xl px-4 py-3 bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">

                <button type="submit" @disabled(! $session)
                        class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 disabled:opacity-40 disabled:cursor-not-allowed">
                    Kirim Absensi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function scanPanel() {
        return {
            scanning: false,
            status: '',
            token: '',
            sessionId: '{{ $session->id ?? '' }}',
            scanner: null,

            async startScanner() {
                if (this.scanner) return;
                this.status = 'Meminta izin kamera...';

                this.scanner = new Html5Qrcode('reader');

                try {
                    await this.scanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 240, height: 240 } },
                        (text) => this.onScan(text),
                        () => {}
                    );
                    this.scanning = true;
                    this.status = 'Arahkan kamera ke QR Code.';
                } catch (e) {
                    this.status = 'Gagal membuka kamera: ' + (e.message || e);
                    this.scanner = null;
                }
            },

            async stopScanner() {
                if (! this.scanner) return;
                try { await this.scanner.stop(); this.scanner.clear(); } catch (e) {}
                this.scanner = null;
                this.scanning = false;
                this.status = '';
            },

            onScan(text) {
                try {
                    const payload = JSON.parse(text);
                    if (! payload.s || ! payload.t) throw new Error('format');
                    this.sessionId = String(payload.s);
                    this.token = payload.t;
                    this.status = 'QR terbaca, mengirim absensi...';
                    this.stopScanner().then(() => this.$root.querySelector('form').requestSubmit());
                } catch (e) {
                    this.status = 'QR tidak dikenali, coba QR resmi dari mentor.';
                }
            },

            onSubmit(e) {
                if (! this.sessionId) {
                    e.preventDefault();
                    this.status = 'Sesi tidak diketahui. Buka dari link mentor.';
                }
            }
        };
    }
</script>
@endpush
