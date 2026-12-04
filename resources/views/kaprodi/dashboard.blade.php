
@extends('layouts.app')

@section('title', 'Dashboard Kaprodi')
@section('header-title', 'Dashboard Kaprodi')

@section('content')
    <div class="flex flex-col gap-6">
        <section>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Kaprodi</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan pengelolaan prestasi mahasiswa.</p>
        </section>

        <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Total Prestasi', $totalPrestasi, 'Semua pengajuan', 'bg-blue-50 text-blue-800', 'trophy'],
                ['Total Mahasiswa', $totalMahasiswa, 'Mahasiswa terdaftar', 'bg-indigo-50 text-indigo-800', 'students'],
                ['Menunggu', $menunggu, 'Perlu verifikasi', 'bg-amber-50 text-amber-800', 'clock'],
                ['Disetujui', $disetujui, 'Terverifikasi', 'bg-green-50 text-green-800', 'check'],
            ] as [$label, $value, $description, $iconColor, $icon])
                <article class="flex min-h-36 flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <header class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-slate-600">{{ $label }}</span>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $iconColor }}" aria-hidden="true">
                            @if ($icon === 'trophy')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a4 4 0 0 0 4 4m7-6h3v2a4 4 0 0 1-4 4m-3 1v4m-4 3h8m-7-3h6"/></svg>
                            @elseif ($icon === 'students')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8"/></svg>
                            @elseif ($icon === 'clock')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                            @endif
                        </span>
                    </header>
                    <div class="flex items-end justify-between gap-3">
                        <p class="text-3xl font-bold tabular-nums text-slate-900">{{ number_format($value) }}</p>
                        <span class="text-right text-xs text-slate-500">{{ $description }}</span>
                    </div>
                </article>
            @endforeach
        </section>

        <section aria-label="Detail Prestasi dan Rekap" class="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-12">
            <article class="flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-7">
                <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Prestasi Terbaru</h2>
                        <p class="mt-1 text-sm text-slate-500">Daftar pengajuan prestasi mahasiswa terkini.</p>
                    </div>
                    <a href="{{ route('kaprodi.prestasi.index') }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        Lihat Semua
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </header>

                <div class="w-full flex-1 overflow-x-auto">
                    <table class="w-full min-w-[620px] border-collapse text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                            <tr>
                                <th scope="col" class="px-5 py-3">Mahasiswa</th>
                                <th scope="col" class="px-5 py-3">Kegiatan</th>
                                <th scope="col" class="px-5 py-3">Tingkat</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($prestasiTerbaru as $item)
                                @php($status = strtolower((string) $item->status))
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-900">{{ $item->student?->name ?? 'Mahasiswa tidak tersedia' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $item->student?->nim ?? '-' }}</p>
                                    </td>
                                    <td class="max-w-64 px-5 py-4 text-slate-700">
                                        <p class="line-clamp-2">{{ $item->activity_name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $item->start_date?->format('d/m/Y') ?? '-' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->level }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($status === 'disetujui')
                                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">{{ $item->status }}</span>
                                        @elseif ($status === 'ditolak')
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">{{ $item->status }}</span>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">{{ $item->status ?: 'Menunggu' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <span class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4zM8 9h8m-8 4h5"/></svg>
                                        </span>
                                        <p class="mt-3 font-semibold text-slate-800">Belum ada data prestasi</p>
                                        <p class="mt-1 text-sm text-slate-500">Pengajuan terbaru akan ditampilkan di tabel ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="flex h-full flex-col gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-5">
                <header class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Rekap Jenis Kegiatan</h2>
                        <p class="mt-1 text-sm text-slate-500">Distribusi prestasi yang telah disetujui.</p>
                    </div>
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 16v-5m4 5V7m4 9v-8m4 8v-4"/></svg>
                    </span>
                </header>

                @if ($statistikJenis->isNotEmpty())
                    <div class="flex flex-1 flex-col justify-center gap-5">
                        @foreach ($statistikJenis as $item)
                            @php($persentase = $disetujui > 0 ? min(100, ($item->total / $disetujui) * 100) : 0)
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                    <span class="font-medium text-slate-700">{{ $item->activity_type }}</span>
                                    <span class="tabular-nums text-slate-500">{{ number_format($item->total) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $item->activity_type }}: {{ number_format($persentase, 0) }} persen dari prestasi disetujui">
                                    <div class="h-full rounded-full bg-blue-800" style="width: {{ $persentase }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-1 flex-col items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-5 py-8 text-center">
                        <p class="font-semibold text-slate-800">Belum ada data kegiatan</p>
                        <p class="mt-1 text-sm text-slate-500">Rekap kategori muncul setelah prestasi disetujui.</p>
                    </div>
                @endif

                <footer class="flex flex-col gap-3 border-t border-slate-200 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-600">Total Dosen</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold tabular-nums text-slate-800">{{ number_format($totalDosen) }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-600">Data Ditolak</span>
                        <span class="rounded-full bg-red-50 px-3 py-1 font-semibold tabular-nums text-red-800">{{ number_format($ditolak) }}</span>
                    </div>
                </footer>
            </article>
        </section>
    </div>
@endsection
