<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Menampilkan formulir booking
    public function create($dokter)
    {
        $dokter = Dokter::with('jadwalDokter')->findOrFail($dokter);

        return view('user.booking.create', compact('dokter'));
    }

    // Menyimpan booking
    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'jadwal_dokter_id' => 'required|exists:jadwal_dokters,id',
            'nama_pasien' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'keluhan' => 'nullable|string',
        ]);

        $jadwal = JadwalDokter::findOrFail($request->jadwal_dokter_id);

        // Memastikan jadwal sesuai dengan dokter yang dipilih
        if ($jadwal->dokter_id != $request->dokter_id) {
            return back()->withErrors([
                'jadwal_dokter_id' => 'Jadwal tidak sesuai dengan dokter yang dipilih.'
            ])->withInput();
        }

        // Memeriksa apakah jadwal sudah memiliki booking pada tanggal yang sama
        $bookingAda = Booking::where('dokter_id', $request->dokter_id)
            ->where('jadwal_dokter_id', $request->jadwal_dokter_id)
            ->where('tanggal_booking', $request->tanggal_booking)
            ->whereIn('status', ['Menunggu', 'Dikonfirmasi'])
            ->exists();

        if ($bookingAda) {
            return back()->withErrors([
                'jadwal_dokter_id' => 'Maaf, jadwal dokter pada tanggal tersebut sudah terisi.'
            ])->withInput();
        }

        Booking::create([
            'user_id' => Auth::id(),
            'dokter_id' => $request->dokter_id,
            'jadwal_dokter_id' => $request->jadwal_dokter_id,
            'nama_pasien' => $request->nama_pasien,
            'no_hp' => $request->no_hp,
            'tanggal_booking' => $request->tanggal_booking,
            'keluhan' => $request->keluhan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('booking.riwayat')
            ->with('success', 'Booking dokter berhasil dikirim.');
    }

    // Menampilkan riwayat booking pengunjung
    public function riwayat()
    {
        $dataBooking = Booking::with(['dokter', 'jadwalDokter'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.booking.riwayat', compact('dataBooking'));
    }

    // Menampilkan semua booking untuk Admin
    public function index()
    {
        $dataBooking = Booking::with(['user', 'dokter', 'jadwalDokter'])
            ->latest()
            ->get();

        return view('admin.booking.index', compact('dataBooking'));
    }

    //Memperbarui status booking
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'=>'required|in:Menunggu,Dikonfirmasi,Ditolak',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status'=>$request->status,
        ]);

         return redirect()->route('admin.booking.index')
            ->with('success', 'status booking berhasil diperbarui.');
    }
}