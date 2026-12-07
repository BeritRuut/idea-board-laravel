<x-layout title="Create account">
    <div class="mx-auto max-w-md rounded-2xl border bg-white p-7 shadow-sm">
        <h1 class="text-2xl font-bold">Create your account</h1>
        <p class="mt-1 text-sm text-slate-500">Keep your ideas organised in one place.</p>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <label class="block text-sm font-medium">Name
                <input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="name"/>
            </label>
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="email"/>
            </label>
            <label class="block text-sm font-medium">Password
                <input type="password" name="password" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="password"/>
            </label>
            <label class="block text-sm font-medium">Confirm password
                <input type="password" name="password_confirmation" required class="mt-1 w-full rounded-lg border px-3 py-2">
            </label>
            <button class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white">Create account</button>
        </form>
        <p class="mt-5 text-sm text-slate-600">Already registered? <a class="font-semibold text-indigo-700" href="{{ route('login') }}">Log in</a></p>
    </div>
</x-layout>
