<x-layout :title="$idea->title">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('ideas.index') }}" class="text-sm text-indigo-700">← All ideas</a>
        @if ($idea->featured_image)
            <img src="{{ asset('storage/'.$idea->featured_image) }}" alt="" class="mt-5 max-h-80 w-full rounded-2xl object-cover">
        @endif
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-700">{{ $idea->status->label() }}</span>
            <div class="flex items-center gap-3">
                <a href="{{ route('ideas.edit', $idea) }}" class="font-semibold text-indigo-700">Edit</a>
                <form method="POST" action="{{ route('ideas.destroy', $idea) }}" onsubmit="return confirm('Delete this idea?')">
                    @csrf @method('DELETE')
                    <button class="font-semibold text-rose-700">Delete</button>
                </form>
            </div>
        </div>
        <h1 class="mt-4 text-3xl font-bold">{{ $idea->title }}</h1>
        <div class="prose prose-slate mt-5 max-w-none">{!! $idea->formatted_description !!}</div>

        @if ($idea->links)
            <section class="mt-8 rounded-2xl border bg-white p-5">
                <h2 class="font-bold">Useful links</h2>
                <ul class="mt-3 list-inside list-disc space-y-2">
                    @foreach ($idea->links as $link)
                        @if ($link)<li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="break-all text-indigo-700 underline">{{ $link }}</a></li>@endif
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="mt-8 rounded-2xl border bg-white p-5">
            <h2 class="text-xl font-bold">Action steps</h2>
            @forelse ($idea->steps as $step)
                <form method="POST" action="{{ route('ideas.steps.update', [$idea, $step]) }}" class="flex items-center gap-3 border-b py-3 last:border-0">
                    @csrf @method('PATCH')
                    <button aria-label="Toggle completion" class="h-5 w-5 rounded border {{ $step->completed ? 'border-emerald-600 bg-emerald-500' : 'border-slate-300' }}"></button>
                    <span class="{{ $step->completed ? 'text-slate-400 line-through' : '' }}">{{ $step->description }}</span>
                </form>
            @empty
                <p class="mt-2 text-sm text-slate-500">No action steps yet. Edit this idea to add some.</p>
            @endforelse
        </section>
    </div>
</x-layout>
