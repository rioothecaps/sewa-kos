<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Field;
use App\Models\Booking;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    public function index()
    {
        // Semua booking (admin)
        $bookings = Booking::with(['user', 'field'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        // Data untuk form
        $users = User::all();
        $fields = Field::all();

        // Durasi yang tersedia (dalam hari)
        $rentalDurations = [
            ['value' => 30,  'label' => '1 Bulan (30 Hari)'],
            ['value' => 180, 'label' => '6 Bulan (180 Hari)'],
            ['value' => 365, 'label' => '1 Tahun (365 Hari)'],
        ];

        return view('admin.bookings.create', compact('users', 'fields', 'rentalDurations'));
    }



public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'field_id'      => 'required|exists:fields,id',
        'date'          => 'required|date',
        'duration'      => 'required|in:30,180,365',
        'booking_name'  => 'required|string|max:255',
        'phone_number'  => 'required|string|max:20',
    ]);

    // Ambil data kos / field
    $field = Field::findOrFail($request->field_id);

    // Hitung total harga berdasarkan price_per_hour
    // Diasumsikan untuk rental: harga = price_per_hour * duration (hari)
    $pricePerDay = $field->price_per_hour ?? 0;

    // Hitung total harga
    $totalPrice = (int)$request->duration * (float)$pricePerDay;

    DB::beginTransaction();

    try {

        $expiredAt = Carbon::now()->addMinutes(30); // expired 30 menit

        // Simpan booking baru
        $booking = Booking::create([
            'user_id'       => auth()->id(),
            'field_id'      => $request->field_id,
            'date'          => $request->date,
            'duration'      => (int)$request->duration,
            'total_price'   => $totalPrice,
            'booking_name'  => $request->booking_name,
            'phone_number'  => $request->phone_number,
            'status'        => 'pending',
            'expired_at'    => $expiredAt,
        ]);

        DB::commit();

        // Redirect berdasarkan role
        if (auth()->user()->role === 'admin') {
            return redirect()
                ->route('admin.bookings.index')
                ->with('success', 'Booking berhasil dibuat!');
        }

        return redirect()
            ->route('user.administration.index')
            ->with('success', 'Booking berhasil dibuat!');

    } catch (\Throwable $e) {

        DB::rollBack();
        return back()
            ->withInput()
            ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan booking: '.$e->getMessage()]);
    }
}


    public function edit(Booking $booking)
    {
        // hanya admin atau pemilik booking
        if (Auth::id() !== $booking->user_id && Auth::user()->role !== 'admin') {
            return redirect()->route('admin.bookings.index')->with('error', 'Anda tidak punya izin mengedit booking ini.');
        }

        $fields = Field::all();
        $rentalDurations = [
            ['value' => 30,  'label' => '1 Bulan (30 Hari)'],
            ['value' => 180, 'label' => '6 Bulan (180 Hari)'],
            ['value' => 365, 'label' => '1 Tahun (365 Hari)'],
        ];

        return view('admin.bookings.edit', compact('booking', 'fields', 'rentalDurations'));
    }

    public function update(Request $request, Booking $booking)
    {
        // hanya admin atau pemilik
        if (Auth::id() !== $booking->user_id && Auth::user()->role !== 'admin') {
            return redirect()->route('admin.bookings.index')->with('error', 'Anda tidak punya izin update booking ini.');
        }

        $request->validate([
            'field_id'      => 'required|exists:fields,id',
            'date'          => 'required|date',
            'duration'      => 'required|in:30,180,365',
            'booking_name'  => 'required|string|max:255',
            'phone_number'  => 'required|string|max:20',
            'status'        => 'required|in:pending,confirmed,completed,canceled',
        ]);

        $field = Field::findOrFail($request->field_id);
        $pricePerDay = $field->price_per_day ?? $field->price ?? $field->price_per_hour ?? 0;
        $field = Field::findOrFail($request->field_id);
        $pricePerDay = $field->price_per_hour ?? 0;
        $totalPrice = (int)$request->duration * (float)$pricePerDay;
        try {
            $booking->update([
                'field_id'      => $request->field_id,
                'date'          => $request->date,
                'duration'      => (int)$request->duration,
                'total_price'   => $totalPrice,
                'booking_name'  => $request->booking_name,
                'phone_number'  => $request->phone_number,
                'status'        => $request->status,
            ]);

            // jika status berubah ke canceled ataupun completed, tidak ada jadwal untuk dikembalikan
            DB::commit();

            return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil diperbarui');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal mengupdate booking: '.$e->getMessage()]);
        }
    }

    public function destroy(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id && Auth::user()->role !== 'admin') {
            return redirect()->route('admin.bookings.index')->with('error', 'Anda tidak punya izin menghapus booking ini.');
        }

        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus');
    }

    // untuk halaman user: riwayat booking user yg login
    public function indexBookingsUser()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('field', 'payment')->get();

        foreach ($bookings as $booking) {
            if ($booking->payment && $booking->payment->status == 'paid') {
                $booking->expired_at_display = '-';
            } elseif ($booking->payment && $booking->payment->status == 'failed') {
                $booking->status = 'canceled';
                $booking->save();
                $booking->expired_at_display = 'Pembayaran Gagal';
            } elseif ($booking->payment && $booking->payment->status == 'checked') {
                $booking->expired_at_display = 'Mengecek Pembayaran';
            } else {
                if ($booking->status === 'confirmed') {
                    $booking->expired_at_display = '-';
                } elseif ($booking->expired_at && Carbon::parse($booking->expired_at) < now() && $booking->status === 'pending') {
                    $booking->status = 'canceled';
                    $booking->save();
                    $booking->expired_at_display = 'Expired';
                } else {
                    $booking->expired_at_display = $booking->expired_at ? Carbon::parse($booking->expired_at)->diffForHumans() : '-';
                }
            }
        }

        return view('user.administration.index', compact('bookings'));
    }

    public function cancel($bookingId)
    {
        $booking = Booking::find($bookingId);

        if (!$booking || $booking->user_id !== auth()->id()) {
            return redirect()->route('user.administration.index')->with('error', 'Booking tidak ditemukan atau Anda tidak berwenang.');
        }

        $booking->update(['status' => 'canceled']);
        return redirect()->route('user.administration.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    // Cancel via API (dipanggil JS ketika expired)
    public function cancelExpiredBooking($bookingId)
    {
        $booking = Booking::find($bookingId);
        if ($booking && $booking->status == 'pending') {
            $booking->update(['status' => 'canceled']);
        }
        return response()->json(['success' => true]);
    }

    // Dapatkan jadwal untuk field yang dipilih
    public function getSchedules(Request $request)
    {
        $fieldId = $request->query('field_id');
        if (!$fieldId) {
            return response()->json(['error' => 'Field ID is required'], 400);
        }

        $schedules = Schedule::where('field_id', $fieldId)
            ->where('is_available', true)
            ->get(['id', 'day', 'date', 'field_id']);

        return response()->json($schedules);
    }

    // Tampilkan landing page dengan detail jadwal
    public function showLandingPage()
    {
        $fields = Field::all();
        return view('landing-page.index', compact('fields'));
    }

    // Detail jadwal untuk view
    public function scheduleDetails($scheduleId)
    {
        $schedule = Schedule::with('field')->findOrFail($scheduleId);
        return response()->json($schedule);
    }
}
