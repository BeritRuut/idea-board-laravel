@php($editing = isset($idea))
<form method="POST" action="{{ $editing ? route('ideas.update', $idea) : route('ideas.store') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($editing) @method('PUT') @endif

    <label class="block text-sm font-medium">Title
        <input name="title" value="{{ old('title', $idea->title ?? '') }}" required maxlength="120" class="mt-1 w-full rounded-lg border px-3 py-2">
        <x-field-error name="title"/>
    </label>

    <label class="block text-sm font-medium">Description
        <textarea name="description" rows="6" required class="mt-1 w-full rounded-lg border px-3 py-2">{{ old('description', $idea->description ?? '') }}</textarea>
        <x-field-error name="description"/>
    </label>

    <label class="block text-sm font-medium">Status
        <select name="status" class="mt-1 w-full rounded-lg border px-3 py-2">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', isset($idea) ? $idea->status->value : 'draft') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <x-field-error name="status"/>
    </label>

    <label class="block text-sm font-medium">Links (one URL per line)
        <textarea name="links[]" rows="3" placeholder="https://example.com" class="mt-1 w-full rounded-lg border px-3 py-2">{{ old('links.0', $idea->links[0] ?? '') }}</textarea>
        <x-field-error name="links.0"/>
    </label>

    <label class="block text-sm font-medium">Featured image
        <input type="file" name="featured_image" accept="image/*" class="mt-1 block w-full text-sm">
        <x-field-error name="featured_image"/>
    </label>

    <div>
        <p class="text-sm font-medium">Action steps</p>
        <div id="steps" class="mt-2 space-y-2">
            @forelse (old('steps', isset($idea) ? $idea->steps->toArray() : []) as $i => $step)
                <input name="steps[{{ $i }}][description]" value="{{ $step['description'] }}" placeholder="A small next step" class="w-full rounded-lg border px-3 py-2">
            @empty
                <input name="steps[0][description]" placeholder="A small next step" class="w-full rounded-lg border px-3 py-2">
            @endforelse
        </div>
        <button type="button" id="add-step" class="mt-2 text-sm font-semibold text-indigo-700">+ Add another step</button>
    </div>

    <div class="flex items-center gap-3">
        <button class="rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white">{{ $editing ? 'Save changes' : 'Create idea' }}</button>
        <a href="{{ $editing ? route('ideas.show', $idea) : route('ideas.index') }}" class="text-sm text-slate-600">Cancel</a>
    </div>
</form>
