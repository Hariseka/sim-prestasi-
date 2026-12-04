<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Kaprodi - SIM Prestasi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100">

    <header class="bg-blue-800 text-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <div>
                <h1 class="text-xl font-bold">
                    SIM Prestasi
                </h1>

                <p class="text-sm text-blue-100">
                    Dashboard Kaprodi
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="rounded-lg bg-white/10 px-4 py-2 text-sm hover:bg-white/20"
                >
                    Keluar
                </button>
            </form>

        </div>
    </header>

    <main class="mx-auto max-w-7xl p-6">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Selamat datang, {{ auth()->user()->name }}
            </h2>

            <p class="mt-2 text-slate-600">
                Anda berhasil masuk sebagai Kepala Program Studi.
            </p>
        </div>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Prestasi
                </p>

                <p class="mt-2 text-3xl font-bold text-blue-700">
                    0
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Akan dihubungkan ke database prestasi.
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Mahasiswa
                </p>

                <p class="mt-2 text-3xl font-bold text-blue-700">
                    0
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Akan dihubungkan ke database mahasiswa.
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Menunggu Verifikasi
                </p>

                <p class="mt-2 text-3xl font-bold text-orange-500">
                    0
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Akan dihubungkan ke status prestasi.
                </p>
            </div>

        </section>

        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-slate-800">
                        Pengelolaan Prestasi Mahasiswa
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Fitur pengelolaan prestasi akan ditambahkan pada tahap berikutnya.
                    </p>
                </div>

                <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">
                    Kaprodi
                </span>

            </div>

        </section>

    </main>

</body>
</html>