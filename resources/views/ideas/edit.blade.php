<x-layout title="Edit idea">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('ideas.show', $idea) }}" class="text-sm text-indigo-700">← Back to idea</a>
        <h1 class="mt-3 text-3xl font-bold">Edit idea</h1>
        <div class="mt-6 rounded-2xl border bg-white p-6">
            @include('ideas._form')
        </div>
    </div>
</x-layout>
