
@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Data Dosen</h2>
        <p class="mt-1 text-sm text-slate-500">
            Daftar dosen pembimbing prestasi mahasiswa.
        </p>
    </div>

    <a href="{{ route('kaprodi.dosen.create') }}"
       class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white">
        + Tambah Dosen
    </a>
</div>

<div class="overflow-x-auto rounded-xl border bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-4">No.</th>
                <th class="p-4">Nama Dosen</th>
                <th class="p-4">NIP</th>
                <th class="p-4">NIDN</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lecturers as $index => $lecturer)
                <tr class="border-t">
                    <td class="p-4">{{ $lecturers->firstItem() + $index }}</td>
                    <td class="p-4 font-medium">{{ $lecturer->name }}</td>
                    <td class="p-4">{{ $lecturer->nip ?: '-' }}</td>
                    <td class="p-4">{{ $lecturer->nidn ?: '-' }}</td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('kaprodi.dosen.edit', $lecturer) }}"
                               class="rounded bg-blue-100 px-3 py-2 text-xs text-blue-700">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('kaprodi.dosen.destroy', $lecturer) }}"
                                  onsubmit="return confirm('Hapus dosen ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="rounded bg-red-100 px-3 py-2 text-xs text-red-700">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-slate-500">
                        Belum ada data dosen.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="border-t p-4">
        {{ $lecturers->links() }}
    </div>
</div>

@endsection
