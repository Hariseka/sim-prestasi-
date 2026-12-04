
	@extends('layouts.app')

@section('title', 'Data Prestasi')

@section('content')

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Data Prestasi Mahasiswa
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Mengelola seluruh data prestasi mahasiswa.
            </p>
        </div>

        
    </div>

    <form method="GET" action="{{ route('kaprodi.prestasi.index') }}"
          class="mb-5 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 md:grid-cols-5">

        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama, NIM, kegiatan..."
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-2"
        >

        <select name="activity_type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Jenis</option>
            @foreach (['Lomba','Organisasi','Seminar','Workshop','Publikasi','Pengabdian'] as $type)
                <option value="{{ $type }}" @selected(request('activity_type') == $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>

        <select name="level" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Tingkat</option>
            @foreach (['Lokal','Regional','Nasional','Internasional'] as $level)
                <option value="{{ $level }}" @selected(request('level') == $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>

        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach (['Menunggu','Disetujui','Ditolak'] as $status)
                <option value="{{ $status }}" @selected(request('status') == $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <div class="flex gap-2 md:col-span-5">
            <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white">
                Terapkan Filter
            </button>

            <a href="{{ route('kaprodi.prestasi.index') }}"
               class="rounded-lg border px-5 py-2 text-sm text-slate-600">
                Reset
            </a>
        </div>

    </form>

    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Mahasiswa</th>
                        <th class="p-4">Kegiatan</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Tingkat</th>
                        <th class="p-4">Hasil</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Dokumen</th>
                        <th class="p-4">Aksi</th>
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
                                    {{ $item->student->name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $item->student->nim }}
                                </p>
                            </td>

                            <td class="p-4">
                                <p class="font-medium">{{ $item->activity_name }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $item->organizer_name }}
                                </p>
                            </td>

                            <td class="p-4">{{ $item->activity_type }}</td>
                            <td class="p-4">{{ $item->level }}</td>
                            <td class="p-4">{{ $item->result ?: '-' }}</td>

                            <td class="p-4">
                                @php
                                    $statusColor = match ($item->status) {
                                        'Disetujui' => 'bg-green-100 text-green-700',
                                        'Ditolak' => 'bg-red-100 text-red-700',
                                        default => 'bg-amber-100 text-amber-700',
                                    };
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs {{ $statusColor }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="p-4">
                                {{ $item->documents->count() }} file
                            </td>

                            <td class="p-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('kaprodi.prestasi.edit', $item) }}"
                                       class="rounded bg-blue-100 px-3 py-2 text-xs font-medium text-blue-700">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('kaprodi.prestasi.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus data prestasi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="rounded bg-red-100 px-3 py-2 text-xs font-medium text-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-slate-500">
                                Belum ada data prestasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t p-4">
            {{ $achievements->links() }}
        </div>
    </div>

@endsection
