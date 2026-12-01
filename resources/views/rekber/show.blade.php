@extends('layouts.app')
@section('title', 'Rekening Bersama (Escrow) #' . ($booking->booking_code ?? $booking->id) . ' - CamHub')

@section('content')
@php
    $kode = $booking->booking_code ?? $booking->id;
    $statusText = (string) ($booking->status ?? 'Menunggu verifikasi jaminan');
    $statusLower = strtolower($statusText);

    $isCompleted = str_contains($statusLower, 'selesai') || $statusLower === 'completed';
    $isActiveRent = str_contains($statusLower, 'disewa') || str_contains($statusLower, 'aktif');
    $isPaid = $isCompleted || $isActiveRent || str_contains($statusLower, 'lunas') || str_contains($statusLower, 'paid');

    $currentStep = $isCompleted ? 4 : ($isActiveRent ? 3 : ($isPaid ? 2 : 1));
    $startDate = !empty($booking->start_date) ? date('d M Y', strtotime($booking->start_date)) : '-';
    $endDate = !empty($booking->end_date) ? date('d M Y', strtotime($booking->end_date)) : '-';
@endphp

<style>
    .rk-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 2rem 1.25rem 4rem;
    }
    .rk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        margin-bottom: 1.35rem;
    }
    .rk-stepper {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
        margin-top: 1.25rem;
    }
    @media (max-width: 720px) {
        .rk-stepper {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    .rk-step {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.85rem;
        background: #f8fafc;
        color: #64748b;
    }
    .rk-step.done {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #15803d;
    }
    .rk-step.active {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
    }
    .rk-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 1.35rem;
        align-items: start;
    }
    @media (max-width: 820px) {
        .rk-grid {
            grid-template-columns: 1fr;
        }
    }
    .rk-method {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .rk-method:hover {
        border-color: #93c5fd;
        background: #f8fafc;
    }
    .rk-method input {
        accent-color: #2563eb;
        width: 16px;
        height: 16px;
    }
    .rk-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.55rem 0;
        font-size: 0.88rem;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
    }
    .rk-summary-row:last-of-type {
        border-bottom: none;
    }
    .rk-icon-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
</style>

<main class="rk-wrap">
    {{-- Header Status Rekber --}}
    <section class="rk-card">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
            <div>
                <span style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #2563eb;">
                    Sistem Rekening Bersama (Escrow) CamHub
                </span>
                <h1 style="font-size: 1.55rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0 0;">
                    Pesanan #{{ $kode }}
                </h1>
            </div>

            <span style="padding: 0.45rem 0.9rem; border-radius: 999px; font-size: 0.82rem; font-weight: 700; background: {{ $isCompleted ? '#dcfce7' : ($isPaid ? '#dbeafe' : '#fef3c7') }}; color: {{ $isCompleted ? '#15803d' : ($isPaid ? '#1d4ed8' : '#92400e') }};">
                {{ $statusText }}
            </span>
        </div>

        {{-- 4 Langkah Status Rekber --}}
        <div class="rk-stepper">
            <div class="rk-step {{ $currentStep > 1 ? 'done' : 'active' }}">
                <strong style="display: block; font-size: 0.8rem;">1. Pesanan Dibuat</strong>
                <span style="font-size: 0.74rem;">Menunggu pembayaran</span>
            </div>
            <div class="rk-step {{ $currentStep > 2 ? 'done' : ($currentStep === 2 ? 'active' : '') }}">
                <strong style="display: block; font-size: 0.8rem;">2. Dana Ditahan Rekber</strong>
                <span style="font-size: 0.74rem;">Lunas &amp; aman di Escrow</span>
            </div>
            <div class="rk-step {{ $currentStep > 3 ? 'done' : ($currentStep === 3 ? 'active' : '') }}">
                <strong style="display: block; font-size: 0.8rem;">3. Unit Disewa</strong>
                <span style="font-size: 0.74rem;">Unit digunakan penyewa</span>
            </div>
            <div class="rk-step {{ $currentStep === 4 ? 'done' : '' }}">
                <strong style="display: block; font-size: 0.8rem;">4. Selesai &amp; Cair</strong>
                <span style="font-size: 0.74rem;">Dana masuk saldo Mitra</span>
            </div>
        </div>
    </section>

    <div class="rk-grid">
        {{-- KOLOM KIRI: Pembayaran atau Bukti Lunas --}}
        <section class="rk-card">
            @if (!$isPaid)
                <h2 class="rk-icon-row" style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="14" x="2" y="5" rx="2"/>
                        <line x1="2" x2="22" y1="10" y2="10"/>
                    </svg>
                    <span>Pilih Metode Pembayaran Rekber</span>
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 1.25rem;">
                    Dana tidak langsung dikirim ke Mitra, melainkan ditahan aman di Rekening Bersama CamHub sampai unit diterima dan transaksi selesai.
                </p>

                <form action="{{ route('bookings.pay', $kode) }}" method="POST" style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @csrf
                    <input type="hidden" name="from_page" value="rekber">

                    <label class="rk-method">
                        <span class="rk-icon-row">
                            <input type="radio" name="payment_method" value="QRIS CamHub Escrow" checked onchange="updateVaPreview('QRIS')">
                            <span>
                                <strong style="display: block; font-size: 0.9rem; color: #0f172a;">QRIS (Semua E-Wallet &amp; M-Banking)</strong>
                                <span style="font-size: 0.77rem; color: #64748b;">Verifikasi instan otomatis</span>
                            </span>
                        </span>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #16a34a;">Bebas Biaya</span>
                    </label>

                    <label class="rk-method">
                        <span class="rk-icon-row">
                            <input type="radio" name="payment_method" value="Virtual Account BNI" onchange="updateVaPreview('BNI')">
                            <span>
                                <strong style="display: block; font-size: 0.9rem; color: #0f172a;">Virtual Account BNI</strong>
                                <span style="font-size: 0.77rem; color: #64748b;">No. VA: 8808 2313 0200 32</span>
                            </span>
                        </span>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">Otomatis</span>
                    </label>

                    <label class="rk-method">
                        <span class="rk-icon-row">
                            <input type="radio" name="payment_method" value="Virtual Account BCA" onchange="updateVaPreview('BCA')">
                            <span>
                                <strong style="display: block; font-size: 0.9rem; color: #0f172a;">Virtual Account BCA</strong>
                                <span style="font-size: 0.77rem; color: #64748b;">No. VA: 3901 0812 3456 789</span>
                            </span>
                        </span>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">Otomatis</span>
                    </label>

                    <label class="rk-method">
                        <span class="rk-icon-row">
                            <input type="radio" name="payment_method" value="E-Wallet (DANA / ShopeePay / GoPay)" onchange="updateVaPreview('EWALLET')">
                            <span>
                                <strong style="display: block; font-size: 0.9rem; color: #0f172a;">E-Wallet (DANA / ShopeePay / GoPay)</strong>
                                <span style="font-size: 0.77rem; color: #64748b;">Konfirmasi instan via simulasi Rekber</span>
                            </span>
                        </span>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">Instan</span>
                    </label>

                    {{-- Info Rekening / Kode Bayar Simulasi --}}
                    <div id="va-preview-box" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; padding: 0.9rem 1rem; margin-top: 0.25rem; font-size: 0.83rem; color: #334155;">
                        <strong>Instruksi Simulasi:</strong> Pindai kode QRIS CamHub Escrow senilai <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>, lalu klik tombol konfirmasi di bawah.
                    </div>

                    <button type="submit" class="rk-icon-row"
                        style="width: 100%; justify-content: center; margin-top: 0.5rem; background: #2563eb; color: #ffffff; border: none; border-radius: 10px; padding: 0.9rem 1rem; font-size: 0.95rem; font-weight: 700; cursor: pointer;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Bayar &amp; Kunci Dana di Rekber (Rp {{ number_format($totalAmount, 0, ',', '.') }})</span>
                    </button>
                </form>
            @else
                <div style="text-align: center; padding: 1.25rem 0.5rem;">
                    <div style="width: 56px; height: 56px; margin: 0 auto 1rem; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <path d="m9 11 3 3L22 4"/>
                        </svg>
                    </div>
                    <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 0.4rem;">
                        {{ $isCompleted ? 'Transaksi Selesai & Dana Cair' : 'Pembayaran Lunas Terproteksi Rekber' }}
                    </h2>
                    <p style="font-size: 0.88rem; color: #64748b; max-width: 420px; margin: 0 auto 1.25rem; line-height: 1.6;">
                        @if ($isCompleted)
                            Unit telah dikembalikan dengan baik. Dana sebesar <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong> telah dilepaskan ke Saldo Siap Tarik Mitra.
                        @else
                            Dana sebesar <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong> saat ini terkunci aman di Rekening Bersama CamHub ({{ $booking->payment_method ?? 'Rekber CamHub' }}). Tunjukkan kode <strong>#{{ $kode }}</strong> saat pengambilan unit.
                        @endif
                    </p>
                    <a href="{{ route('home') }}" style="display: inline-block; background: #0f172a; color: #ffffff; padding: 0.7rem 1.25rem; border-radius: 10px; font-weight: 700; font-size: 0.88rem; text-decoration: none;">
                        Kembali ke Beranda
                    </a>
                </div>
            @endif
        </section>

        {{-- KOLOM KANAN: Rincian Pesanan --}}
        <aside class="rk-card">
            <h3 style="font-size: 1rem; font-weight: 800; color: #0f172a; margin: 0 0 1rem;">Rincian Pesanan &amp; Escrow</h3>

            <div class="rk-summary-row">
                <span>Kode Reservasi</span>
                <strong style="color: #2563eb;">#{{ $kode }}</strong>
            </div>
            <div class="rk-summary-row">
                <span>Penyewa</span>
                <strong>{{ $booking->customer_name ?? $booking->guest_name ?? 'Penyewa' }}</strong>
            </div>
            <div class="rk-summary-row">
                <span>Unit Kamera / Lensa</span>
                <strong>{{ $booking->product_name ?? ($booking->product->name ?? '-') }}</strong>
            </div>
            <div class="rk-summary-row">
                <span>Periode Sewa</span>
                <strong>{{ $startDate }} - {{ $endDate }}</strong>
            </div>
            <div class="rk-summary-row">
                <span>Tarif Sewa</span>
                <span>Rp {{ number_format($rentSubtotal, 0, ',', '.') }}</span>
            </div>
            <div class="rk-summary-row">
                <span>Biaya Admin Rekber</span>
                <span>Rp {{ number_format($adminFee, 0, ',', '.') }}</span>
            </div>
            @if (($booking->late_fee ?? 0) > 0)
                <div class="rk-summary-row" style="color: #dc2626;">
                    <span>Denda Keterlambatan</span>
                    <strong>Rp {{ number_format($booking->late_fee, 0, ',', '.') }}</strong>
                </div>
            @endif
            <div class="rk-summary-row" style="padding-top: 0.85rem; margin-top: 0.35rem; border-top: 2px solid #e2e8f0; color: #0f172a; font-size: 1rem;">
                <strong>Total Rekber</strong>
                <strong style="color: #2563eb;">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>
            </div>

            <div style="margin-top: 1.15rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 0.85rem; font-size: 0.8rem; color: #1e40af; line-height: 1.55;">
                <strong>Jaminan Keamanan CamHub:</strong> Dana hanya akan dicairkan ke Mitra setelah inspeksi pengembalian unit dinyatakan selesai.
            </div>
        </aside>
    </div>
</main>

<script>
function updateVaPreview(type) {
    const box = document.getElementById('va-preview-box');
    const total = "Rp {{ number_format($totalAmount, 0, ',', '.') }}";
    if (type === 'BNI') {
        box.innerHTML = '<strong>Virtual Account BNI:</strong> Transfer ke nomor <code>8808 2313 0200 32</code> a.n. <strong>PT CamHub Escrow Indonesia</strong> sebesar <strong>' + total + '</strong>.';
    } else if (type === 'BCA') {
        box.innerHTML = '<strong>Virtual Account BCA:</strong> Transfer ke nomor <code>3901 0812 3456 789</code> a.n. <strong>PT CamHub Escrow Indonesia</strong> sebesar <strong>' + total + '</strong>.';
    } else if (type === 'EWALLET') {
        box.innerHTML = '<strong>E-Wallet:</strong> Konfirmasi pembayaran DANA / ShopeePay / GoPay senilai <strong>' + total + '</strong> ke akun Rekber CamHub.';
    } else {
        box.innerHTML = '<strong>Instruksi Simulasi:</strong> Pindai kode QRIS CamHub Escrow senilai <strong>' + total + '</strong>, lalu klik tombol konfirmasi di bawah.';
    }
}
</script>
@endsection