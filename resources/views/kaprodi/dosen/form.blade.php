@extends('layouts.app')

@section('title', isset($lecturer) && $lecturer ? 'Edit Dosen' : 'Tambah Dosen')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">
        {{ $lecturer ? 'Edit Data Dosen' : 'Tambah Dosen' }}
    </h2>
</div>

<form method="POST"
      action="{{ $lecturer
          ? route('kaprodi.dosen.update', $lecturer)
          : route('kaprodi.dosen.store') }}"
      class="max-w-2xl space-y-5 rounded-xl border bg-white p-6">

    @csrf

    @if ($lecturer)
        @method('PUT')
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Nama Dosen *</label>
        <input type="text" name="name" required
               value="{{ old('name', $lecturer?->name) }}"
               class="w-full rounded-lg border px-3 py-2">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">NIP</label>
        <input type="text" name="nip"
               value="{{ old('nip', $lecturer?->nip) }}"
               class="w-full rounded-lg border px-3 py-2">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">NIDN</label>
        <input type="text" name="nidn"
               value="{{ old('nidn', $lecturer?->nidn) }}"
               class="w-full rounded-lg border px-3 py-2">
    </div>

    <div class="flex gap-3">
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white">
            Simpan
        </button>

        <a href="{{ route('kaprodi.dosen.index') }}"
           class="rounded-lg border px-5 py-3">
            Batal
        </a>
    </div>

</form>

@endsection
