@extends('layouts.app')

@section('title', 'Prestasi Saya')
@section('header-title', 'Daftar dan Status Prestasi Saya')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Prestasi Saya
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Daftar prestasi yang telah Anda unggah dan status verifikasinya.
        </p>
    </div>

    <a href="{{ route('mahasiswa.prestasi.create') }}"
       class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
        + Unggah Prestasi
    </a>
</div>

<div class="mb-5 rounded-xl border bg-white p-5">
    <p class="text-sm text-slate-500">Nama Mahasiswa</p>
    <p class="font-semibold text-slate-800">{{ $student->name }}</p>

    <p class="mt-3 text-sm text-slate-500">NIM</p>
    <p class="font-semibold text-slate-800">{{ $student->nim }}</p>
</div>

<div class="overflow-x-auto rounded-xl border bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">

        <thead class="bg-slate-50 text-left text-slate-600">
            <tr>
                <th class="px-4 py-3">No.</th>
                <th class="px-4 py-3">Nama Kegiatan</th>
                <th class="px-4 py-3">Jenis</th>
                <th class="px-4 py-3">Tingkat</th>
                <th class="px-4 py-3">Tanggal Unggah</th>
                <th class="px-4 py-3">Status Verifikasi</th>
                <th class="px-4 py-3">Dokumen</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">

            @forelse ($achievements as $achievement)

                <tr>
                    <td class="px-4 py-3">
                        {{ $achievements->firstItem() + $loop->index }}
                    </td>

                    <td class="px-4 py-3 font-medium text-slate-800">
                        {{ $achievement->activity_name }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $achievement->activity_type }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $achievement->level }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $achievement->created_at?->format('d-m-Y') ?? '-' }}
                    </td>

                    <td class="px-4 py-3">
                        @php
                            $statusClass = [
                                'Disetujui' => 'bg-green-100 text-green-800',
                                'Ditolak' => 'bg-red-100 text-red-800',
                                'Menunggu' => 'bg-amber-100 text-amber-800',
                            ][$achievement->status] ?? 'bg-slate-100 text-slate-700';
                        @endphp

                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                            {{ $achievement->status }}
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        {{ $achievement->documents->count() }} file
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7"
                        class="px-4 py-8 text-center text-slate-500">
                        Belum ada prestasi yang diunggah.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $achievements->links() }}
</div>

@endsection