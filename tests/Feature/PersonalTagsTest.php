<?php

use App\Models\ShoppingList;
use App\Models\User;

test('a saved tag is available in every list for its creator', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();
    $first = ShoppingList::create(['name' => 'Casa', 'owner_id' => $owner->id]);
    $second = ShoppingList::create(['name' => 'Rebost', 'owner_id' => $owner->id]);
    $first->members()->attach($member->id);

    $url = route('tags.store', $first);
    $this->actingAs($owner)->post($url, ['name' => 'Mercat local'])->assertRedirect();
    $this->post($url, ['name' => 'Mercat local'])->assertRedirect();
    $this->assertDatabaseCount('tags', 1);

    $this->get(route('lists.index', ['list_id' => $second->id]))->assertSee('Mercat local');
    $this->actingAs($member)->get(route('lists.index', ['list_id' => $first->id]))
        ->assertDontSee('Mercat local');
});
