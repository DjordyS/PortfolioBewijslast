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
        <h1 class="text-2xl font-bold">Aannemers</h1>
        <a href="{{ route('contractors.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 flex items-center">
            <span class="mr-2">+</span> Aannemer toevoegen
        </a>
    </div>

    <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-3 px-6 text-left font-medium text-gray-700">Contractor Code</th>
                <th class="py-3 px-6 text-left font-medium text-gray-700">Naam</th>
                <th class="py-3 px-6 text-right font-medium text-gray-700">Acties</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contractors as $contractor)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-6 text-blue-600 hover:underline">
                    <a href="{{ route('contractors.show', $contractor) }}">{{ $contractor->contractor_code }}</a>
                </td>
                <td class="py-3 px-6">{{ $contractor->legal_name }}</td>
                <td class="py-3 px-6 text-right">
                    <a href="{{ route('contractors.edit', $contractor) }}" class="text-yellow-500 hover:underline mr-2">✏️</a>
                    <form action="{{ route('contractors.destroy', $contractor) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Weet je zeker dat je deze aannemer wilt verwijderen?')" class="text-red-600 hover:underline">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
