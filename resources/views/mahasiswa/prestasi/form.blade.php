@extends('layouts.app')

@section('title', 'Unggah Prestasi')
@section('header-title', 'Form Unggah Prestasi')

@section('content')

@php
    $details = old('details', []);
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">
        Unggah Prestasi Baru
    </h2>
    <p class="mt-1 text-sm text-slate-500">
        Lengkapi informasi prestasi dan dokumen pendukung.
    </p>
</div>

<form method="POST"
      action="{{ route('mahasiswa.prestasi.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">

    @csrf

    {{-- IDENTITAS MAHASISWA --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-5 border-b pb-3 text-lg font-semibold">
            1. Identitas Mahasiswa
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama Mahasiswa
                </label>
                <input type="text"
                       value="{{ $student->name }}"
                       readonly
                       class="w-full rounded-lg border bg-slate-100 px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    NIM
                </label>
                <input type="text"
                       value="{{ $student->nim }}"
                       readonly
                       class="w-full rounded-lg border bg-slate-100 px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Angkatan
                </label>
                <input type="text"
                       value="{{ $student->cohort ?? '-' }}"
                       readonly
                       class="w-full rounded-lg border bg-slate-100 px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Program Studi
                </label>
                <input type="text"
                       value="{{ $student->study_program ?? '-' }}"
                       readonly
                       class="w-full rounded-lg border bg-slate-100 px-3 py-2">
            </div>

        </div>
    </section>

    {{-- INFORMASI KEGIATAN --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-5 border-b pb-3 text-lg font-semibold">
            2. Informasi Kegiatan
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Jenis Kegiatan *
                </label>

                <select name="activity_type" required
                        class="w-full rounded-lg border px-3 py-2">

                    <option value="">Pilih jenis kegiatan</option>

                    @foreach ([
                        'Lomba',
                        'Organisasi',
                        'Seminar',
                        'Workshop',
                        'Publikasi',
                        'Pengabdian'
                    ] as $type)

                        <option value="{{ $type }}"
                            @selected(old('activity_type') == $type)>
                            {{ $type }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama Kegiatan/Lomba *
                </label>

                <input type="text"
                       name="activity_name"
                       value="{{ old('activity_name') }}"
                       required
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Hasil/Capaian
                </label>

                <input type="text"
                       name="result"
                       value="{{ old('result') }}"
                       placeholder="Contoh: Juara 1"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Tingkat Prestasi *
                </label>

                <select name="level" required
                        class="w-full rounded-lg border px-3 py-2">

                    <option value="">Pilih tingkat</option>

                    @foreach ([
                        'Lokal',
                        'Regional',
                        'Nasional',
                        'Internasional'
                    ] as $level)

                        <option value="{{ $level }}"
                            @selected(old('level') == $level)>
                            {{ $level }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Kategori Kegiatan *
                </label>

                <input type="text"
                       name="category"
                       value="{{ old('category') }}"
                       placeholder="Akademik / Non-Akademik"
                       required
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Jenis Penyelenggara
                </label>

                <select name="organizer_type"
                        class="w-full rounded-lg border px-3 py-2">

                    <option value="">Pilih penyelenggara</option>

                    @foreach ([
                        'Dikti/Saintek',
                        'Non-Dikti/Saintek',
                        'Lainnya'
                    ] as $type)

                        <option value="{{ $type }}"
                            @selected(old('organizer_type') == $type)>
                            {{ $type }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama Lembaga Penyelenggara
                </label>

                <input type="text"
                       name="organizer_name"
                       value="{{ old('organizer_name') }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Pelaksanaan
                </label>

                <select name="implementation_mode"
                        class="w-full rounded-lg border px-3 py-2">

                    <option value="">Pilih pelaksanaan</option>

                    @foreach (['Online', 'Offline', 'Hybrid'] as $mode)

                        <option value="{{ $mode }}"
                            @selected(old('implementation_mode') == $mode)>
                            {{ $mode }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Tanggal Mulai
                </label>

                <input type="date"
                       name="start_date"
                       value="{{ old('start_date') }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Tanggal Selesai
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ old('end_date') }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Dosen Pembimbing
                </label>

                <select name="lecturer_id"
                        id="lecturer_id"
                        class="w-full rounded-lg border px-3 py-2">

                    <option value="">Tidak ada / Belum ditentukan</option>

                    @foreach ($lecturers as $lecturer)

                        <option value="{{ $lecturer->id }}"
                                data-nip="{{ $lecturer->nip }}"
                                data-nidn="{{ $lecturer->nidn }}"
                            @selected(old('lecturer_id') == $lecturer->id)>
                            {{ $lecturer->name }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    NIP/NIDN Dosen
                </label>

                <input type="text"
                       id="lecturer_identity"
                       readonly
                       class="w-full rounded-lg border bg-slate-100 px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium">
                    Link Informasi Kegiatan
                </label>

                <input type="url"
                       name="info_link"
                       value="{{ old('info_link') }}"
                       placeholder="https://..."
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium">
                    Deskripsi Kegiatan
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full rounded-lg border px-3 py-2">{{ old('description') }}</textarea>
            </div>

        </div>
    </section>

    {{-- DETAIL TAMBAHAN --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-2 text-lg font-semibold">
            3. Detail Tambahan Kegiatan
        </h3>

        <p class="mb-5 text-sm text-slate-500">
            Isi bagian yang sesuai dengan jenis kegiatan.
            Bagian yang tidak sesuai boleh dikosongkan.
        </p>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            @foreach ([
                'organization_name' => 'Nama Organisasi',
                'organization_period' => 'Periode Kepengurusan',
                'position' => 'Jabatan/Posisi',
                'organization_level' => 'Tingkat Organisasi',
                'event_place' => 'Tempat Kegiatan',
                'event_role' => 'Peran Peserta/Presenter/Moderator',
                'article_title' => 'Judul Artikel',
                'journal_name' => 'Nama Jurnal',
                'article_link' => 'Link Artikel',
                'journal_link' => 'Link Jurnal',
                'volume' => 'Volume',
                'publication_year' => 'Tahun Publikasi',
                'service_role' => 'Peran dalam Pengabdian',
                'service_target' => 'Sasaran Pengabdian',
            ] as $field => $label)

                <div>
                    <label class="mb-1 block text-sm font-medium">
                        {{ $label }}
                    </label>

                    <input type="text"
                           name="details[{{ $field }}]"
                           value="{{ old('details.'.$field, $details[$field] ?? '') }}"
                           class="w-full rounded-lg border px-3 py-2">
                </div>

            @endforeach

        </div>
    </section>

    {{-- DOKUMEN PENDUKUNG --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-2 text-lg font-semibold">
            4. Dokumen Pendukung
        </h3>

        <p class="mb-5 text-sm text-slate-500">
            Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB untuk setiap file.
        </p>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach ([
                'document_surat_tugas' => 'Surat Tugas',
                'document_surat_keputusan' => 'Surat Keputusan',
                'document_sertifikat' => 'Sertifikat',
                'document_poster' => 'Poster/Flyer',
                'document_dokumentasi' => 'Dokumentasi Kegiatan',
                'document_ppt' => 'PPT Presentasi',
                'document_artikel' => 'Artikel Ilmiah',
            ] as $field => $label)

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        {{ $label }}
                    </label>

                    <input type="file"
                           name="{{ $field }}"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full rounded-lg border p-2 text-sm">
                </div>

            @endforeach

        </div>
    </section>

    {{-- TOMBOL --}}
    <div class="flex flex-wrap gap-3">

        <button type="submit"
                class="rounded-lg bg-blue-700 px-6 py-3 font-semibold text-white hover:bg-blue-800">
            Unggah Prestasi
        </button>

        <a href="{{ route('mahasiswa.prestasi.index') }}"
           class="rounded-lg border bg-white px-6 py-3 font-semibold text-slate-700">
            Batal
        </a>

    </div>

</form>

<script>
    const lecturerSelect = document.getElementById('lecturer_id');
    const lecturerIdentity = document.getElementById('lecturer_identity');

    function updateLecturerIdentity() {
        const option = lecturerSelect.options[lecturerSelect.selectedIndex];

        const nip = option.dataset.nip || '';
        const nidn = option.dataset.nidn || '';

        lecturerIdentity.value = [
            nip ? 'NIP: ' + nip : '',
            nidn ? 'NIDN: ' + nidn : ''
        ].filter(Boolean).join(' / ');
    }

    lecturerSelect.addEventListener('change', updateLecturerIdentity);
    updateLecturerIdentity();
</script>

@endsection