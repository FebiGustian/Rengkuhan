<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Pembayaran Midtrans | Aksiara</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

.main { margin-left: 256px; min-height: 100vh; }
.topbar { height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; padding: 0 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
.breadcrumb { color: #2b1d56; }
.topbar-right { display: flex; align-items: center; gap: 16px; }
.user-profile { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; }
.user-avatar { width: 30px; height: 30px; background: #ffffff; border-radius: 50%; display: grid; place-items: center; font-size: 13px; color: #5d4692; }

.content { padding: 28px 32px 50px; }
.page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
.page-subtitle { font-size: 13px; color: #6a5c8e; margin: 0 0 24px; }

.alert-banner {
    padding: 13px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}
.alert-success { background: #e2f7ec; color: #17834a; border: 1px solid #bce8d0; }
.alert-info { background: #e8e2f6; color: #4a3975; border: 1px solid #d1c6ec; }
.alert-error { background: #fde8e8; color: #b91c1c; border: 1px solid #f8b4b4; }

.payment-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(320px, 1fr);
    gap: 24px;
    align-items: start;
}

.payment-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 26px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.05);
}

.status-banner {
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.status-pending { background: #fff3d9; color: #925c04; }
.status-failed { background: #fde8e8; color: #b91c1c; }

.section-title {
    font-size: 17px;
    font-weight: 800;
    color: #3b2a68;
    margin: 0 0 14px;
}

.info-table {
    background: #faf8fe;
    border: 1px solid #ece6f8;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 22px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 0;
    font-size: 13px;
    border-bottom: 1px solid #efeaf9;
}
.info-row:last-child { border-bottom: none; }
.info-row span { color: #7e719c; }
.info-row strong { color: #3b2a68; text-align: right; }

.channel-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.channel-item {
    background: #faf8fe;
    border: 1px solid #e6def5;
    border-radius: 12px;
    padding: 14px 16px;
}
.channel-item strong { display: block; font-size: 13px; color: #3b2a68; margin-bottom: 4px; }
.channel-item small { font-size: 11.5px; color: #7a6d99; line-height: 1.4; }

.instruction-list {
    margin: 0;
    padding-left: 20px;
    font-size: 13px;
    color: #55447a;
    line-height: 1.8;
}

.summary-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.05);
}

.summary-card h3 { margin: 0 0 8px; font-size: 17px; font-weight: 800; color: #3b2a68; }
.summary-user-meta { font-size: 12px; color: #7b6f98; margin-bottom: 6px; }
.summary-date-meta { font-size: 12px; color: #8f84aa; margin-bottom: 20px; }

.total-pay-box {
    background: #f8f6fd;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 18px;
}
.total-pay-box small { display: block; font-size: 11px; color: #7e719c; margin-bottom: 4px; }
.total-pay-box strong { font-size: 26px; font-weight: 800; color: #3b2a68; }

.btn-midtrans-pay {
    width: 100%;
    padding: 14px;
    background: #867ab9;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(134, 122, 185, 0.35);
    transition: background .2s, transform .2s;
    margin-bottom: 10px;
}
.btn-midtrans-pay:hover:not(:disabled) {
    background: #6c5ea8;
    transform: translateY(-1px);
}
.btn-midtrans-pay:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-cek-status {
    width: 100%;
    padding: 12px;
    background: #dceeff;
    color: #2b4c7e;
    border: 1px solid #a9d2f9;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    margin-bottom: 10px;
    transition: background .2s;
}
.btn-cek-status:hover { background: #a9d2f9; }

.btn-reset-snap {
    width: 100%;
    padding: 11px;
    background: #fff3d9;
    color: #805206;
    border: 1px solid #ffdf99;
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    margin-bottom: 10px;
    transition: background .2s;
}
.btn-reset-snap:hover { background: #ffdf99; }

.btn-kembali-secondary {
    width: 100%;
    padding: 11px;
    background: #ffffff;
    border: 1px solid #d4c9ea;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    color: #55447a;
    text-align: center;
    text-decoration: none;
    display: block;
}
.btn-kembali-secondary:hover { background: #e8e2f6; }

.sandbox-banner {
    background: #ebf5ff;
    border-left: 4px solid #3b82f6;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 11.5px;
    color: #1e40af;
    line-height: 1.55;
    margin-top: 16px;
}
.sandbox-banner a { color: #1d4ed8; font-weight: 700; }

@media(max-width: 900px) {
    .payment-grid, .channel-grid { grid-template-columns: 1fr; }
    .main { margin-left: 0; }
}
</style>
@include('volunteer.partials.sidebar-styles')
</head>

<body>

@include('volunteer.partials.sidebar', ['activeMenu' => 'pembayaran'])

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Pembayaran / </span> Midtrans Payment Gateway
        </div>

        <div class="topbar-right">
            <span style="font-size: 16px;">🔔</span>
            <div class="user-profile">
                <span class="user-avatar">👤</span>
                <span>{{ $nama }}</span>
            </div>
        </div>
    </header>

    <div class="content">

        <h1 class="page-title">Pembayaran Pendaftaran</h1>
        <p class="page-subtitle">Selesaikan pembayaran dengan aman melalui Midtrans Payment Gateway.</p>

        @if(session('success'))
            <div class="alert-banner alert-success">✓ {{ session('success') }}</div>
        @endif

        @if(session('info'))
            <div class="alert-banner alert-info">ℹ {{ session('info') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-banner alert-error">⚠ {{ session('error') }}</div>
        @endif

        @if(!empty($midtransError))
            <div class="alert-banner alert-error">
                ⚠ Gagal terhubung ke Midtrans: {{ $midtransError }}
            </div>
        @endif

        <div id="snapFeedback" class="alert-banner alert-info" style="display: none;"></div>

        @php
            $kodeReg = 'RR-REG-' . date('Ymd', strtotime($pendaftaran->Tanggal_Pendaftaran)) . '-' . str_pad($pendaftaran->ID_Pendaftaran, 3, '0', STR_PAD_LEFT);
            $nominal = $pembayaran->Nominal;
            $isFailed = in_array($pembayaran->Status, ['Gagal', 'Kadaluarsa'], true);
        @endphp

        <div class="payment-grid">

            <!-- KARTU KIRI: DETAIL & METODE MIDTRANS SNAP -->
            <div class="payment-card">
                <div class="status-banner {{ $isFailed ? 'status-failed' : 'status-pending' }}">
                    <span>Status: {{ $pembayaran->Status }} ({{ $pembayaran->Metode_Pembayaran ?? 'Midtrans Snap' }})</span>
                    @if(!$isProduction)
                        <span style="font-size: 11px; background: rgba(255,255,255,0.7); padding: 3px 8px; border-radius: 8px;">SANDBOX MODE</span>
                    @endif
                </div>

                <h2 class="section-title">Ringkasan Pendaftaran</h2>
                <div class="info-table">
                    <div class="info-row">
                        <span>Nomor Pendaftaran</span>
                        <strong>{{ $kodeReg }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Order ID Midtrans</span>
                        <strong>{{ $orderId ?: 'Belum dibuat' }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Nama Volunteer</span>
                        <strong>{{ $pendaftaran->volunteer->Nama ?? $nama }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Email</span>
                        <strong>{{ $pendaftaran->volunteer->Email ?? '-' }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Kegiatan</span>
                        <strong>{{ $pendaftaran->kegiatan->Nama_Kegiatan }}</strong>
                    </div>
                </div>

                <h2 class="section-title">Metode Pembayaran Tersedia di Midtrans Snap</h2>
                <div class="channel-grid">
                    <div class="channel-item">
                        <strong>QRIS</strong>
                        <small>Scan kode QRIS dinamis melalui GoPay, OVO, DANA, ShopeePay, atau m-Banking.</small>
                    </div>
                    <div class="channel-item">
                        <strong>Virtual Account (VA)</strong>
                        <small>Transfer otomatis via BCA, Mandiri Bill, BNI, BRI, atau Permata VA.</small>
                    </div>
                    <div class="channel-item">
                        <strong>Dompet Digital</strong>
                        <small>Pembayaran instan menggunakan GoPay atau ShopeePay.</small>
                    </div>
                    <div class="channel-item">
                        <strong>Kartu & Gerai Retail</strong>
                        <small>Kartu Kredit/Debit Visa/Mastercard, Indomaret, atau Alfamart.</small>
                    </div>
                </div>

                <h2 class="section-title">Cara Pembayaran</h2>
                <ol class="instruction-list">
                    <li>Klik tombol <strong>"Bayar Sekarang dengan Midtrans"</strong> di sebelah kanan untuk membuka popup pembayaran resmi Midtrans.</li>
                    <li>Pilih metode pembayaran yang kamu inginkan (QRIS, Virtual Account, GoPay, dll).</li>
                    <li>Selesaikan pembayaran sesuai instruksi yang tampil di popup Midtrans.</li>
                    <li>Jika menggunakan Virtual Account / QRIS di <em>Sandbox</em>, salin nomor VA atau QR pada popup lalu selesaikan di Simulator Midtrans, kemudian klik <strong>"Cek Status Pembayaran"</strong>.</li>
                </ol>
            </div>

            <!-- KARTU KANAN: AKSI BAYAR SNAP & CEK STATUS -->
            <div class="summary-card">
                <h3>{{ $pendaftaran->kegiatan->Nama_Kegiatan }}</h3>
                <div class="summary-user-meta">{{ $nama }} • {{ $kodeReg }}</div>
                <div class="summary-date-meta">
                    📅 {{ \Carbon\Carbon::parse($pendaftaran->kegiatan->Tanggal_Kegiatan)->translatedFormat('d F Y') }} • {{ $pendaftaran->kegiatan->Lokasi ?? 'Semarang' }}
                </div>

                <div class="total-pay-box">
                    <small>Total pembayaran</small>
                    <strong>Rp{{ number_format($nominal, 0, ',', '.') }}</strong>
                </div>

                <button
                    type="button"
                    id="btnPaySnap"
                    class="btn-midtrans-pay"
                    {{ empty($snapToken) || $isFailed ? 'disabled' : '' }}
                    onclick="openMidtransSnap()"
                >
                    💳 Bayar Sekarang dengan Midtrans
                </button>

                <form method="POST" action="{{ route('volunteer.pembayaran.cek-status', $pembayaran->ID_Pembayaran) }}">
                    @csrf
                    <button type="submit" class="btn-cek-status">
                        🔄 Cek Status Pembayaran
                    </button>
                </form>

                <form method="POST" action="{{ route('volunteer.pembayaran.regenerasi-snap', $pembayaran->ID_Pembayaran) }}">
                    @csrf
                    <button type="submit" class="btn-reset-snap">
                        🔁 Buat Ulang Sesi / Ganti Metode
                    </button>
                </form>

                <a href="{{ route('volunteer.kegiatan.detail', $pendaftaran->ID_Kegiatan) }}" class="btn-kembali-secondary">
                    Kembali ke Detail Kegiatan
                </a>

                @if(!$isProduction)
                    <div class="sandbox-banner">
                        🧪 <strong>Testing Midtrans Sandbox:</strong><br>
                        Setelah pilih VA / QRIS di popup Midtrans, kamu bisa langsung melunaskannya lewat
                        <a href="https://simulator.sandbox.midtrans.com/" target="_blank" rel="noopener">Midtrans Payment Simulator</a>,
                        lalu klik <strong>"Cek Status Pembayaran"</strong> di atas.
                    </div>
                @endif
            </div>

        </div>

    </div>
</main>

@if(!empty($snapToken) && !empty($clientKey))
<script type="text/javascript" src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script type="text/javascript">
const snapToken = @json($snapToken);
const syncUrl = @json(route('volunteer.pembayaran.sync-status', $pembayaran->ID_Pembayaran));
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function showSnapFeedback(message, type) {
    const box = document.getElementById('snapFeedback');
    box.className = 'alert-banner ' + (type === 'error' ? 'alert-error' : (type === 'success' ? 'alert-success' : 'alert-info'));
    box.textContent = message;
    box.style.display = 'block';
}

async function syncPaymentWithBackend(statusHint) {
    showSnapFeedback('Memverifikasi status pembayaran ke server Midtrans...', 'info');
    try {
        const res = await fetch(syncUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ hint: statusHint })
        });
        const data = await res.json();

        if (data.status === 'Lunas' && data.redirect_url) {
            window.location.href = data.redirect_url;
            return;
        }

        if (statusHint === 'pending') {
            window.location.reload();
            return;
        }

        showSnapFeedback(data.message || 'Status pembayaran saat ini: ' + (data.status || 'Menunggu'), 'info');
    } catch (err) {
        showSnapFeedback('Tidak dapat menyinkronkan otomatis. Silakan klik tombol "Cek Status Pembayaran".', 'error');
    }
}

function openMidtransSnap() {
    if (typeof window.snap === 'undefined') {
        showSnapFeedback('Script Midtrans Snap belum termuat. Periksa koneksi internet atau Client Key Midtrans.', 'error');
        return;
    }

    window.snap.pay(snapToken, {
        onSuccess: function () {
            syncPaymentWithBackend('success');
        },
        onPending: function () {
            syncPaymentWithBackend('pending');
        },
        onError: function () {
            syncPaymentWithBackend('error');
        },
        onClose: function () {
            showSnapFeedback('Jendela pembayaran ditutup. Jika belum selesai, klik "Bayar Sekarang dengan Midtrans" atau "Cek Status Pembayaran".', 'info');
        }
    });
}
</script>
@endif

</body>
</html>
