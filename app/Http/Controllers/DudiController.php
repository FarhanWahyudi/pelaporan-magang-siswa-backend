<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Magang;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    public function index()
    {
        $totalDudi = Dudi::count();
        $totalSiswaMagang = Magang::where('status', 'aktif')->count();
        $averageSiswa = Dudi::withCount([
            'magangs as magang_aktif_count' => function ($query) {
                $query->where('status', 'aktif');
            }
        ])->get()->filter(function ($dudi) {
            return $dudi->magang_aktif_count > 0;
        })->avg('magang_aktif_count');
        $dudi = Dudi::withCount(['magangs as siswa_magang' => function ($query) {
            $query->where('status', 'aktif');
        }])->get();

        return response()->json([
            'total_dudi' => $totalDudi,
            'total_siswa_magang' => $totalSiswaMagang,
            'average_siswa' => $averageSiswa,
            'dudi' => $dudi
        ]);
    }

    public function show($id)
    {
        $dudi = Dudi::with(['magangs' => function ($query) {
            $query->where('status', 'aktif')
                ->with('user.siswa');
        }])
        ->whereHas('magangs', function ($query) {
            $query->where('status', 'aktif');
        })
        ->find($id);
        if (!$dudi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data dudi tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil Mengambil Data dudi',
            'data' => $dudi
        ]);
    }

    public function store(Request $request)
    {
        $dudi = Dudi::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data dudi',
            'data' => $dudi
        ]);
    }

    public function update(Request $request, $id)
    {
        $dudi = Dudi::find($id);

        if (!$dudi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Dudi tidak ditemukan'
            ]);
        }

        $dudi->update($request->all());
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Dudi',
            'data' => $dudi
        ]);
    }

    public function destroy($id)
    {
        $dudi = Dudi::find($id);

        if (!$dudi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Dudi tidak ditemukan'
            ]);
        }

        $dudi->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Dudi',
            'data' => $dudi
        ]);
    }
}
