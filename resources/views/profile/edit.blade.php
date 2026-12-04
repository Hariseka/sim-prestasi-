@extends('layouts.app')

@section('title', 'Profil Saya')
@section('header-title', 'Profil Saya')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-blue-950 to-blue-800 px-6 py-7 text-white sm:px-8">
                <p class="text-sm font-medium text-blue-200">Akun SIM Prestasi</p>
                <h1 class="mt-2 text-2xl font-bold">Profil Saya</h1>
                <p class="mt-1 text-sm text-blue-100">Kelola informasi akun dan kata sandi Anda.</p>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-[160px_1fr] sm:p-8">
                <div class="flex flex-col items-center gap-3 sm:items-start">
                    <div class="flex h-24 w-24 items-center justify-center rounded-2xl bg-blue-50 text-3xl font-bold text-blue-900 ring-1 ring-blue-100">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="mt-1 inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold capitalize text-blue-800">
                            {{ $user->role }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
                            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
                            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    @if ($user->student || $user->lecturer)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <h2 class="text-sm font-semibold text-slate-900">Data akademik</h2>
                            @if ($user->student)
                                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                    <div><dt class="text-slate-500">NIM</dt><dd class="mt-1 font-medium text-slate-800">{{ $user->student->nim }}</dd></div>
                                    <div><dt class="text-slate-500">Angkatan</dt><dd class="mt-1 font-medium text-slate-800">{{ $user->student->cohort ?: 'Belum diisi' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-slate-500">Program studi</dt><dd class="mt-1 font-medium text-slate-800">{{ $user->student->study_program ?: 'Belum diisi' }}</dd></div>
                                </dl>
                            @elseif ($user->lecturer)
                                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                    <div><dt class="text-slate-500">NIP</dt><dd class="mt-1 font-medium text-slate-800">{{ $user->lecturer->nip ?: 'Belum diisi' }}</dd></div>
                                    <div><dt class="text-slate-500">NIDN</dt><dd class="mt-1 font-medium text-slate-800">{{ $user->lecturer->nidn ?: 'Belum diisi' }}</dd></div>
                                </dl>
                            @endif
                        </div>
                    @endif

                    <div class="border-t border-slate-200 pt-5">
                        <h2 class="font-semibold text-slate-900">Ganti kata sandi</h2>
                        <p class="mt-1 text-sm text-slate-500">Kosongkan bagian ini jika kata sandi tidak ingin diubah.</p>

                        <div class="mt-4 grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">Kata sandi saat ini</label>
                                <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
                                @error('current_password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="new_password" class="mb-2 block text-sm font-medium text-slate-700">Kata sandi baru</label>
                                <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
                                @error('new_password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="new_password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Ulangi kata sandi baru</label>
                                <input id="new_password_confirmation" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-200 pt-5">
                        <button type="submit" class="rounded-lg bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
