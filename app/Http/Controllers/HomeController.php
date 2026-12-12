<?php

namespace App\Http\Controllers;

use App\Models\Parkir;

class HomeController extends Controller
{
    public function index()
    {
        $counts = Parkir::selectRaw('jenis_kendaraan, COUNT(*) as total')
            ->groupBy('jenis_kendaraan')
            ->pluck('total', 'jenis_kendaraan');

        return view('home', [
            'total'    => Parkir::count(),
            'aktif'    => Parkir::whereNull('jam_keluar')->count(),
            'selesai'  => Parkir::whereNotNull('jam_keluar')->count(),
            'perJenis' => [
                'Motor' => $counts['Motor'] ?? 0,
                'Mobil' => $counts['Mobil'] ?? 0,
                'Truk'  => $counts['Truk'] ?? 0,
                'Bus'   => $counts['Bus'] ?? 0,
            ],
            'parkir'   => Parkir::latest('jam_masuk')->take(12)->get(),
        ]);
    }
}