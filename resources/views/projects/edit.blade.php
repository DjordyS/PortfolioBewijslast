@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Project bewerken: {{ $project->name }}</h1>

    <form action="{{ route('projects.update', $project) }}" method="POST" class="bg-white p-6 rounded shadow-md space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Project Code</label>
            <input type="text" name="project_code" class="w-full border rounded p-2" value="{{ old('project_code', $project->project_code) }}">
            @error('project_code') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Naam</label>
            <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $project->name) }}">
            @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Status</label>
            <select name="status" class="w-full border rounded p-2">
                @foreach(['planned','active','on_hold','completed','cancelled'] as $status)
                    <option value="{{ $status }}" {{ old('status', $project->status) == $status ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            @error('status') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Startdatum</label>
            <input type="date" name="start_date" class="w-full border rounded p-2" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}">
            @error('start_date') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center">
                💾 Bijwerken
            </button>
            <a href="{{ route('projects.show', $project) }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 flex items-center">
                ↩️ Terug
            </a>
        </div>
    </form>
</div>
@endsection
