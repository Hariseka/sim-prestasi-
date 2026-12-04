
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIM Prestasi Kaprodi')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100">

    <header class="bg-blue-800 text-white shadow">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h1 class="text-xl font-bold">SIM PRESTASI</h1>
                <p class="text-sm text-blue-100">
                    Sistem Informasi Manajemen Prestasi Mahasiswa
                </p>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold hover:bg-orange-600">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <nav class="border-b bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap gap-2 px-5 py-3">

            <a href="{{ route('kaprodi.dashboard') }}"
               class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-50">
                Dashboard
            </a>

            <a href="{{ route('kaprodi.prestasi.index') }}"
               class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-50">
                Data Prestasi
            </a>

            

            <a href="{{ route('kaprodi.dosen.index') }}"
               class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-50">
                Data Dosen
            </a>

        </div>
    </nav>

    <main class="mx-auto max-w-7xl p-5 md:p-6">

        @if (session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Terdapat kesalahan input:</p>

                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
