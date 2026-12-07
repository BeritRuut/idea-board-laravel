<x-layout title="My ideas">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Your workspace</p>
            <h1 class="mt-1 text-3xl font-bold">My ideas</h1>
            <p class="mt-2 text-slate-500">Capture thoughts, plan next steps and make progress.</p>
        </div>
        <a href="{{ route('ideas.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-center font-semibold text-white">+ New idea</a>
    </div>

    <div class="mt-7 flex flex-wrap gap-2">
        <a href="{{ route('ideas.index') }}" class="rounded-full px-4 py-2 text-sm {{ $activeStatus === 'all' ? 'bg-slate-900 text-white' : 'bg-white ring-1 ring-slate-200' }}">All</a>
        @foreach ($statuses as $status)
            <a href="{{ route('ideas.index', ['status' => $status->value]) }}" class="rounded-full px-4 py-2 text-sm {{ $activeStatus === $status->value ? 'bg-slate-900 text-white' : 'bg-white ring-1 ring-slate-200' }}">{{ $status->label() }}</a>
        @endforeach
    </div>

    @if ($ideas->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed bg-white p-12 text-center">
            <h2 class="text-xl font-semibold">Nothing here yet</h2>
            <p class="mt-2 text-slate-500">Create your first idea and start planning.</p>
            <a href="{{ route('ideas.create') }}" class="mt-5 inline-block font-semibold text-indigo-700">Create an idea →</a>
        </div>
    @else
        <div class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($ideas as $idea)
                <a href="{{ route('ideas.show', $idea) }}" class="group overflow-hidden rounded-2xl border bg-white transition hover:-translate-y-0.5 hover:shadow-md">
                    @if ($idea->featured_image)
                        <img src="{{ asset('storage/'.$idea->featured_image) }}" alt="" class="h-40 w-full object-cover">
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">{{ $idea->status->label() }}</span>
                            <span class="text-xs text-slate-400">{{ $idea->steps_count }} steps</span>
                        </div>
                        <h2 class="mt-4 text-lg font-bold group-hover:text-indigo-700">{{ $idea->title }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-500">{{ $idea->description }}</p>
                        <p class="mt-4 text-xs text-slate-400">{{ $idea->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $ideas->links() }}</div>
    @endif
</x-layout>
