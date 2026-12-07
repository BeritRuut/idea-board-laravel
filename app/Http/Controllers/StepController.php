<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StepController extends Controller
{
    public function update(Request $request, Idea $idea, Step $step): RedirectResponse
    {
        $this->authorize('update', $idea);
        abort_unless($step->idea_id === $idea->id, 404);

        $step->update(['completed' => ! $step->completed]);

        return back()->with('success', 'Step updated.');
    }
}
