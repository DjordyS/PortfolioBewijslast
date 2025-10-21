<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Resource Routes')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-blue-600 text-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('employees.index') }}" class="font-bold text-lg">Resource Routes</a>
            <div class="space-x-4">
                <a href="{{ route('employees.index') }}" class="hover:underline">Employees</a>
                {{-- Voeg hier andere resources toe, bijvoorbeeld Projects, Contractors --}}
            </div>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="flex-grow container mx-auto px-6 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-200 text-gray-700 text-center py-4 mt-auto">
        &copy; {{ date('Y') }} Resource Routes
    </footer>

</body>
</html>
