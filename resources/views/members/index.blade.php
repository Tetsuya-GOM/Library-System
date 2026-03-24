@extends('layouts.app')
@section('title', 'Members')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search name, email, phone..."
               class="border rounded-lg px-4 py-2 text-sm w-72 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">Search</button>
        @if(request('search'))
            <a href="{{ route('members.index') }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm">Clear</a>
        @endif
    </form>
    <a href="{{ route('members.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + Add Member
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-left text-gray-600">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Member Since</th>
                <th class="px-4 py-3">Active Loans</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-400">{{ $member->id }}</td>
                <td class="px-4 py-3 font-medium">{{ $member->name }}</td>
                <td class="px-4 py-3">{{ $member->email }}</td>
                <td class="px-4 py-3">{{ $member->phone ?? '—' }}</td>
                <td class="px-4 py-3">{{ $member->membership_date->format('M d, Y') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $member->active_borrowings_count > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $member->active_borrowings_count }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('members.show', $member) }}" class="text-blue-600 hover:underline">View</a>
                    <a href="{{ route('members.edit', $member) }}" class="text-yellow-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete this member?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No members found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $members->links() }}</div>
</div>
@endsection
