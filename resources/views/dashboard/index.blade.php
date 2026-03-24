@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
        <div class="text-4xl">📖</div>
        <div>
            <p class="text-sm text-gray-500">Total Books</p>
            <p class="text-3xl font-bold text-blue-700">{{ $stats['total_books'] }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
        <div class="text-4xl">👥</div>
        <div>
            <p class="text-sm text-gray-500">Total Members</p>
            <p class="text-3xl font-bold text-green-700">{{ $stats['total_members'] }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
        <div class="text-4xl">🔄</div>
        <div>
            <p class="text-sm text-gray-500">Active Borrowings</p>
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['active_borrowings'] }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
        <div class="text-4xl">⚠️</div>
        <div>
            <p class="text-sm text-gray-500">Overdue</p>
            <p class="text-3xl font-bold text-red-600">{{ $stats['overdue'] }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">Recent Borrowings</h2>
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-left text-gray-600">
                <th class="px-4 py-2 rounded-l">Member</th>
                <th class="px-4 py-2">Book</th>
                <th class="px-4 py-2">Borrowed At</th>
                <th class="px-4 py-2">Due Date</th>
                <th class="px-4 py-2 rounded-r">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentBorrowings as $b)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3">{{ $b->member->name }}</td>
                <td class="px-4 py-3">{{ $b->book->title }}</td>
                <td class="px-4 py-3">{{ $b->borrowed_at->format('M d, Y') }}</td>
                <td class="px-4 py-3">{{ $b->due_date->format('M d, Y') }}</td>
                <td class="px-4 py-3">
                    @if($b->status === 'returned')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Returned</span>
                    @elseif($b->isOverdue())
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs">Overdue</span>
                    @else
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Borrowed</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">No borrowings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
