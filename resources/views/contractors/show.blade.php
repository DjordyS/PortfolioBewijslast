@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Aannemer: {{ $contractor->legal_name }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('contractors.edit', $contractor) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 flex items-center">
                ✏️ Aannemer bewerken
            </a>
            <form action="{{ route('contractors.destroy', $contractor) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Weet je zeker dat je deze aannemer wilt verwijderen?')" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 flex items-center">
                    🗑️ Aannemer verwijderen
                </button>
            </form>
        </div>
    </div>

    <ul class="bg-white shadow-md rounded-lg p-6 space-y-3">
        <li><span class="font-semibold">Contractor Code:</span> {{ $contractor->contractor_code }}</li>
        <li><span class="font-semibold">Trade:</span> {{ ucfirst($contractor->trade) }}</li>
        <li><span class="font-semibold">Country:</span> {{ strtoupper($contractor->country) }}</li>
    </ul>

    <a href="{{ route('contractors.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Terug naar lijst</a>
</div>
@endsection
