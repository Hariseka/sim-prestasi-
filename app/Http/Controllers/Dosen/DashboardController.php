<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Mengambil data dosen berdasarkan akun yang login.
        $lecturer = $request->user()->lecturer;

        // Jika akun belum terhubung dengan data dosen.
        if (!$lecturer) {
            return view('kaprodi.dosen.dashboard', [
                'lecturer' => null,
                'prestasi' => collect(),
                'totalPrestasi' => 0,
                'menunggu' => 0,
                'disetujui' => 0,
                'ditolak' => 0,
            ]);
        }

        // Mengambil prestasi yang ditugaskan kepada dosen tersebut.
        $query = $lecturer->achievements();

        $totalPrestasi = (clone $query)->count();

        $menunggu = (clone $query)
            ->where('status', 'Menunggu')
            ->count();

        $disetujui = (clone $query)
            ->where('status', 'Disetujui')
            ->count();

        $ditolak = (clone $query)
            ->where('status', 'Ditolak')
            ->count();

        $prestasi = $lecturer->achievements()
            ->with('student')
            ->latest()
            ->paginate(10);

        return view('kaprodi.dosen.dashboard', compact(
            'lecturer',
            'prestasi',
            'totalPrestasi',
            'menunggu',
            'disetujui',
            'ditolak'
        ));
    }
}
