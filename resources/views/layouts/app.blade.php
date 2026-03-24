<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Library System') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        <div class="p-6 text-xl font-bold border-b border-blue-700">
            📚 Library System
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('books.index') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-700 {{ request()->routeIs('books.*') ? 'bg-blue-700' : '' }}">
                📖 Books
            </a>
            <a href="{{ route('members.index') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-700 {{ request()->routeIs('members.*') ? 'bg-blue-700' : '' }}">
                👥 Members
            </a>
            <a href="{{ route('borrowings.index') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-700 {{ request()->routeIs('borrowings.*') ? 'bg-blue-700' : '' }}">
                🔄 Borrowings
            </a>
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-700 {{ request()->routeIs('reports.*') ? 'bg-blue-700' : '' }}">
                📊 Reports
            </a>
        </nav>
        <div class="p-4 border-t border-blue-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 rounded-lg hover:bg-blue-700">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col">
        {{-- Top Bar --}}
        <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>
            <span class="text-sm text-gray-500">{{ Auth::user()->name }}</span>
        </header>

        <div class="p-6 flex-1">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 border border-green-300 rounded-lg">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 border border-red-300 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

</body>
</html>
