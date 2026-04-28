<?php

namespace App\Http\Controllers;

use App\Models\Standup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StandupController extends Controller
{
    // Menampilkan laporan harian (Admin melihat semua, User melihat miliknya)
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // Admin melihat semua laporan hari ini
            $standups = Standup::with('user')->where('date', now()->toDateString())->latest()->get();
        } else {
            // User melihat riwayat laporannya sendiri
            $standups = Standup::where('user_id', Auth::id())->latest()->get();
        }

        return view('standups.index', compact('standups'));
    }

    // Menyimpan laporan baru
    public function store(Request $request)
    {
        $request->validate([
            'completed' => 'required|string',
            'plans' => 'required|string',
            'blockers' => 'nullable|string',
        ]);

        // Cek apakah sudah lapor hari ini
        $exists = Standup::where('user_id', Auth::id())
            ->where('date', now()->toDateString())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengirim laporan untuk hari ini.');
        }

        Standup::create([
            'user_id' => Auth::id(),
            'date' => now()->toDateString(),
            'completed' => $request->completed,
            'plans' => $request->plans,
            'blockers' => $request->blockers,
        ]);

        return back()->with('success', 'Laporan harian berhasil dikirim!');
    }
}
