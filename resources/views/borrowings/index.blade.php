@extends('layouts.app')
@section('title', 'Borrowings')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search member or book..."
               class="border rounded-lg px-4 py-2 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="status" class="border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">All Status</option>
            <option value="borrowed" {{ request('status') === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Returned</option>
        </select>
        <button class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('borrowings.index') }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm">Clear</a>
        @endif
    </form>
    <a href="{{ route('borrowings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + New Borrowing
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-left text-gray-600">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Member</th>
                <th class="px-4 py-3">Book</th>
                <th class="px-4 py-3">Borrowed At</th>
                <th class="px-4 py-3">Due Date</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $b)
            <tr class="border-t hover:bg-gray-50 {{ $b->isOverdue() ? 'bg-red-50' : '' }}">
                <td class="px-4 py-3 text-gray-400">{{ $b->id }}</td>
                <td class="px-4 py-3 font-medium">{{ $b->member->name }}</td>
                <td class="px-4 py-3">{{ $b->book->title }}</td>
                <td class="px-4 py-3">{{ $b->borrowed_at->format('M d, Y') }}</td>
                <td class="px-4 py-3 {{ $b->isOverdue() ? 'text-red-600 font-semibold' : '' }}">
                    {{ $b->due_date->format('M d, Y') }}
                    @if($b->isOverdue()) <span class="text-xs">(Overdue)</span> @endif
                </td>
                <td class="px-4 py-3">
                    @if($b->status === 'returned')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Returned</span>
                    @elseif($b->isOverdue())
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs">Overdue</span>
                    @else
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Borrowed</span>
                    @endif
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('reports.slip', $b) }}" class="text-blue-600 hover:underline text-xs">📄 Slip</a>
                    @if($b->status === 'borrowed')
                        <form method="POST" action="{{ route('borrowings.return', $b) }}" onsubmit="return confirm('Mark as returned?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-green-600 hover:underline text-xs">✅ Return</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('borrowings.destroy', $b) }}" onsubmit="return confirm('Delete this record?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No borrowing records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $borrowings->links() }}</div>
</div>
@endsection
