<html>
    <head>
        <title>NavigatiePagina</title>
           @vite('resources/css/app.css')
    </head>
    <body>
        <div class="flex flex-col space-y-4 sm:flex-row sm:space-x-5 sm:space-y-0 justify-center">
<a href="{{ route('contact') }}"><button class="bg-gray-400 cursor-pointer rounded-2xl">Contact</button></a>
<a href="{{ route('about_us') }}"><button class="bg-gray-400 cursor-pointer rounded-2xl">About Us</button></a>
<a href="{{ route('our_team') }}"><button class="bg-gray-400 cursor-pointer rounded-2xl" >Our Team</button></a>
</div>
    </body>
</html>
