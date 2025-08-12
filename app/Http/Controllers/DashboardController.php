<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Logbook;
use App\Models\Magang;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalDudi = Dudi::count();
        $totalSiswaMagang = Magang::where('status', 'aktif')->count();
        $logbookToday = Logbook::whereDate('created_at', Carbon::today())->count();
        $magangTerbaru = Magang::with('user.siswa')->latest()->with('user', 'dudi')->take(2)->get();
        $logbookTerbaru = Logbook::latest()->take(3)->get();
        $dudiAktif = Dudi::whereHas('magangs', function ($query) {
                        $query->where('status', 'aktif');
                    })->withCount(['magangs as total_siswa' => function ($query) {
                        $query->where('status', 'aktif');
                    }])->take(3)->get();
        $totalMagang = Magang::whereIn('status', ['aktif', 'pending'])->count();

        return response()->json([
            'total_siswa' => $totalSiswa,
            'total_dudi' => $totalDudi,
            'total_siswa_magang' => $totalSiswaMagang,
            'logbook_today' => $logbookToday,
            'magang_terbaru' => $magangTerbaru,
            'logbook_terbaru' => $logbookTerbaru,
            'dudi_aktif' => $dudiAktif,
            'siswa_aktif' => ($totalSiswaMagang / $totalMagang) * 100,
        ]);
    }
}
