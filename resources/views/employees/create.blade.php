@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nieuw Employee toevoegen</h1>

<form action="{{ route('employees.store') }}" method="POST" class="bg-white p-6 rounded shadow-md space-y-4">
    @csrf
    <div>
        <label class="block font-semibold mb-1">Firstname</label>
        <input type="text" name="firstname" class="w-full border rounded p-2" value="{{ old('firstname') }}">
        @error('firstname') <span class="text-red-500">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Lastname</label>
        <input type="text" name="lastname" class="w-full border rounded p-2" value="{{ old('lastname') }}">
        @error('lastname') <span class="text-red-500">{{ $message }}</span> @enderror
    </div>

    <div class="flex space-x-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">💾 Opslaan</button>
        <a href="{{ route('employees.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">↩️ Terug</a>
    </div>
</form>
@endsection
