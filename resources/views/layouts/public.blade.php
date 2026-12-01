<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sekolah Kota Semarang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <!-- NAVBAR PUBLIC -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between">
            <a href="{{ route('public.dashboard') }}" class="font-bold">
                Data Sekolah Semarang
            </a>

            <a href="{{ route('login') }}" class="text-sm text-gray-600">
                Login Admin
            </a>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto p-6">
        @yield('content')
    </main>







</body>
</html>
