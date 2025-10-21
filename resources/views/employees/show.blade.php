@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">{{ $employee->firstname }} {{ $employee->lastname }}</h1>
    <div class="flex space-x-2">
        <a href="{{ route('employees.edit', $employee) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">✏️ Bewerken</a>
        <form action="{{ route('employees.destroy', $employee) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Weet je zeker?')" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">🗑️ Verwijderen</button>
        </form>
    </div>
</div>

<ul class="bg-white shadow-md rounded-lg p-6 space-y-3">
    <li><span class="font-semibold">Firstname:</span> {{ $employee->firstname }}</li>
    <li><span class="font-semibold">Lastname:</span> {{ $employee->lastname }}</li>
</ul>

<a href="{{ route('employees.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Terug naar lijst</a>
@endsection
