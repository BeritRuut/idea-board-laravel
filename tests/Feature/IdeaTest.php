<?php

use App\Models\Idea;
use App\Models\User;

it('shows only the signed in users ideas', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $mine = Idea::factory()->for($owner)->create(['title' => 'My private idea']);
    Idea::factory()->for($other)->create(['title' => 'Someone elses idea']);

    $this->actingAs($owner)->get('/ideas')
        ->assertOk()
        ->assertSee('My private idea')
        ->assertDontSee('Someone elses idea');
});

it('creates an idea for the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/ideas', [
        'title' => 'Build a useful app',
        'description' => 'A detailed description.',
        'status' => 'draft',
        'links' => [],
        'steps' => [['description' => 'Plan the first feature']],
    ])->assertRedirect();

    $this->assertDatabaseHas('ideas', [
        'user_id' => $user->id,
        'title' => 'Build a useful app',
    ]);
    $this->assertDatabaseHas('steps', ['description' => 'Plan the first feature']);
});

it('prevents another user from viewing an idea', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $idea = Idea::factory()->for($owner)->create();

    $this->actingAs($stranger)->get(route('ideas.show', $idea))->assertForbidden();
});
