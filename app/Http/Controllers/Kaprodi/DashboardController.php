<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Student;
use App\Models\Lecturer;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPrestasi = Achievement::count();

        $totalMahasiswa = Student::count();

        $totalDosen = Lecturer::count();

        $menunggu = Achievement::where('status', 'Menunggu')->count();

        $disetujui = Achievement::where('status', 'Disetujui')->count();

        $ditolak = Achievement::where('status', 'Ditolak')->count();

        $prestasiTerbaru = Achievement::with([
            'student',
            'lecturer',
        ])
            ->latest()
            ->take(8)
            ->get();

        $statistikJenis = Achievement::where('status', 'Disetujui')
            ->selectRaw(
                'activity_type, COUNT(*) as total'
            )
            ->groupBy('activity_type')
            ->orderByDesc('total')
            ->get();

        return view('kaprodi.dashboard', compact(
            'totalPrestasi',
            'totalMahasiswa',
            'totalDosen',
            'menunggu',
            'disetujui',
            'ditolak',
            'prestasiTerbaru',
            'statistikJenis'
        ));
    }
}
