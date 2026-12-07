<?php

namespace App\Http\Controllers;

use App\Enums\IdeaStatus;
use App\Http\Requests\IdeaRequest;
use App\Models\Idea;
use App\Notifications\IdeaPublished;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IdeaController extends Controller
{
    public function index(Request $request): View
    {
        $ideas = $request->user()->ideas()
            ->status($request->string('status')->toString())
            ->withCount('steps')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('ideas.index', [
            'ideas' => $ideas,
            'statuses' => IdeaStatus::cases(),
            'activeStatus' => $request->string('status')->toString() ?: 'all',
        ]);
    }

    public function create(): View
    {
        return view('ideas.create', ['statuses' => IdeaStatus::cases()]);
    }

    public function store(IdeaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('featured_image');
        unset($data['featured_image'], $data['steps']);

        if ($image) {
            $data['featured_image'] = $image->store('ideas', 'public');
        }

        $idea = DB::transaction(function () use ($request, $data) {
            $idea = $request->user()->ideas()->create($data);

            foreach ($request->validated('steps', []) as $index => $step) {
                $idea->steps()->create([
                    'description' => $step['description'],
                    'completed' => $step['completed'] ?? false,
                    'position' => $index,
                ]);
            }

            return $idea;
        });

        $request->user()->notify(new IdeaPublished($idea));

        return redirect()->route('ideas.show', $idea)->with('success', 'Idea created successfully.');
    }

    public function show(Idea $idea): View
    {
        $this->authorize('view', $idea);

        return view('ideas.show', ['idea' => $idea->load('steps')]);
    }

    public function edit(Idea $idea): View
    {
        $this->authorize('update', $idea);

        return view('ideas.edit', ['idea' => $idea->load('steps'), 'statuses' => IdeaStatus::cases()]);
    }

    public function update(IdeaRequest $request, Idea $idea): RedirectResponse
    {
        $this->authorize('update', $idea);

        $data = $request->validated();
        $image = $request->file('featured_image');
        unset($data['featured_image'], $data['steps']);

        if ($image) {
            if ($idea->featured_image) {
                Storage::disk('public')->delete($idea->featured_image);
            }
            $data['featured_image'] = $image->store('ideas', 'public');
        }

        DB::transaction(function () use ($idea, $data, $request) {
            $idea->update($data);
            $idea->steps()->delete();

            foreach ($request->validated('steps', []) as $index => $step) {
                $idea->steps()->create([
                    'description' => $step['description'],
                    'completed' => $step['completed'] ?? false,
                    'position' => $index,
                ]);
            }
        });

        return redirect()->route('ideas.show', $idea)->with('success', 'Idea updated successfully.');
    }

    public function destroy(Idea $idea): RedirectResponse
    {
        $this->authorize('delete', $idea);

        if ($idea->featured_image) {
            Storage::disk('public')->delete($idea->featured_image);
        }

        $idea->delete();

        return redirect()->route('ideas.index')->with('success', 'Idea deleted.');
    }
}
