<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $member;

    private User $stranger;

    private ShoppingList $list;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create(['email' => 'owner@example.com']);
        $this->member = User::factory()->create(['email' => 'member@example.com']);
        $this->stranger = User::factory()->create(['email' => 'stranger@example.com']);

        $this->list = ShoppingList::create(['name' => 'Compra casa', 'owner_id' => $this->owner->id]);
        $this->list->members()->attach($this->owner->id, ['role' => 'owner']);
        $this->list->members()->attach($this->member->id, ['role' => 'member']);
    }

    private function product(): Product
    {
        return Product::create([
            'list_id' => $this->list->id,
            'name' => 'Llet',
            'is_completed' => false,
            'created_by' => $this->owner->id,
        ]);
    }

    public function test_a_stranger_cannot_add_products(): void
    {
        $this->actingAs($this->stranger)
            ->post(route('products.store', $this->list), ['name' => 'Pa', 'category' => 'Forn'])
            ->assertForbidden();

        $this->assertDatabaseMissing('products', ['name' => 'Pa']);
    }

    public function test_a_stranger_cannot_toggle_a_product(): void
    {
        $product = $this->product();

        $this->actingAs($this->stranger)
            ->patch(route('products.toggle', $product))
            ->assertForbidden();

        $this->assertFalse($product->fresh()->is_completed);
    }

    public function test_a_stranger_cannot_edit_or_delete_a_product(): void
    {
        $product = $this->product();

        $this->actingAs($this->stranger)
            ->patch(route('products.update', $product), ['name' => 'Hackeado'])
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Llet']);
    }

    public function test_a_stranger_cannot_share_a_list(): void
    {
        $this->actingAs($this->stranger)
            ->post(route('lists.share', $this->list), ['email' => 'nuevo@example.com'])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'nuevo@example.com']);
    }

    public function test_a_stranger_cannot_touch_categories(): void
    {
        $category = Category::create(['list_id' => $this->list->id, 'name' => 'Làctics']);

        $this->actingAs($this->stranger)
            ->post(route('categories.store', $this->list), ['name' => 'Intruso'])
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->patch(route('categories.update', $category), ['name' => 'Intruso'])
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->delete(route('categories.destroy', $category))
            ->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Làctics']);
    }

    public function test_a_member_can_manage_the_shared_list(): void
    {
        $product = $this->product();

        $this->actingAs($this->member)
            ->post(route('products.store', $this->list), ['name' => 'Ous', 'category' => 'Frescos'])
            ->assertRedirect();

        $this->actingAs($this->member)
            ->patch(route('products.toggle', $product))
            ->assertRedirect();

        $this->assertTrue($product->fresh()->is_completed);

        $this->actingAs($this->member)
            ->post(route('categories.store', $this->list), ['name' => 'Congelats'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['list_id' => $this->list->id, 'name' => 'Congelats']);
    }

    public function test_only_the_owner_can_delete_the_list(): void
    {
        $this->actingAs($this->member)
            ->delete(route('lists.destroy', $this->list))
            ->assertForbidden();

        $this->assertDatabaseHas('lists', ['id' => $this->list->id]);

        $this->actingAs($this->owner)
            ->delete(route('lists.destroy', $this->list))
            ->assertRedirect();

        $this->assertDatabaseMissing('lists', ['id' => $this->list->id]);
    }
}
