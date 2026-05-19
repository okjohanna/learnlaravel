<?php

use App\Models\User;

it('shows all ideas', function () {
    $this->actingAs($user = User::factory()->create());
    
    $user->idea()->create([
        'description' => 'Finish this lesson',
    ]);

    visit('/ideas')
        ->assertSee('Finish this lesson');
});

it('shows a single idea', function () {

});

it('shows an edit form to update an idea', function () {

});