@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Employees</h1>
    <a href="{{ route('employees.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Employee</a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
@endif

<table class="min-w-full bg-white border rounded shadow">
    <thead class="bg-gray-100">
        <tr>
            <th class="py-3 px-6 text-left">Firstname</th>
            <th class="py-3 px-6 text-left">Lastname</th>
            <th class="py-3 px-6 text-right">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $employee)
        <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-6"><a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:underline">{{ $employee->firstname }}</a></td>
            <td class="py-3 px-6">{{ $employee->lastname }}</td>
            <td class="py-3 px-6 text-right flex justify-end space-x-2">
                <a href="{{ route('employees.edit', $employee) }}" class="text-yellow-500">✏️</a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Weet je zeker?')" class="text-red-600">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
