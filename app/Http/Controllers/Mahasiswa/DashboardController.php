<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()
            ->student;

        $achievements = $student
            ? $student->achievements()
                ->with(['lecturer', 'documents'])
                ->latest()
                ->paginate(10)
            : null;

        $total = $student
            ? $student->achievements()->count()
            : 0;

        $menunggu = $student
            ? $student->achievements()
                ->where('status', 'Menunggu')
                ->count()
            : 0;

        $disetujui = $student
            ? $student->achievements()
                ->where('status', 'Disetujui')
                ->count()
            : 0;

        $ditolak = $student
            ? $student->achievements()
                ->where('status', 'Ditolak')
                ->count()
            : 0;

        return view('mahasiswa.dashboard', compact(
            'student',
            'achievements',
            'total',
            'menunggu',
            'disetujui',
            'ditolak'
        ));
    }
}
