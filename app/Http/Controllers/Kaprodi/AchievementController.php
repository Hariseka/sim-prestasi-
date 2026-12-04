<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AchievementDocument;
use App\Models\Lecturer;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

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

    public function index(Request $request): View
    {
        $query = Achievement::with([
            'student',
            'lecturer',
            'documents',
        ]);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('activity_name', 'like', "%{$keyword}%")
                    ->orWhereHas('student', function ($studentQuery) use ($keyword) {
                        $studentQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('nim', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('activity_type')) {
            $query->where('activity_type', $request->activity_type);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $achievements = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kaprodi.prestasi.index', compact('achievements'));
    }

    public function create(): View
    {
        $lecturers = Lecturer::orderBy('name')->get();

        $achievement = null;

        return view('kaprodi.prestasi.form', compact(
            'lecturers',
            'achievement'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAchievement($request);

        DB::transaction(function () use ($data, $request) {
            $student = Student::updateOrCreate(
                ['nim' => $data['nim']],
                [
                    'name' => $data['student_name'],
                    'cohort' => $data['cohort'] ?? null,
                    'study_program' => $data['study_program'] ?? null,
                ]
            );

            $achievement = Achievement::create([
                'student_id' => $student->id,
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
                'status' => 'Menunggu',
            ]);

            $this->saveDocuments($request, $achievement);
        });

        return redirect()
            ->route('kaprodi.prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $prestasi): View
    {
        $achievement = $prestasi->load([
            'student',
            'lecturer',
            'documents',
        ]);

        $lecturers = Lecturer::orderBy('name')->get();

        return view('kaprodi.prestasi.form', compact(
            'achievement',
            'lecturers'
        ));
    }

    public function update(
        Request $request,
        Achievement $prestasi
    ): RedirectResponse {
        $data = $this->validateAchievement($request, true);

        DB::transaction(function () use ($data, $request, $prestasi) {
            $student = Student::updateOrCreate(
                ['nim' => $data['nim']],
                [
                    'name' => $data['student_name'],
                    'cohort' => $data['cohort'] ?? null,
                    'study_program' => $data['study_program'] ?? null,
                ]
            );

            $prestasi->update([
                'student_id' => $student->id,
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
                'status' => $data['status'] ?? $prestasi->status,
            ]);

            $this->saveDocuments($request, $prestasi);
        });

        return redirect()
            ->route('kaprodi.prestasi.index')
            ->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $prestasi): RedirectResponse
    {
        foreach ($prestasi->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
        }

        $prestasi->delete();

        return redirect()
            ->route('kaprodi.prestasi.index')
            ->with('success', 'Data prestasi berhasil dihapus.');
    }

    private function validateAchievement(
        Request $request,
        bool $isUpdate = false
    ): array {
        $rules = [
            'nim' => ['required', 'string', 'max:30'],
            'student_name' => ['required', 'string', 'max:150'],
            'cohort' => ['nullable', 'string', 'max:10'],
            'study_program' => ['nullable', 'string', 'max:150'],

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
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'lecturer_id' => [
                'nullable',
                'exists:lecturers,id',
            ],

            'info_link' => ['nullable', 'url', 'max:2000'],
            'description' => ['nullable', 'string'],
            'details' => ['nullable', 'array'],
            'details.*' => ['nullable', 'string', 'max:2000'],

            'status' => [
                Rule::requiredIf($isUpdate),
                'nullable',
                Rule::in(['Menunggu', 'Disetujui', 'Ditolak']),
            ],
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
        $allowed = [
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
        ];

        return Arr::only($details, $allowed);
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
