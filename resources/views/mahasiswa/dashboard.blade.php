
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa - SIM Prestasi')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">
        Dashboard Mahasiswa
    </h2>

    <p class="mt-1 text-sm text-slate-500">
        Pantau perkembangan dan status prestasi Anda.
    </p>
</div>

@if (!$student)

    <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-800">
        <h3 class="font-semibold">Profil mahasiswa belum terhubung</h3>
        <p class="mt-2 text-sm">
            Akun Anda belum terhubung dengan data mahasiswa.
            Silakan hubungi Kaprodi untuk menghubungkan akun dengan NIM Anda.
        </p>
    </div>

@else

    <div class="mb-6 rounded-xl border bg-white p-5">
        <h3 class="text-lg font-semibold text-slate-800">
            Informasi Mahasiswa
        </h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs text-slate-500">Nama</p>
                <p class="mt-1 font-semibold">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">NIM</p>
                <p class="mt-1 font-semibold">{{ $student->nim }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Angkatan</p>
                <p class="mt-1 font-semibold">{{ $student->cohort ?: '-' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Program Studi</p>
                <p class="mt-1 font-semibold">
                    {{ $student->study_program ?: '-' }}
                </p>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        @foreach ([
            ['Total Prestasi', $total, 'blue'],
            ['Menunggu', $menunggu, 'amber'],
            ['Disetujui', $disetujui, 'green'],
            ['Ditolak', $ditolak, 'red'],
        ] as $card)

            <div class="rounded-xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $card[0] }}</p>

                <p class="mt-3 text-3xl font-bold
                    @if($card[2] === 'green') text-green-700
                    @elseif($card[2] === 'amber') text-amber-600
                    @elseif($card[2] === 'red') text-red-600
                    @else text-blue-700
                    @endif">
                    {{ number_format($card[1]) }}
                </p>
            </div>

        @endforeach

    </div>

    <section class="mt-6 overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="border-b p-5">
            <h3 class="text-lg font-semibold text-slate-800">
                Riwayat dan Status Prestasi Saya
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Status akan berubah sesuai hasil verifikasi oleh pengelola.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Kegiatan</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Tingkat</th>
                        <th class="p-4">Hasil</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Dokumen</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($achievements as $index => $item)

                        <tr class="border-t">

                            <td class="p-4">
                                {{ $achievements->firstItem() + $index }}
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->activity_name }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $item->organizer_name ?: '-' }}
                                </p>
                            </td>

                            <td class="p-4">
                                {{ $item->activity_type }}
                            </td>

                            <td class="p-4">
                                {{ $item->level }}
                            </td>

                            <td class="p-4">
                                {{ $item->result ?: '-' }}
                            </td>

                            <td class="p-4">
                                {{ $item->start_date?->format('d/m/Y') ?: '-' }}
                            </td>

                            <td class="p-4">

                                @if ($item->status === 'Disetujui')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Disetujui
                                    </span>

                                @elseif ($item->status === 'Ditolak')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Ditolak
                                    </span>

                                @else
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                        Menunggu
                                    </span>
                                @endif

                            </td>

                            <td class="p-4">
                                @forelse ($item->documents as $document)

                                    <a href="{{ asset('storage/'.$document->file_path) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mb-1 block text-xs text-blue-700 underline">
                                        {{ $document->document_type }}
                                    </a>

                                @empty
                                    <span class="text-xs text-slate-400">Belum tersedia</span>
                                @endforelse
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-500">
                                Belum ada data prestasi yang tercatat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t p-4">
            {{ $achievements->links() }}
        </div>

    </section>

@endif

@endsection
