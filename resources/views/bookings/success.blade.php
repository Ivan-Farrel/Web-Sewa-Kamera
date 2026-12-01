@extends('layouts.app')

@section('title', 'Sewa Berhasil Diajukan - CamHub')

@section('content')
@php
    $statusText = (string) ($booking->status ?? 'Menunggu verifikasi jaminan');
    $statusLower = strtolower($statusText);

    $isCompleted = str_contains($statusLower, 'selesai') || $statusLower === 'completed';
    $isBookingPaid = $isCompleted
        || str_contains($statusLower, 'lunas')
        || str_contains($statusLower, 'disewa')
        || str_contains($statusLower, 'aktif')
        || str_contains($statusLower, 'paid');

    $cleanPhone = preg_replace('/\D/', '', $booking->customer_phone ?? '081234567890');
    if (strlen($cleanPhone) < 8) {
        $cleanPhone = '081234567890';
    }
    $suffix = substr($cleanPhone, -8);

    $pmLower = strtolower((string) ($booking->payment_method ?? ''));

    if ($pmLower === 'escrow' || str_contains($pmLower, 'escrow') || str_contains($pmLower, 'rekber')) {
        $bankName = 'BCA Rekening Bersama (Escrow CamHub)';
        $vaNumber = '8807 ' . substr($suffix, 0, 4) . ' ' . substr($suffix, 4);
        $rawVa = '8807' . $suffix;
        $accountName = 'PT CAMHUB INDONESIA (ESCROW)';
        $badgeType = 'escrow';
        $badgeText = 'Rekber Terproteksi';
        $badgeBg = '#dbeafe';
        $badgeColor = '#1e40af';
        $desc = 'Dana Anda aman disimpan di rekening escrow CamHub dan baru dilepas ke rental setelah kamera Anda terima & selesai masa sewa.';
    } elseif ($pmLower === 'transfer' || str_contains($pmLower, 'virtual account') || str_contains($pmLower, 'bca')) {
        $bankName = 'Virtual Account BCA';
        $vaNumber = '8277 ' . substr($suffix, 0, 4) . ' ' . substr($suffix, 4);
        $rawVa = '8277' . $suffix;
        $accountName = 'CAMHUB - ' . strtoupper($booking->customer_name ?? 'PENYEWA');
        $badgeType = 'transfer';
        $badgeText = 'Virtual Account';
        $badgeBg = '#fef3c7';
        $badgeColor = '#92400e';
        $desc = 'Nomor Virtual Account khusus pesanan Anda. Verifikasi instan otomatis.';
    } else {
        $bankName = 'QRIS & E-Wallet (GoPay, OVO, DANA, ShopeePay)';
        $vaNumber = '9360 ' . substr($suffix, 0, 4) . ' ' . substr($suffix, 4);
        $rawVa = '9360' . $suffix;
        $accountName = 'CAMHUB PAY';
        $badgeType = 'qris';
        $badgeText = 'Instant Settlement';
        $badgeBg = '#dcfce7';
        $badgeColor = '#166534';
        $desc = 'Scan QRIS atau transfer melalui nomor virtual e-wallet di atas.';
    }

    $startDateFormatted = !empty($booking->start_date)
        ? \Carbon\Carbon::parse($booking->start_date)->format('d M Y')
        : '-';
    $endDateFormatted = !empty($booking->end_date)
        ? \Carbon\Carbon::parse($booking->end_date)->format('d M Y')
        : '-';
@endphp

<style>
    .bk-icon-row {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .bk-icon-row svg {
        flex-shrink: 0;
    }
</style>

<div class="page" style="max-width: 760px; margin: 2rem auto; padding: 1rem;">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); text-align: center;">
        
        <div style="width: 72px; height: 72px; background: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </div>

        <h1 style="font-size: 1.875rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem;">
            {{ $isBookingPaid ? 'Pembayaran Lunas Terkonfirmasi!' : 'Sewa Berhasil Diajukan!' }}
        </h1>
        <p style="color: #64748b; font-size: 1rem; max-width: 540px; margin: 0 auto 1.5rem;">
            @if ($isBookingPaid)
                Pembayaran kamu telah masuk ke Rekening Bersama (Escrow) CamHub. Simpan atau cetak invoice di bawah sebagai bukti pengambilan unit.
            @else
                Pengajuan sewa kamu telah diterima oleh sistem CamHub. Silakan lakukan pembayaran melalui Virtual Account / Rekber di bawah ini.
            @endif
        </p>

        <!-- Kode Booking -->
        <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 1.25rem; margin-bottom: 1.5rem; display: inline-block; width: 100%; box-sizing: border-box;">
            <span style="font-size: 0.85rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">KODE BOOKING ANDA</span>
            <div style="font-size: 1.75rem; font-weight: 800; color: #2563eb; letter-spacing: 0.05em; margin: 4px 0;">
                #{{ $booking->booking_code }}
            </div>
            <span style="display: inline-block; background: {{ $isBookingPaid ? '#dcfce7' : '#fef3c7' }}; color: {{ $isBookingPaid ? '#15803d' : '#92400e' }}; font-size: 0.85rem; font-weight: 700; padding: 4px 12px; border-radius: 9999px;">
                {{ $statusText }}
            </span>
        </div>

        <!-- KARTU VIRTUAL ACCOUNT / PEMBAYARAN -->
        <div style="text-align: left; background: #ffffff; border: 2px solid #3b82f6; border-radius: 14px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Metode Pembayaran</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-top: 2px; margin-bottom: 0;">{{ $bankName }}</h3>
                </div>
                <span class="bk-icon-row" style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; font-size: 0.75rem; font-weight: 700; padding: 5px 10px; border-radius: 6px;">
                    @if ($badgeType === 'escrow')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    @elseif ($badgeType === 'transfer')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                        </svg>
                    @else
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                            <path d="M12 18h.01"/>
                        </svg>
                    @endif
                    <span>{{ $badgeText }}</span>
                </span>
            </div>

            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 1.25rem;">{{ $desc }}</p>

            <!-- Box Nomor VA -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1rem;">
                <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Nomor Virtual Account / Rekening</span>
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem; margin-top: 4px;">
                    <strong id="vaText" style="font-size: 1.35rem; font-family: monospace; letter-spacing: 0.08em; color: #0f172a;">{{ $vaNumber }}</strong>
                    <button type="button" onclick="copyToClipboard('{{ $rawVa }}', this)" class="bk-icon-row" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 0.8rem; font-weight: 700; padding: 6px 12px; border-radius: 6px; cursor: pointer;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                        </svg>
                        <span>Salin VA</span>
                    </button>
                </div>
                <div style="font-size: 0.8rem; color: #475569; margin-top: 6px;">
                    Atas Nama: <strong>{{ $accountName }}</strong>
                </div>
            </div>

            <!-- Box Total Nominal -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.25rem;">
                <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Tagihan Pembayaran</span>
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem; margin-top: 4px;">
                    <strong style="font-size: 1.35rem; color: #2563eb; font-weight: 800;">Rp {{ number_format($booking->total, 0, ',', '.') }}</strong>
                    <button type="button" onclick="copyToClipboard('{{ $booking->total }}', this)" class="bk-icon-row" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 0.8rem; font-weight: 700; padding: 6px 12px; border-radius: 6px; cursor: pointer;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                        </svg>
                        <span>Salin Nominal</span>
                    </button>
                </div>
                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">
                    Batas waktu transfer: <strong>24 Jam</strong> dari sekarang.
                </div>
            </div>

            <!-- Tombol Simulasi Bayar atau Status Lunas + Akses Invoice -->
            @if (!$isBookingPaid)
                <form method="POST" action="{{ route('bookings.pay', $booking->booking_code) }}">
                    @csrf
                    <input type="hidden" name="payment_method" value="{{ $bankName }}">
                    <button type="submit" class="btn bk-icon-row" style="width: 100%; background: #16a34a; color: white; padding: 0.8rem; font-size: 0.95rem; font-weight: 700; border-radius: 8px; border: none; cursor: pointer;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="14" x="2" y="5" rx="2"/>
                            <line x1="2" x2="22" y1="10" y2="10"/>
                        </svg>
                        <span>Simulasi Bayar Sekarang (Demo Mode)</span>
                    </button>
                    <p style="text-align: center; font-size: 0.75rem; color: #64748b; margin-top: 6px; margin-bottom: 0;">
                        *Klik tombol di atas untuk mengetes alur konfirmasi pembayaran otomatis &amp; penguncian dana Rekber.
                    </p>
                </form>
            @else
                <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 14px; border-radius: 8px; text-align: center; font-weight: 700; font-size: 0.9rem;">
                    <span class="bk-icon-row">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <path d="m9 11 3 3L22 4"/>
                        </svg>
                        <span>
                            {{ $isCompleted ? 'Transaksi Selesai & Dana Rekber Telah Dicairkan ke Mitra!' : 'Pembayaran Berhasil Dikonfirmasi (Lunas). Unit siap diambil / dikirim!' }}
                        </span>
                    </span>
                </div>
            @endif
        </div>

        <!-- Rincian Pesanan -->
        <div style="text-align: left; background: #f8fafc; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">
                Rincian Penyewaan
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1rem; font-size: 0.9rem;">
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Unit Kamera</span>
                    <strong style="color: #0f172a;">{{ $booking->product_name }}</strong>
                </div>
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Metode Pengambilan</span>
                    <strong style="color: #0f172a;">{{ $booking->delivery_method === 'pickup' ? 'Ambil di Lokasi (Pickup)' : 'Kirim ke Alamat' }}</strong>
                </div>
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Tanggal Mulai Sewa</span>
                    <strong style="color: #0f172a;">{{ $startDateFormatted }}</strong>
                </div>
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Tanggal Selesai / Pengembalian</span>
                    <strong style="color: #2563eb;">{{ $endDateFormatted }}</strong>
                </div>
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Penyewa</span>
                    <strong style="color: #0f172a;">{{ $booking->customer_name }} ({{ $booking->customer_phone }})</strong>
                </div>
                <div>
                    <span style="color: #64748b; display: block; font-size: 0.8rem;">Alamat Pengiriman / Domisili</span>
                    <strong style="color: #0f172a;">{{ $booking->customer_address }}</strong>
                </div>
            </div>

            @if ($booking->ktp_photo)
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; font-size: 0.85rem; color: #475569; display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                    <span class="bk-icon-row" style="color: #15803d; font-weight: 600;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                        <span>Foto Jaminan KTP tersimpan aman:</span>
                    </span>
                    <a href="{{ asset($booking->ktp_photo) }}" target="_blank" class="bk-icon-row" style="color: #2563eb; text-decoration: underline; font-weight: 600;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <span>Lihat Foto KTP</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex; gap: 0.85rem; justify-content: center; flex-wrap: wrap;">
            @if ($isBookingPaid)
                <a href="{{ route('bookings.invoice', $booking->booking_code) }}" target="_blank" class="btn bk-icon-row" style="background: #16a34a; color: white; padding: 0.75rem 1.4rem; text-decoration: none; border-radius: 8px; font-weight: 700;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect width="12" height="8" x="6" y="14"/>
                    </svg>
                    <span>Lihat / Cetak Invoice</span>
                </a>
            @endif

            <a href="{{ route('rekber.show', $booking->booking_code) }}" class="btn bk-icon-row" style="background: #eff6ff; color: #1d4ed8; padding: 0.75rem 1.3rem; text-decoration: none; border-radius: 8px; font-weight: 700; border: 1px solid #bfdbfe;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>Pantau Status Rekber</span>
            </a>

            <a href="{{ route('products.index') }}" class="btn" style="background: #2563eb; color: white; padding: 0.75rem 1.4rem; text-decoration: none; border-radius: 8px; font-weight: 600;">
                Sewa Kamera Lainnya
            </a>

            @auth
                <a href="{{ route('camhub.dashboard-pelanggan') }}" class="btn" style="background: #f1f5f9; color: #334155; padding: 0.75rem 1.4rem; text-decoration: none; border-radius: 8px; font-weight: 600; border: 1px solid #cbd5e1;">
                    Buka Dashboard Pesanan
                </a>
            @endauth
        </div>
    </div>
</div>

<script>
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span>Tersalin!</span>';
        btn.style.background = '#dcfce7';
        btn.style.color = '#15803d';
        btn.style.borderColor = '#86efac';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.style.background = '#eff6ff';
            btn.style.color = '#2563eb';
            btn.style.borderColor = '#bfdbfe';
        }, 2000);
    });
}
</script>
@endsection