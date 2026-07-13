<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Setting;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::count();

        $totalDokumen = Dokumen::count();

        $totalBarcode = Dokumen::whereNotNull('barcode')->count();

        $totalDraft = Dokumen::where('status', 'Draft')->count();

        $dokumenTerbaru = Dokumen::with('user')
            ->latest()
            ->take(5)
            ->get();

        $userTerbaru = User::latest()
            ->take(5)
            ->get();

        $setting = Setting::first();

        return view('dashboard', compact(
            'totalUser',
            'totalDokumen',
            'totalBarcode',
            'totalDraft',
            'dokumenTerbaru',
            'userTerbaru',
            'setting'
        ));
    }
}