<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Booking;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'required|string|max:100',
        ]);

        $keyword = $request->q;

        // Cari data pasien
        $pasien = Pasien::where(function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('nik', 'like', "%{$keyword}%")
                ->orWhere('no_hp', 'like', "%{$keyword}%");
        })->get();

        // Cari data dokter
        $dokter = Dokter::where(function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('spesialis', 'like', "%{$keyword}%");
        })->get();

        // Cari jadwal dokter
        $jadwal = JadwalDokter::with('dokter')
            ->where('hari', 'like', "%{$keyword}%")
            ->orWhereHas('dokter', function ($query) use ($keyword) {
                $query->where('nama', 'like', "%{$keyword}%");
            })->get();

        // Cari data booking
        $booking = Booking::with(['dokter', 'jadwalDokter'])
            ->where(function ($query) use ($keyword) {
                $query->where('nama_pasien', 'like', "%{$keyword}%")
                    ->orWhere('status', 'like', "%{$keyword}%")
                    ->orWhereHas('dokter', function ($q) use ($keyword) {
                        $q->where('nama', 'like', "%{$keyword}%");
                    });
            })->get();

        return view('admin.search', compact(
            'keyword',
            'pasien',
            'dokter',
            'jadwal',
            'booking'
        ));
    }
}
