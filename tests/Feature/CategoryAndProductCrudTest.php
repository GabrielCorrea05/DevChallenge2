<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAndProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private ShoppingList $list;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->list = ShoppingList::create(['name' => 'Compra setmana', 'owner_id' => $this->user->id]);
        $this->list->members()->attach($this->user->id, ['role' => 'owner']);
    }

    public function test_a_category_can_be_created_with_a_name(): void
    {
        $this->actingAs($this->user)
            ->post(route('categories.store', $this->list), ['name' => 'Làctics'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'list_id' => $this->list->id,
            'name' => 'Làctics',
        ]);
    }

    public function test_duplicate_category_names_in_the_same_list_are_rejected(): void
    {
        Category::create(['list_id' => $this->list->id, 'name' => 'Forn']);

        $this->actingAs($this->user)
            ->post(route('categories.store', $this->list), ['name' => 'Forn'])
            ->assertSessionHasErrors('name');

        $this->assertSame(1, Category::where('name', 'Forn')->count());
    }

    public function test_the_same_category_name_can_exist_in_two_different_lists(): void
    {
        $other = ShoppingList::create(['name' => 'Altres', 'owner_id' => $this->user->id]);
        Category::create(['list_id' => $other->id, 'name' => 'Forn']);

        $this->actingAs($this->user)
            ->post(route('categories.store', $this->list), ['name' => 'Forn'])
            ->assertRedirect();

        $this->assertSame(2, Category::where('name', 'Forn')->count());
    }

    public function test_renaming_a_category_keeps_its_products(): void
    {
        $category = Category::create(['list_id' => $this->list->id, 'name' => 'Lactics']);
        $product = Product::create([
            'list_id' => $this->list->id,
            'category_id' => $category->id,
            'name' => 'Llet',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->patch(route('categories.update', $category), ['name' => 'Làctics'])
            ->assertRedirect();

        $this->assertSame('Làctics', $category->fresh()->name);
        $this->assertSame($category->id, $product->fresh()->category_id);
    }

    public function test_deleting_a_category_keeps_its_products_uncategorised(): void
    {
        $category = Category::create(['list_id' => $this->list->id, 'name' => 'Forn']);
        $product = Product::create([
            'list_id' => $this->list->id,
            'category_id' => $category->id,
            'name' => 'Pa',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'category_id' => null]);
    }

    public function test_a_product_can_be_edited_and_moved_to_another_category(): void
    {
        $lactics = Category::create(['list_id' => $this->list->id, 'name' => 'Làctics']);
        $product = Product::create([
            'list_id' => $this->list->id,
            'category_id' => $lactics->id,
            'name' => 'Llet',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->patch(route('products.update', $product), [
                'name' => 'Llet semidesnatada',
                'category' => 'Begudes',
                'quantity' => '2 litres',
                'notes' => 'Marca blanca',
            ])
            ->assertRedirect();

        $product->refresh();

        $this->assertSame('Llet semidesnatada', $product->name);
        $this->assertSame('2 litres', $product->quantity);
        $this->assertSame('Marca blanca', $product->notes);
        $this->assertSame('Begudes', $product->category->name);
    }

    public function test_marking_a_product_as_completed_does_not_delete_it(): void
    {
        $product = Product::create([
            'list_id' => $this->list->id,
            'name' => 'Ous',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->patch(route('products.toggle', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'is_completed' => true]);
    }
}
