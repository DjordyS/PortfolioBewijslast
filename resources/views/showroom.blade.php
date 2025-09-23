<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    @vite('resources/css/app.css')
  </head>
  <body class="bg-gray-100">
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 p-6">
        @foreach ($autos as $auto)
            <a href="{{ route('contact') }}" class="flex flex-col border rounded-lg shadow p-4 bg-white hover:shadow-lg transition relative">
                
                <h2 class="text-lg font-bold">{{ $auto['brand'] }} - {{ $auto['model'] }}</h2>
                <div class="relative my-2">
                    <img src="{{ $auto['image'] ?? 'https://via.placeholder.com/300x200' }}" 
                         alt="Auto" 
                         class="w-full h-40 object-cover rounded">

                    <p class="absolute bottom-2 right-2 bg-black text-white px-2 py-1 text-sm font-semibold md:hidden">
                        €{{ number_format($auto['price'], 0, ',', '.') }}
                    </p>
                </div>


                <div class="flex justify-between items-center mt-2 hidden lg:flex">
                    <p class="text-gray-700 font-semibold">    €{{ number_format($auto['price'], 0, ',', '.') }}</p>
                    <span class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                       Bekijk details
                    </span>
                </div>

                <p class="text-gray-700 font-semibold mt-2 hidden md:block lg:hidden">
                    €{{ number_format($auto['price'], 0, ',', '.') }}
                </p>

            </a>
        @endforeach
    </div>
  </body>
</html>
