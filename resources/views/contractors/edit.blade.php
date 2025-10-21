@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Aannemer bewerken: {{ $contractor->legal_name }}</h1>

    <form action="{{ route('contractors.update', $contractor) }}" method="POST" class="bg-white p-6 rounded shadow-md space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Contractor Code</label>
            <input type="text" name="contractor_code" class="w-full border rounded p-2" value="{{ old('contractor_code', $contractor->contractor_code) }}">
            @error('contractor_code') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Naam</label>
            <input type="text" name="legal_name" class="w-full border rounded p-2" value="{{ old('legal_name', $contractor->legal_name) }}">
            @error('legal_name') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Trade</label>
            <select name="trade" class="w-full border rounded p-2">
                @foreach(['general','electrical','plumbing','hvac','carpentry','concrete','roofing','landscaping','other'] as $trade)
                    <option value="{{ $trade }}" {{ old('trade', $contractor->trade) == $trade ? 'selected' : '' }}>{{ ucfirst($trade) }}</option>
                @endforeach
            </select>
            @error('trade') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Country (ISO code)</label>
            <input type="text" name="country" maxlength="2" class="w-full border rounded p-2" value="{{ old('country', $contractor->country) }}">
            @error('country') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center">
                💾 Bijwerken
            </button>
            <a href="{{ route('contractors.show', $contractor) }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 flex items-center">
                ↩️ Terug
            </a>
        </div>
    </form>
</div>
@endsection
