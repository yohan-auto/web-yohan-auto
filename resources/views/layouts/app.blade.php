<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Yohan Auto') | Showroom Mobil Bekas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900">

    <!-- NAVBAR -->
    <header class="bg-black text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="{{ route('home') }}" class="text-xl font-bold">
                YOHAN<span class="text-red-600">AUTO</span>
            </a>

            <nav class="hidden items-center gap-8 text-sm md:flex">
                <a href="{{ route('home') }}" class="hover:text-red-500">Beranda</a>
                <a href="{{ route('katalog') }}" class="hover:text-red-500">Katalog</a>
                <a href="{{ route('profil') }}" class="hover:text-red-500">Profil</a>
                <a href="{{ route('kontak') }}" class="hover:text-red-500">Kontak</a>
            </nav>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-black px-6 py-8 text-center text-white">
        <h2 class="text-lg font-bold">
            YOHAN<span class="text-red-600">AUTO</span>
        </h2>

        <p class="mt-2 text-sm text-gray-400">
            Temukan mobil bekas berkualitas bersama Yohan Auto.
        </p>

        <p class="mt-4 text-xs text-gray-500">
            &copy; {{ date('Y') }} Yohan Auto. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
