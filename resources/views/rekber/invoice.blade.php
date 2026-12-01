<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->booking_code ?? $booking->id }} - CamHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 2rem 1rem 3.5rem;
            background: #f1f5f9;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #0f172a;
        }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 1.25rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0.65rem 1.15rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-back {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .btn-print {
            background: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
        .invoice-paper {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            position: relative;
            overflow: hidden;
        }
        .inv-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
        .brand-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .stamp {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.42rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border: 2px solid currentColor;
        }
        .stamp-paid {
            color: #15803d;
            background: #f0fdf4;
        }
        .stamp-unpaid {
            color: #b45309;
            background: #fffbeb;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 640px) {
            .invoice-paper {
                padding: 1.5rem;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
        .label-xs {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #64748b;
            margin: 0 0 0.4rem;
        }
        .info-line {
            margin: 0.2rem 0;
            font-size: 0.88rem;
            color: #334155;
            line-height: 1.5;
        }
        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            font-size: 0.88rem;
        }
        .inv-table th {
            text-align: left;
            padding: 0.75rem 0.85rem;
            background: #f8fafc;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .inv-table td {
            padding: 0.9rem 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .text-right {
            text-align: right !important;
        }
        .totals-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 0.5rem;
        }
        .totals-box {
            width: 100%;
            max-width: 340px;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 0.45rem 0;
            font-size: 0.88rem;
            color: #475569;
        }
        .totals-grand {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0 0.2rem;
            margin-top: 0.4rem;
            border-top: 2px solid #0f172a;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0f172a;
        }
        .escrow-banner {
            margin-top: 1.75rem;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 1rem 1.15rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.82rem;
            color: #1e40af;
            line-height: 1.55;
        }
        .inv-footer {
            margin-top: 2rem;
            padding-top: 1.25rem;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: 0.78rem;
            color: #64748b;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .invoice-paper {
                box-shadow: none;
                border: none;
                border-radius: 0;
                max-width: 100%;
                padding: 0.5cm;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
@php
    $kode = $booking->booking_code ?? $booking->id;
    $invoiceNo = 'INV-' . strtoupper(str_replace('CH-', '', (string) $kode));
    $statusText = (string) ($booking->status ?? 'Menunggu verifikasi jaminan');
    $statusLower = strtolower($statusText);

    $isCompleted = str_contains($statusLower, 'selesai') || $statusLower === 'completed';
    $isPaid = $isCompleted
        || str_contains($statusLower, 'lunas')
        || str_contains($statusLower, 'disewa')
        || str_contains($statusLower, 'aktif')
        || str_contains($statusLower, 'paid');

    $customerName = $booking->customer_name ?? $booking->guest_name ?? ($booking->user->name ?? 'Penyewa');
    $customerPhone = $booking->customer_phone ?? $booking->guest_phone ?? '-';
    $customerAddress = $booking->address ?? $booking->delivery_address ?? $booking->customer_address ?? '-';
    $pickupMethod = $booking->delivery_method ?? $booking->pickup_method ?? 'Ambil di Lokasi (Pickup)';
    $productName = $booking->product_name ?? ($booking->product->name ?? 'Unit Kamera CamHub');
    $paymentMethod = $booking->payment_method ?? 'QRIS / Virtual Account Rekber CamHub';

    $startDate = !empty($booking->start_date) ? date('d M Y', strtotime($booking->start_date)) : '-';
    $endDate = !empty($booking->end_date) ? date('d M Y', strtotime($booking->end_date)) : '-';
    $issuedDate = !empty($booking->paid_at)
        ? date('d M Y, H:i', strtotime($booking->paid_at)) . ' WIB'
        : (!empty($booking->created_at) ? date('d M Y, H:i', strtotime($booking->created_at)) . ' WIB' : date('d M Y, H:i') . ' WIB');
@endphp

    {{-- Bar Aksi Atas (Otomatis hilang saat diprint / Save as PDF) --}}
    <div class="toolbar">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('bookings.success', $kode) }}" class="btn btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
            <span>Kembali</span>
        </a>

        <button type="button" onclick="window.print()" class="btn btn-print">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect width="12" height="8" x="6" y="14"/>
            </svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    {{-- Lembar Invoice --}}
    <article class="invoice-paper">
        <header class="inv-header">
            <div>
                <div class="brand-row">
                    <span class="brand-mark">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                            <circle cx="12" cy="13" r="3"/>
                        </svg>
                    </span>
                    <span>CamHub</span>
                </div>
                <p style="margin: 0.45rem 0 0; font-size: 0.82rem; color: #64748b; line-height: 1.5;">
                    Platform Marketplace &amp; Persewaan Kamera<br>
                    Kediri, Jawa Timur · Rekening Bersama (Escrow) Resmi
                </p>
            </div>

            <div style="text-align: right;">
                <p class="label-xs" style="margin-bottom: 0.25rem;">Bukti Pembayaran Resmi</p>
                <h1 style="margin: 0 0 0.5rem; font-size: 1.35rem; font-weight: 800; color: #0f172a;">{{ $invoiceNo }}</h1>
                @if ($isPaid)
                    <span class="stamp stamp-paid">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                        <span>LUNAS · REKBER AKTIF</span>
                    </span>
                @else
                    <span class="stamp stamp-unpaid">MENUNGGU PEMBAYARAN</span>
                @endif
            </div>
        </header>

        <section class="info-grid">
            <div>
                <p class="label-xs">Ditagihkan Kepada (Penyewa)</p>
                <p class="info-line" style="font-weight: 700; color: #0f172a; font-size: 0.96rem;">{{ $customerName }}</p>
                <p class="info-line">No. HP / WA: {{ $customerPhone }}</p>
                <p class="info-line">Alamat / Domisili: {{ $customerAddress }}</p>
                <p class="info-line">Jaminan Identitas: <strong>{{ !empty($booking->ktp_photo) ? 'KTP Terlampir & Terverifikasi' : 'Sesuai Prosedur Toko' }}</strong></p>
            </div>

            <div>
                <p class="label-xs">Informasi Transaksi</p>
                <p class="info-line">Kode Booking: <strong style="color: #2563eb;">#{{ $kode }}</strong></p>
                <p class="info-line">Tanggal Terbit: <strong>{{ $issuedDate }}</strong></p>
                <p class="info-line">Metode Bayar: <strong>{{ $paymentMethod }}</strong></p>
                <p class="info-line">Pengambilan: <strong>{{ $pickupMethod }}</strong></p>
                <p class="info-line">Status Pesanan: <strong>{{ $statusText }}</strong></p>
            </div>
        </section>

        <table class="inv-table">
            <thead>
                <tr>
                    <th>Deskripsi Unit &amp; Layanan</th>
                    <th>Periode Sewa</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong style="color: #0f172a;">{{ $productName }}</strong><br>
                        <span style="font-size: 0.8rem; color: #64748b;">Sewa perlengkapan kamera &amp; proteksi Rekening Bersama CamHub</span>
                    </td>
                    <td style="white-space: nowrap;">
                        {{ $startDate }} s/d {{ $endDate }}
                    </td>
                    <td class="text-right" style="font-weight: 600; white-space: nowrap;">
                        Rp {{ number_format($rentSubtotal, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong style="color: #0f172a;">Biaya Administrasi &amp; Proteksi Rekber</strong><br>
                        <span style="font-size: 0.8rem; color: #64748b;">Biaya layanan tetap sistem Escrow CamHub</span>
                    </td>
                    <td>Per Transaksi</td>
                    <td class="text-right" style="font-weight: 600; white-space: nowrap;">
                        Rp {{ number_format($adminFee, 0, ',', '.') }}
                    </td>
                </tr>
                @if ($lateFee > 0)
                    <tr>
                        <td>
                            <strong style="color: #dc2626;">Denda Keterlambatan (Overtime)</strong><br>
                            <span style="font-size: 0.8rem; color: #64748b;">Biaya keterlambatan pengembalian unit</span>
                        </td>
                        <td>Tambahan</td>
                        <td class="text-right" style="font-weight: 700; color: #dc2626; white-space: nowrap;">
                            Rp {{ number_format($lateFee, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <div class="totals-wrap">
            <div class="totals-box">
                <div class="totals-row">
                    <span>Subtotal Sewa</span>
                    <span>Rp {{ number_format($rentSubtotal, 0, ',', '.') }}</span>
                </div>
                <div class="totals-row">
                    <span>Biaya Admin Rekber</span>
                    <span>Rp {{ number_format($adminFee, 0, ',', '.') }}</span>
                </div>
                @if ($lateFee > 0)
                    <div class="totals-row" style="color: #dc2626;">
                        <span>Denda Keterlambatan</span>
                        <span>Rp {{ number_format($lateFee, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="totals-grand">
                    <span>Total Dibayar</span>
                    <span style="color: #2563eb;">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="escrow-banner">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
            <div>
                <strong>Tunjukkan Invoice &amp; Kode #{{ $kode }} saat pengambilan unit.</strong><br>
                @if ($isCompleted)
                    Transaksi ini telah selesai dan dana Rekber telah dicairkan ke saldo Mitra CamHub.
                @elseif ($isPaid)
                    Pembayaran kamu telah diverifikasi Lunas dan dana ditahan aman di Rekening Bersama (Escrow) CamHub hingga unit dikembalikan dalam kondisi baik.
                @else
                    Harap selesaikan pembayaran melalui sistem Rekber CamHub agar invoice ini berstatus Lunas.
                @endif
            </div>
        </div>

        <footer class="inv-footer">
            <span>Dokumen ini diterbitkan secara otomatis oleh sistem CamHub dan sah tanpa tanda tangan basah.</span>
            <strong>camhub.local · #{{ $kode }}</strong>
        </footer>
    </article>
</body>
</html>