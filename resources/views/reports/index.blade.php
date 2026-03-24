@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white rounded-xl shadow p-6 flex flex-col gap-4">
        <div class="text-4xl">🔄</div>
        <h3 class="text-lg font-semibold text-gray-800">Active Borrowings Report</h3>
        <p class="text-sm text-gray-500">Download a PDF list of all currently borrowed books with member details and due dates.</p>
        <a href="{{ route('reports.borrowings') }}"
           class="mt-auto bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg text-center">
            📥 Download PDF
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 flex flex-col gap-4">
        <div class="text-4xl">📚</div>
        <h3 class="text-lg font-semibold text-gray-800">Books Inventory Report</h3>
        <p class="text-sm text-gray-500">Download a PDF of all books in the library catalog with their availability status.</p>
        <a href="{{ route('reports.books') }}"
           class="mt-auto bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg text-center">
            📥 Download PDF
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 flex flex-col gap-4">
        <div class="text-4xl">🧾</div>
        <h3 class="text-lg font-semibold text-gray-800">Individual Borrowing Slip</h3>
        <p class="text-sm text-gray-500">Go to Borrowings and click the 📄 Slip button next to any record to download its receipt PDF.</p>
        <a href="{{ route('borrowings.index') }}"
           class="mt-auto bg-gray-600 hover:bg-gray-700 text-white text-sm px-4 py-2 rounded-lg text-center">
            Go to Borrowings →
        </a>
    </div>

</div>
@endsection
