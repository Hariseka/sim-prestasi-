
@extends('layouts.app')

@section('title', isset($achievement) && $achievement ? 'Edit Prestasi' : 'Unggah Prestasi')

@section('content')

@php
    $isEdit = isset($achievement) && $achievement;
    $details = old('details', $achievement?->details ?? []);
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">
        {{ $isEdit ? 'Edit Data Prestasi' : 'Unggah Prestasi Baru' }}
    </h2>

    <p class="mt-1 text-sm text-slate-500">
        Lengkapi identitas mahasiswa, informasi kegiatan, dan dokumen pendukung.
    </p>
</div>

<form method="POST"
      action="{{ $isEdit
          ? route('kaprodi.prestasi.update', $achievement)
          : route('kaprodi.prestasi.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- IDENTITAS MAHASISWA --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-5 border-b pb-3 text-lg font-semibold text-slate-800">
            1. Identitas Mahasiswa
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div>
                <label class="mb-1 block text-sm font-medium">Nama Mahasiswa *</label>
                <input type="text" name="student_name" required
                       value="{{ old('student_name', $achievement?->student?->name) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">NIM *</label>
                <input type="text" name="nim" required
                       value="{{ old('nim', $achievement?->student?->nim) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Angkatan</label>
                <input type="text" name="cohort"
                       value="{{ old('cohort', $achievement?->student?->cohort) }}"
                       class="w-full rounded-lg border px-3 py-2"
                       placeholder="Contoh: 2023">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Program Studi</label>
                <input type="text" name="study_program"
                       value="{{ old('study_program', $achievement?->student?->study_program) }}"
                       class="w-full rounded-lg border px-3 py-2"
                       placeholder="Pendidikan Teknologi Informasi">
            </div>

        </div>
    </section>

    {{-- INFORMASI KEGIATAN --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-5 border-b pb-3 text-lg font-semibold text-slate-800">
            2. Informasi Kegiatan
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div>
                <label class="mb-1 block text-sm font-medium">Jenis Kegiatan *</label>

                <select name="activity_type" id="activity_type" required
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
                            @selected(old('activity_type', $achievement?->activity_type) == $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama Kegiatan/Lomba *</label>
                <input type="text" name="activity_name" required
                       value="{{ old('activity_name', $achievement?->activity_name) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Hasil/Capaian</label>

                <select name="result" class="w-full rounded-lg border px-3 py-2">
                    <option value="">Pilih hasil</option>
                    @foreach ([
                        'Juara 1',
                        'Juara 2',
                        'Juara 3',
                        'Finalis',
                        'Peserta',
                        'Presenter',
                        'Moderator',
                        'Lainnya'
                    ] as $result)
                        <option value="{{ $result }}"
                            @selected(old('result', $achievement?->result) == $result)>
                            {{ $result }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Tingkat Kegiatan *</label>

                <select name="level" required class="w-full rounded-lg border px-3 py-2">
                    <option value="">Pilih tingkat</option>

                    @foreach (['Lokal','Regional','Nasional','Internasional'] as $level)
                        <option value="{{ $level }}"
                            @selected(old('level', $achievement?->level) == $level)>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Kategori Kegiatan *</label>
                <input type="text" name="category" required
                       value="{{ old('category', $achievement?->category) }}"
                       placeholder="Contoh: Akademik / Non-Akademik"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Jenis Penyelenggara</label>

                <select name="organizer_type" class="w-full rounded-lg border px-3 py-2">
                    <option value="">Pilih penyelenggara</option>
                    @foreach (['Dikti/Saintek','Non-Dikti/Saintek','Lainnya'] as $type)
                        <option value="{{ $type }}"
                            @selected(old('organizer_type', $achievement?->organizer_type) == $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama Lembaga Penyelenggara</label>
                <input type="text" name="organizer_name"
                       value="{{ old('organizer_name', $achievement?->organizer_name) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Pelaksanaan</label>

                <select name="implementation_mode" class="w-full rounded-lg border px-3 py-2">
                    <option value="">Pilih pelaksanaan</option>
                    @foreach (['Online','Offline','Hybrid'] as $mode)
                        <option value="{{ $mode }}"
                            @selected(old('implementation_mode', $achievement?->implementation_mode) == $mode)>
                            {{ $mode }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Tanggal Mulai</label>
                <input type="date" name="start_date"
                       value="{{ old('start_date', $achievement?->start_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Tanggal Selesai</label>
                <input type="date" name="end_date"
                       value="{{ old('end_date', $achievement?->end_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Dosen Pembimbing</label>

                <select name="lecturer_id" id="lecturer_id"
                        class="w-full rounded-lg border px-3 py-2">
                    <option value="">Tidak ada / Belum ditentukan</option>

                    @foreach ($lecturers as $lecturer)
                        <option value="{{ $lecturer->id }}"
                            data-nip="{{ $lecturer->nip }}"
                            data-nidn="{{ $lecturer->nidn }}"
                            @selected(old('lecturer_id', $achievement?->lecturer_id) == $lecturer->id)>
                            {{ $lecturer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">NIP/NIDN Dosen</label>
                <input type="text" id="lecturer_identity" readonly
                       value="{{ old('lecturer_id', $achievement?->lecturer_id) ? (($achievement?->lecturer?->nip ?: $achievement?->lecturer?->nidn) ?? '') : '' }}"
                       class="w-full rounded-lg border bg-slate-50 px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium">Link Informasi Kegiatan</label>

                <input type="url" name="info_link"
                       value="{{ old('info_link', $achievement?->info_link) }}"
                       placeholder="https://..."
                       class="w-full rounded-lg border px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium">Deskripsi Kegiatan</label>

                <textarea name="description" rows="3"
                          class="w-full rounded-lg border px-3 py-2">{{ old('description', $achievement?->description) }}</textarea>
            </div>

        </div>
    </section>

    {{-- DETAIL KHUSUS KEGIATAN --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-2 text-lg font-semibold text-slate-800">
            3. Detail Tambahan Kegiatan
        </h3>

        <p class="mb-5 text-sm text-slate-500">
            Isi bagian yang sesuai dengan jenis kegiatan. Bagian lainnya boleh dikosongkan.
        </p>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            @foreach ([
                'organization_name' => 'Nama Organisasi',
                'organization_period' => 'Periode Kepengurusan',
                'position' => 'Jabatan/Posisi',
                'organization_level' => 'Tingkat Organisasi',
                'event_place' => 'Tempat Kegiatan',
                'event_role' => 'Peran (Peserta/Presenter/Moderator)',
                'article_title' => 'Judul Artikel yang Dipresentasikan',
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

                    <input
                        type="text"
                        name="details[{{ $field }}]"
                        value="{{ old('details.'.$field, $details[$field] ?? '') }}"
                        class="w-full rounded-lg border px-3 py-2"
                    >
                </div>

            @endforeach

        </div>
    </section>

    {{-- DOKUMEN --}}
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-2 text-lg font-semibold text-slate-800">
            4. Dokumen Pendukung
        </h3>

        <p class="mb-5 text-sm text-slate-500">
            Format yang diterima: PDF, JPG, JPEG, dan PNG. Maksimal 5 MB per file.
        </p>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach ([
                'document_surat_tugas' => 'Surat Tugas',
                'document_surat_keputusan' => 'Surat Keputusan Kepengurusan',
                'document_sertifikat' => 'Sertifikat',
                'document_poster' => 'Poster/Flyer Kegiatan',
                'document_dokumentasi' => 'Foto/Dokumentasi Kegiatan',
                'document_ppt' => 'PPT Presentasi',
                'document_artikel' => 'Artikel Ilmiah',
            ] as $field => $label)

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        {{ $label }}
                    </label>

                    <input
                        type="file"
                        name="{{ $field }}"
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.ppt,.pptx"
                        class="w-full rounded-lg border p-2 text-sm"
                    >

                    @if ($isEdit)
                        @foreach ($achievement->documents->where('document_type', $label) as $document)
                            <a href="{{ asset('storage/'.$document->file_path) }}"
                               target="_blank"
                               class="mt-2 block text-xs text-blue-700 underline">
                                Lihat: {{ $document->original_name }}
                            </a>
                        @endforeach
                    @endif
                </div>

            @endforeach

        </div>
    </section>

    {{-- STATUS --}}
    @if ($isEdit)
        <section class="rounded-xl border bg-white p-6 shadow-sm">
            <label class="mb-2 block text-sm font-semibold">
                Status Verifikasi
            </label>

            <select name="status" class="w-full rounded-lg border px-3 py-2 md:w-1/2">
                @foreach (['Menunggu','Disetujui','Ditolak'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('status', $achievement->status) == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </section>
    @endif

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="rounded-lg bg-blue-700 px-6 py-3 font-semibold text-white hover:bg-blue-800">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Prestasi' }}
        </button>

        <a href="{{ route('kaprodi.prestasi.index') }}"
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
</script>

@endsection
