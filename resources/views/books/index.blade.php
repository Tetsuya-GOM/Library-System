@extends('layouts.app')
@section('title', 'Books')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search title, author, ISBN..."
               class="border rounded-lg px-4 py-2 text-sm w-72 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">Search</button>
        @if(request('search'))
            <a href="{{ route('books.index') }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm">Clear</a>
        @endif
    </form>
    <a href="{{ route('books.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + Add Book
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-left text-gray-600">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Author</th>
                <th class="px-4 py-3">Genre</th>
                <th class="px-4 py-3">ISBN</th>
                <th class="px-4 py-3">Available</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-400">{{ $book->id }}</td>
                <td class="px-4 py-3 font-medium">{{ $book->title }}</td>
                <td class="px-4 py-3">{{ $book->author }}</td>
                <td class="px-4 py-3">{{ $book->genre ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $book->isbn ?? '—' }}</td>
                <td class="px-4 py-3">
                    <span class="{{ $book->available_copies > 0 ? 'text-green-600' : 'text-red-500' }} font-semibold">
                        {{ $book->available_copies }} / {{ $book->total_copies }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('books.show', $book) }}" class="text-blue-600 hover:underline">View</a>
                    <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No books found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $books->links() }}</div>
</div>
@endsection
