<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LecturerController extends Controller
{
    public function index(): View
    {
        $lecturers = Lecturer::orderBy('name')
            ->paginate(10);

        return view('kaprodi.dosen.index', compact('lecturers'));
    }

    public function create(): View
    {
        $lecturer = null;

        return view('kaprodi.dosen.form', compact('lecturer'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:lecturers,nip'],
            'nidn' => ['nullable', 'string', 'max:30', 'unique:lecturers,nidn'],
        ]);

        Lecturer::create($data);

        return redirect()
            ->route('kaprodi.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Lecturer $dosen): View
    {
        $lecturer = $dosen;

        return view('kaprodi.dosen.form', compact('lecturer'));
    }

    public function update(Request $request, Lecturer $dosen): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('lecturers', 'nip')->ignore($dosen->id),
            ],
            'nidn' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('lecturers', 'nidn')->ignore($dosen->id),
            ],
        ]);

        $dosen->update($data);

        return redirect()
            ->route('kaprodi.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Lecturer $dosen): RedirectResponse
    {
        // Prestasi yang sudah ada tetap tersimpan.
        // lecturer_id akan menjadi NULL melalui foreign key.

        $dosen->delete();

        return redirect()
            ->route('kaprodi.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
