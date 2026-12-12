<?php

namespace App\Http\Controllers;

use App\Models\Parkir;

class DashboardController extends Controller
{
    public function index()
    {
        $jenisList = ['Motor', 'Mobil', 'Truk', 'Bus'];
        $counts = Parkir::selectRaw('jenis_kendaraan, COUNT(*) as total')
            ->groupBy('jenis_kendaraan')
            ->pluck('total', 'jenis_kendaraan');

        $perJenis = [];
        foreach ($jenisList as $j) {
            $perJenis[] = $counts[$j] ?? 0;
        }

        $labels7 = [];
        $data7 = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = now()->subDays($i);
            $labels7[] = $tgl->format('d M');
            $data7[] = Parkir::whereDate('jam_masuk', $tgl)->count();
        }

        return view('dashboard', [
            'total'     => Parkir::count(),
            'aktif'     => Parkir::whereNull('jam_keluar')->count(),
            'selesai'   => Parkir::whereNotNull('jam_keluar')->count(),
            'hariIni'   => Parkir::whereDate('jam_masuk', today())->count(),
            'jenisList' => $jenisList,
            'perJenis'  => $perJenis,
            'labels7'   => $labels7,
            'data7'     => $data7,
            'terbaru'   => Parkir::latest('jam_masuk')->take(5)->get(),
        ]);
    }
}