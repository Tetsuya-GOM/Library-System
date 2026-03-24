@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('books.index') }}" class="text-blue-600 hover:underline text-sm mb-4 inline-block">← Back to Books</a>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $book->title }}</h2>
                <p class="text-gray-500 mt-1">by {{ $book->author }}</p>
            </div>
            <a href="{{ route('books.edit', $book) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">Edit</a>
        </div>
        <div class="grid grid-cols-3 gap-4 mt-6 text-sm">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Genre</p>
                <p class="font-semibold">{{ $book->genre ?? '—' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">ISBN</p>
                <p class="font-semibold">{{ $book->isbn ?? '—' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Copies</p>
                <p class="font-semibold {{ $book->available_copies > 0 ? 'text-green-600' : 'text-red-500' }}">
                    {{ $book->available_copies }} available / {{ $book->total_copies }} total
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Borrowing History</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-gray-600">
                    <th class="px-4 py-2">Member</th>
                    <th class="px-4 py-2">Borrowed</th>
                    <th class="px-4 py-2">Due</th>
                    <th class="px-4 py-2">Returned</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($book->borrowings as $b)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $b->member->name }}</td>
                    <td class="px-4 py-3">{{ $b->borrowed_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3">{{ $b->due_date->format('M d, Y') }}</td>
                    <td class="px-4 py-3">{{ $b->returned_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs {{ $b->status === 'returned' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">No borrowing records.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
