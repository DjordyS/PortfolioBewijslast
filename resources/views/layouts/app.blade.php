<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mijn Project')</title>
    @vite('resources/css/app.css') <!-- Tailwind CSS -->
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <a href="{{ url('/') }}" class="font-bold">Dashboard</a>
            <div class="space-x-4">
                <a href="{{ route('projects.index') }}" class="hover:underline">Projecten</a>
                <a href="{{ route('contractors.index') }}" class="hover:underline">Aannemers</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-6 p-4">
        @yield('content')
    </main>
</body>
</html>
