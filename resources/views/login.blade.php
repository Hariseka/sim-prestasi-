
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIM Prestasi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4">

    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">

            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-xl bg-blue-800 text-2xl font-bold text-white">
                SP
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                SIM Prestasi
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Sistem Informasi Manajemen Prestasi Mahasiswa
            </p>

            <p class="mt-2 text-sm font-medium text-blue-700">
                Silakan masuk menggunakan akun Anda
            </p>

        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('login.store') }}"
              class="space-y-5">

            @csrf

            <div>
                <label for="email"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Email
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan email"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="password"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Kata Sandi
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-800 px-4 py-3 font-semibold text-white transition hover:bg-blue-900"
            >
                Masuk
            </button>

        </form>

        <p class="mt-7 text-center text-xs text-slate-400">
            SIM Prestasi Mahasiswa &copy; {{ date('Y') }}
        </p>

    </main>

</body>
</html>
