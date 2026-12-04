<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AchievementDocument;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AchievementController extends Controller
{
    private array $documentTypes = [
        'document_surat_tugas' => 'Surat Tugas',
        'document_surat_keputusan' => 'Surat Keputusan',
        'document_sertifikat' => 'Sertifikat',
        'document_poster' => 'Poster/Flyer',
        'document_dokumentasi' => 'Dokumentasi Kegiatan',
        'document_ppt' => 'PPT Presentasi',
        'document_artikel' => 'Artikel Ilmiah',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data mahasiswa. Silakan hubungi Kaprodi.');
        }

        $achievements = $student->achievements()
            ->with(['lecturer', 'documents'])
            ->latest()
            ->paginate(10);

        return view('mahasiswa.prestasi.index', compact(
            'student',
            'achievements'
        ));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data mahasiswa. Silakan hubungi Kaprodi.');
        }

        $lecturers = Lecturer::orderBy('name')->get();
        $achievement = null;

        return view('mahasiswa.prestasi.form', compact(
            'student',
            'lecturers',
            'achievement'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        // Mengambil data mahasiswa dari akun yang sedang login.
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data mahasiswa.');
        }

        $data = $this->validateAchievement($request);

        DB::transaction(function () use ($data, $request, $student) {

            // Prestasi otomatis menjadi milik mahasiswa yang login.
            $achievement = $student->achievements()->create([
                'lecturer_id' => $data['lecturer_id'] ?? null,
                'activity_type' => $data['activity_type'],
                'activity_name' => $data['activity_name'],
                'result' => $data['result'] ?? null,
                'level' => $data['level'],
                'category' => $data['category'],
                'organizer_type' => $data['organizer_type'] ?? null,
                'organizer_name' => $data['organizer_name'] ?? null,
                'implementation_mode' => $data['implementation_mode'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'info_link' => $data['info_link'] ?? null,
                'description' => $data['description'] ?? null,
                'details' => $this->cleanDetails($data['details'] ?? []),

                // Mahasiswa tidak boleh menentukan status sendiri.
                'status' => 'Menunggu',
            ]);

            $this->saveDocuments($request, $achievement);
        });

        return redirect()
            ->route('mahasiswa.prestasi.index')
            ->with('success', 'Prestasi berhasil diunggah dan menunggu verifikasi Kaprodi.');
    }

    private function validateAchievement(Request $request): array
    {
        $rules = [
            'activity_type' => [
                'required',
                Rule::in([
                    'Lomba',
                    'Organisasi',
                    'Seminar',
                    'Workshop',
                    'Publikasi',
                    'Pengabdian',
                ]),
            ],

            'activity_name' => ['required', 'string', 'max:200'],
            'result' => ['nullable', 'string', 'max:100'],

            'level' => [
                'required',
                Rule::in([
                    'Lokal',
                    'Regional',
                    'Nasional',
                    'Internasional',
                ]),
            ],

            'category' => ['required', 'string', 'max:100'],
            'organizer_type' => ['nullable', 'string', 'max:100'],
            'organizer_name' => ['nullable', 'string', 'max:200'],

            'implementation_mode' => [
                'nullable',
                Rule::in(['Online', 'Offline', 'Hybrid']),
            ],

            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'lecturer_id' => ['nullable', 'exists:lecturers,id'],
            'info_link' => ['nullable', 'url', 'max:2000'],
            'description' => ['nullable', 'string'],
            'details' => ['nullable', 'array'],
            'details.*' => ['nullable', 'string', 'max:2000'],
        ];

        foreach (array_keys($this->documentTypes) as $field) {
            $rules[$field] = [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ];
        }

        return $request->validate($rules);
    }

    private function cleanDetails(array $details): array
    {
        return Arr::only($details, [
            'organization_name',
            'organization_period',
            'position',
            'organization_level',
            'event_place',
            'event_role',
            'article_title',
            'journal_name',
            'article_link',
            'journal_link',
            'volume',
            'publication_year',
            'service_role',
            'service_target',
        ]);
    }

    private function saveDocuments(
        Request $request,
        Achievement $achievement
    ): void {
        foreach ($this->documentTypes as $field => $label) {

            if (!$request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);

            $path = $file->store(
                'prestasi/' . $achievement->id,
                'public'
            );

            AchievementDocument::create([
                'achievement_id' => $achievement->id,
                'document_type' => $label,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }
}