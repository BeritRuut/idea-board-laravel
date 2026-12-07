<x-layout title="Log in">
    <div class="mx-auto max-w-md rounded-2xl border bg-white p-7 shadow-sm">
        <h1 class="text-2xl font-bold">Welcome back</h1>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="email"/>
            </label>
            <label class="block text-sm font-medium">Password
                <input type="password" name="password" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="password"/>
            </label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Remember me</label>
            <button class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white">Log in</button>
        </form>
        <p class="mt-5 text-sm text-slate-600">New here? <a class="font-semibold text-indigo-700" href="{{ route('register') }}">Create an account</a></p>
    </div>
</x-layout>
