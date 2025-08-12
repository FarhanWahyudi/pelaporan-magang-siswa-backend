<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Magang;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MagangController extends Controller
{
    public function index(Request $request)
    {
        $totalSiswa = Magang::count();
        $totalSiswaAktif = Magang::where('status', 'aktif')->count();
        $totalSiswaSelesai = Magang::where('status', 'selesai')->count();
        $totalSiswaPending = Magang::where('status', 'pending')->count();
        $dataDudi = Dudi::all();
        $dataSiswa = Siswa::all();
        $query = Magang::with(['user.siswa', 'dudi']);

        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        $dataMagang = $query->get();

        return response()->json([
            'total_siswa' => $totalSiswa,
            'total_siswa_aktif' => $totalSiswaAktif,
            'total_siswa_selesai' => $totalSiswaSelesai,
            'total_siswa_pending' => $totalSiswaPending,
            'data_magang' => $dataMagang,
            'data_dudi' => $dataDudi,
            'data_siswa' => $dataSiswa
        ]);
    }

    public function show($id)
    {
        $magang = Magang::find($id);
        if (!$magang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Magang tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil Mengambil Data Magang',
            'data' => $magang
        ]);
    }

    public function store(Request $request)
    {
        $magang = Magang::create($request->all());
        $magang->load(['user.siswa', 'dudi']);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Magang',
            'data' => $magang
        ]);
    }

    public function update(Request $request, $id)
    {
        $magang = Magang::find($id);
        $magang->load(['user.siswa', 'dudi']);

        if (!$magang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Magang tidak ditemukan'
            ]);
        }

        $magang->update($request->all());
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Magang',
            'data' => $magang
        ]);
    }

    public function destroy($id)
    {
        $magang = Magang::find($id);

        if (!$magang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Magang tidak ditemukan'
            ]);
        }

        $magang->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Magang',
            'data' => $magang
        ]);
    }

    public function magangByUser(int $id)
    {
        $magang = Magang::where('user_id', $id)->with(['user.siswa', 'dudi'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Magang',
            'data' => $magang
        ]);
    }

    public function exportPdf()
    {
        $dataMagang = Magang::with(['user.siswa', 'dudi'])->get();

        $pdf = Pdf::loadView('pdf.magang', [
            'dataMagang' => $dataMagang
        ]);
        return $pdf->stream('Data Mahasiswa.pdf');
    }
}
