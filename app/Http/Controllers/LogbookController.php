<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $totalLogbook = Logbook::count();
        $logbookPending = Logbook::where('status_verifikasi', 'pending')->count();
        $logbookDisetujui = Logbook::where('status_verifikasi', 'disetujui')->count();
        $logbookDitolak = Logbook::where('status_verifikasi', 'ditolak')->count();
        $query = Logbook::with(['magang.user.siswa']);

        if ($request->has('status') && $request->status !== null) {
            $query->where('status_verifikasi', $request->status);
        }

        $dataLogBook = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'total_logbook' => $totalLogbook,
            'logbook_pending' => $logbookPending,
            'logbook_disetujui' => $logbookDisetujui,
            'logbook_ditolak' => $logbookDitolak,
            'data_logbook' => $dataLogBook
        ]);
    }

    public function getByIdUser(int $id)
    {
        $id = (int) $id;
        $logbook = Logbook::with('magang.dudi')->whereHas('magang', function ($query) use ($id) {
            $query->where('user_id', $id);
        })->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil Mengambil Data Logbook',
            'data_logbook' => $logbook
        ]);
    }

    public function show($id)
    {
        $logbook = Logbook::find($id);
        if (!$logbook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Logbook tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil Mengambil Data Logbook',
            'data' => $logbook
        ]);
    }

    public function store(Request $request)
    {
        $logbook = Logbook::create($request->all());

        $logbook = Logbook::with('magang.dudi')->find($logbook->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Logbook',
            'data' => $logbook
        ]);
    }

    public function update(Request $request, $id)
    {
        $logbook = Logbook::find($id);

        if (!$logbook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Logbook tidak ditemukan'
            ]);
        }

        $logbook->update($request->all());
        $logbook->load('magang.user.siswa', 'magang.dudi');

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Logbook',
            'data' => $logbook
        ]);
    }

    public function destroy($id)
    {
        $logbook = Logbook::find($id);

        if (!$logbook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Logbook tidak ditemukan'
            ]);
        }

        $logbook->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan Data Logbook',
            'data' => $logbook
        ]);
    }
}
