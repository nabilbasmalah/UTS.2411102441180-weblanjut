<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Pengguna')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen">

    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ route('users.index') }}" class="text-lg font-semibold text-gray-700 hover:text-gray-900">
                Manajemen Pengguna
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-8">
        @yield('content')
    </main>

</body>

</html>
