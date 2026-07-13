<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalDokumen = Dokumen::where('user_id', $userId)->count();

        $draft = Dokumen::where('user_id', $userId)
            ->where('status', 'Draft')
            ->count();

        $menunggu = Dokumen::where('user_id', $userId)
            ->where('status', 'Menunggu')
            ->count();

        $aktif = Dokumen::where('user_id', $userId)
            ->where('status', 'Aktif')
            ->count();

        $dokumenTerbaru = Dokumen::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'totalDokumen',
            'draft',
            'menunggu',
            'aktif',
            'dokumenTerbaru'
        ));
    }
}