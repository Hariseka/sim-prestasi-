
@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('header-title', 'Dashboard Dosen')

@section('content')

<div class="space-y-6">

    {{-- HEADER DASHBOARD --}}
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Dashboard Dosen
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Selamat datang di Sistem Informasi Manajemen Prestasi Mahasiswa.
            </p>
        </div>

        @if ($lecturer)
            <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3">
                <p class="text-xs text-blue-600">Dosen yang login</p>
                <p class="font-semibold text-blue-900">
                    {{ $lecturer->name }}
                </p>
            </div>
        @endif
    </div>

    {{-- INFORMASI JIKA AKUN BELUM TERHUBUNG --}}
    @if (!$lecturer)

        <div class="rounded-xl border border-orange-200 bg-orange-50 p-5">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚠️</span>

                <div>
                    <h3 class="font-bold text-orange-800">
                        Akun Dosen Belum Terhubung
                    </h3>

                    <p class="mt-1 text-sm leading-6 text-orange-700">
                        Akun yang sedang digunakan belum terhubung dengan
                        data dosen pada sistem. Silakan hubungi Kaprodi
                        untuk menghubungkan akun dengan data dosen.
                    </p>
                </div>
            </div>
        </div>

    @else

        {{-- KARTU STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL PRESTASI --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Prestasi
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ $totalPrestasi }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl">
                        🏆
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Seluruh prestasi yang ditugaskan kepada Anda
                </p>
            </div>

            {{-- MENUNGGU --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Menunggu
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-amber-600">
                            {{ $menunggu }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-2xl">
                        ⏳
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Prestasi yang masih menunggu proses
                </p>
            </div>

            {{-- DISETUJUI --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Disetujui
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-green-600">
                            {{ $disetujui }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-2xl">
                        ✓
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Prestasi yang telah disetujui
                </p>
            </div>

            {{-- DITOLAK --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Ditolak
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-red-600">
                            {{ $ditolak }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-2xl">
                        ✕
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Prestasi yang ditolak
                </p>
            </div>

        </div>

        {{-- TABEL PRESTASI --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-lg font-bold text-slate-800">
                    Daftar Prestasi Mahasiswa
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar prestasi mahasiswa yang ditugaskan kepada Anda.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Mahasiswa</th>
                            <th class="px-5 py-4">Nama Prestasi</th>
                            <th class="px-5 py-4">Tingkat</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                   
<tbody class="divide-y divide-slate-100">

    @forelse ($prestasi as $item)

        <tr class="hover:bg-slate-50">

            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                {{ $prestasi->firstItem() + $loop->index }}
            </td>

            <td class="px-5 py-4 font-medium text-slate-800">
                {{ $item->student?->name ?? '-' }}
            </td>

            <td class="px-5 py-4 text-slate-700">
                {{ $item->activity_name ?? '-' }}
            </td>

            <td class="px-5 py-4 text-slate-600">
                {{ $item->level ?? '-' }}
            </td>

            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                {{ $item->start_date?->format('d-m-Y') ?? '-' }}
            </td>

            <td class="whitespace-nowrap px-5 py-4">

                @php
                    $status = strtolower((string) $item->status);
                @endphp

                @if ($status === 'disetujui')
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Disetujui
                    </span>
                @elseif ($status === 'ditolak')
                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                        Ditolak
                    </span>
                @else
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                        {{ $item->status ?? 'Menunggu' }}
                    </span>
                @endif

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="6" class="px-5 py-10 text-center">
                <div class="text-3xl">📋</div>
                <p class="mt-3 font-medium text-slate-700">
                    Belum Ada Data Prestasi
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Belum terdapat prestasi mahasiswa yang ditugaskan kepada Anda.
                </p>
            </td>
        </tr>

    @endforelse

</tbody>


                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($prestasi->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $prestasi->links() }}
                </div>
            @endif

        </div>

    @endif

</div>

@endsection
