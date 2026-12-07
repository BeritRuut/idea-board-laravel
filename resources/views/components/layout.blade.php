<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Idea Board' }} · Idea Board</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="{{ route('ideas.index') }}" class="text-xl font-bold tracking-tight">Idea Board</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="hover:underline">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="font-semibold text-rose-700">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2 font-semibold text-white">Sign up</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
