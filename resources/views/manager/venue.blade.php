@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Manage Venues</h1>
        <a href="{{ route('venues.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Add New Venue
        </a>
    </div>

    @if($venues->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-5 rounded-2xl">
            No venues found.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead class="bg-gray-100 text-center">
                    <tr>
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Location</th>
                        <th class="px-4 py-2 border">Capacity</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($venues as $venue)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $venue->id }}</td>
                            <td class="border px-4 py-2">{{ $venue->name }}</td>
                            <td class="border px-4 py-2">{{ $venue->location }}</td>
                            <td class="border px-4 py-2">{{ $venue->capacity }}</td>
                            <td class="border px-4 py-2 flex justify-center gap-2">
                                <a href="{{ route('venues.edit', $venue->id) }}" class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">Edit</a>
                                <form action="{{ route('venues.destroy', $venue->id) }}" method="POST" onsubmit="return confirm('Delete this venue?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $venues->links() }}
        </div>
    @endif
</div>
@endsection
