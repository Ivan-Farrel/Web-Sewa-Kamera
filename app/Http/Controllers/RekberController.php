<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class RekberController extends Controller
{
    private function findBooking(string $code): Booking
    {
        $query = Booking::query();

        if (Schema::hasColumn('bookings', 'booking_code')) {
            $query->where('booking_code', $code);
            if (is_numeric($code)) {
                $query->orWhere('id', (int) $code);
            }
            return $query->firstOrFail();
        }

        return $query->findOrFail($code);
    }

    /**
     * Halaman Simulasi Pembayaran & Pelacakan Rekber (Bisa diakses Guest maupun Member)
     */
    public function show(string $code)
    {
        $booking = $this->findBooking($code);

        $totalAmount = (float) ($booking->total ?? $booking->total_price ?? $booking->daily_rate ?? 0);
        $adminFee = 5000;
        $rentSubtotal = max(0, $totalAmount - $adminFee);

        return view('rekber.show', compact('booking', 'totalAmount', 'adminFee', 'rentSubtotal'));
    }

    /**
     * Halaman Invoice Resmi (Cetak / Simpan PDF) untuk pesanan yang sudah Lunas
     */
    public function invoice(string $code)
    {
        $booking = $this->findBooking($code);

        $lateFee = (float) ($booking->late_fee ?? 0);
        $totalAmount = (float) ($booking->total ?? $booking->total_price ?? $booking->daily_rate ?? 0);
        $adminFee = 5000;
        $rentSubtotal = max(0, $totalAmount - $adminFee - $lateFee);

        return view('rekber.invoice', compact(
            'booking',
            'totalAmount',
            'adminFee',
            'lateFee',
            'rentSubtotal'
        ));
    }

    /**
     * Proses Pembayaran Rekber (dari Penyewa atau Konfirmasi Admin) -> Dana masuk Escrow Tertahan
     */
    public function pay(Request $request, string $code)
    {
        $booking = $this->findBooking($code);

        $method = $request->input('payment_method', 'Konfirmasi Manual Admin');

        if (Schema::hasColumn('bookings', 'status')) {
            $booking->status = 'Lunas (Siap Diambil / Dikirim)';
        }
        if (Schema::hasColumn('bookings', 'payment_method')) {
            $booking->payment_method = $method;
        }
        if (Schema::hasColumn('bookings', 'escrow_status')) {
            $booking->escrow_status = 'held';
        }
        if (Schema::hasColumn('bookings', 'paid_at')) {
            $booking->paid_at = now();
        }

        $booking->save();

        $kode = $booking->booking_code ?? $booking->id;

        if ($request->input('from_page') === 'rekber') {
            return redirect()->route('rekber.show', $kode)->with(
                'success',
                "Pembayaran #{$kode} via {$method} berhasil! Dana aman ditahan di Rekening Bersama CamHub."
            );
        }

        return back()->with(
            'success',
            "Pembayaran #{$kode} terkonfirmasi Lunas. Dana sekarang terkunci di Saldo Tertahan (Escrow) Mitra."
        );
    }

    /**
     * Mitra / Admin menandai unit sudah diserahkan ke penyewa -> Disewa (Aktif)
     */
    public function handover(Request $request, string $code)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['vendor', 'mitra', 'admin'])) {
            abort(403, 'Akses khusus Mitra atau Administrator.');
        }

        $booking = $this->findBooking($code);

        if (Schema::hasColumn('bookings', 'status')) {
            $booking->status = 'Disewa (Aktif)';
        }
        if (Schema::hasColumn('bookings', 'escrow_status')) {
            $booking->escrow_status = 'held';
        }

        $booking->save();

        $kode = $booking->booking_code ?? $booking->id;
        return back()->with('success', "Unit untuk pesanan #{$kode} berstatus Disewa (Aktif). Dana tetap aman di Rekber.");
    }

    /**
     * Konfirmasi Pengembalian Unit Utuh & Pencairan Escrow ke Saldo Siap Tarik Mitra
     */
    public function complete(Request $request, string $code)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['vendor', 'mitra', 'admin'])) {
            abort(403, 'Akses khusus Mitra atau Administrator.');
        }

        $booking = $this->findBooking($code);
        $lateFee = max(0, (int) $request->input('late_fee', 0));

        if (Schema::hasColumn('bookings', 'late_fee') && $lateFee > 0) {
            $booking->late_fee = $lateFee;
        }
        if (Schema::hasColumn('bookings', 'total') && $lateFee > 0) {
            $booking->total = (int) ($booking->total ?? 0) + $lateFee;
        }
        if (Schema::hasColumn('bookings', 'status')) {
            $booking->status = 'Selesai';
        }
        if (Schema::hasColumn('bookings', 'escrow_status')) {
            $booking->escrow_status = 'released';
        }
        if (Schema::hasColumn('bookings', 'completed_at')) {
            $booking->completed_at = now();
        }

        $booking->save();

        $kode = $booking->booking_code ?? $booking->id;
        $extraMsg = $lateFee > 0 ? ' (termasuk denda keterlambatan Rp ' . number_format($lateFee, 0, ',', '.') . ')' : '';

        return back()->with(
            'success',
            "Pengembalian unit #{$kode} selesai{$extraMsg}. Dana Rekber resmi cair ke Saldo Siap Tarik Mitra!"
        );
    }
}