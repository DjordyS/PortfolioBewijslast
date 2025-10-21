@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Project: {{ $project->name }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('projects.edit', $project) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 flex items-center">
                ✏️ Project bewerken
            </a>
            <form action="{{ route('projects.destroy', $project) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Weet je zeker dat je dit project wilt verwijderen?')" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 flex items-center">
                    🗑️ Project verwijderen
                </button>
            </form>
        </div>
    </div>

    <ul class="bg-white shadow-md rounded-lg p-6 space-y-3">
        <li><span class="font-semibold">Project Code:</span> {{ $project->project_code }}</li>
        <li><span class="font-semibold">Status:</span> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</li>
        <li><span class="font-semibold">Startdatum:</span> {{ $project->start_date->format('d-m-Y') }}</li>
    </ul>

    <a href="{{ route('projects.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Terug naar lijst</a>
</div>
@endsection
