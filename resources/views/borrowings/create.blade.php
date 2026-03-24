@extends('layouts.app')
@section('title', 'New Borrowing')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('borrowings.index') }}" class="text-blue-600 hover:underline text-sm mb-4 inline-block">← Back to Borrowings</a>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-6">Create New Borrowing</h2>
        <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Member <span class="text-red-500">*</span></label>
                <select name="member_id"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('member_id') border-red-400 @enderror">
                    <option value="">-- Select Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->email }})
                        </option>
                    @endforeach
                </select>
                @error('member_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Book <span class="text-red-500">*</span></label>
                <select name="book_id"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('book_id') border-red-400 @enderror">
                    <option value="">-- Select Available Book --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} — {{ $book->author }} ({{ $book->available_copies }} available)
                        </option>
                    @endforeach
                </select>
                @error('book_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date <span class="text-red-500">*</span></label>
                <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('due_date') border-red-400 @enderror">
                @error('due_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="bg-blue-50 rounded-lg p-4 text-sm text-blue-700">
                ℹ️ A confirmation email will be automatically sent to the member upon successful borrowing.
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">Confirm Borrowing</button>
                <a href="{{ route('borrowings.index') }}" class="bg-gray-200 hover:bg-gray-300 px-6 py-2 rounded-lg">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
