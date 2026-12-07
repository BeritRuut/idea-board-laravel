<x-layout title="Edit profile">
    <div class="mx-auto max-w-xl rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-bold">Edit profile</h1>
        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
            @csrf @method('PATCH')
            <label class="block text-sm font-medium">Name
                <input name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="name"/>
            </label>
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="email"/>
            </label>
            <label class="block text-sm font-medium">New password (leave blank to keep current)
                <input type="password" name="password" class="mt-1 w-full rounded-lg border px-3 py-2">
                <x-field-error name="password"/>
            </label>
            <label class="block text-sm font-medium">Confirm new password
                <input type="password" name="password_confirmation" class="mt-1 w-full rounded-lg border px-3 py-2">
            </label>
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white">Save profile</button>
        </form>
    </div>
</x-layout>
