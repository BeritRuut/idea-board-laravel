<x-layout title="New idea">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('ideas.index') }}" class="text-sm text-indigo-700">← Back to ideas</a>
        <h1 class="mt-3 text-3xl font-bold">Create an idea</h1>
        <div class="mt-6 rounded-2xl border bg-white p-6">
            @include('ideas._form')
        </div>
    </div>
</x-layout>
