<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\CategoryKeyword;
use App\Models\ProductTemplate;
use App\Models\ShoppingList;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShoppingListController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $lists = ShoppingList::where('owner_id', $user->id)
            ->orWhereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with(['owner', 'members'])
            ->latest()
            ->get();

        $selectedListId = $request->query('list_id', $lists->first()?->id);
        $activeList = null;
        $groupedProducts = collect();

        if ($selectedListId) {
            $activeList = $lists->firstWhere('id', (int) $selectedListId);

            if ($activeList) {
                $activeList->load([
                    'categories',
                    'tags',
                    'members',
                    'owner',
                    'activities.user',
                    'products' => function ($query) {
                        $query->with(['category', 'tags', 'completedByUser', 'createdByUser'])
                            ->orderBy('is_completed')
                            ->latest();
                    },
                ]);

                $groupedProducts = $activeList->products->where('is_completed', false)->groupBy(function ($product) {
                    return $product->category ? $product->category->name : 'Sin categoría';
                });
            }
        }

        $catalog = ProductTemplate::orderBy('name')->get();
        $keywords = CategoryKeyword::pluck('category_name', 'keyword')->toArray();

        return view('shopping-lists.index', [
            'lists' => $lists,
            'activeList' => $activeList,
            'groupedProducts' => $groupedProducts,
            'personalTags' => Tag::where('user_id', $user->id)->orderBy('name')->pluck('name'),
            'catalog' => $catalog,
            'categoryKeywords' => $keywords,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $user = Auth::user();

        $list = ShoppingList::create([
            'name' => $validated['name'],
            'owner_id' => $user->id,
            'color' => $validated['color'] ?? '#4f46e5',
        ]);

        $list->members()->attach($user->id, ['role' => 'owner']);

        $defaultCategories = [
            ['name' => 'Làctics', 'position' => 1],
            ['name' => 'Forn', 'position' => 2],
            ['name' => 'Frescos', 'position' => 3],
            ['name' => 'Begudes', 'position' => 4],
            ['name' => 'Fruits secs', 'position' => 5],
            ['name' => 'Carnisseria', 'position' => 6],
            ['name' => 'Fruita', 'position' => 7],
        ];

        foreach ($defaultCategories as $category) {
            Category::create([
                'list_id' => $list->id,
                'name' => $category['name'],
                'position' => $category['position'],
            ]);
        }

        $defaultTags = [
            ['name' => 'Mercadona', 'color' => '#10b981'],
            ['name' => 'Bonpreu-Esclat', 'color' => '#f97316'],
            ['name' => 'Urgente', 'color' => '#ef4444'],
        ];

        foreach ($defaultTags as $tag) {
            Tag::create([
                'list_id' => $list->id,
                'name' => $tag['name'],
                'color' => $tag['color'],
            ]);
        }

        Activity::create([
            'list_id' => $list->id,
            'user_id' => $user->id,
            'action' => 'creó la lista',
            'subject_name' => $list->name,
            'created_at' => now(),
        ]);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Lista creada con éxito.');
    }

    public function share(Request $request, ShoppingList $list): RedirectResponse
    {
        $this->authorize('share', $list);

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = Auth::user();

        $targetUser = User::where('email', strtolower($validated['email']))->first();

        if (! $targetUser) {
            throw ValidationException::withMessages([
                'email' => 'Esta persona debe registrarse antes de recibir la lista.',
            ]);
        }

        if ($targetUser->id === $list->owner_id || $list->members()->whereKey($targetUser->id)->exists()) {
            return back()->with('status', 'Esta persona ya tiene acceso.');
        }

        $list->members()->syncWithoutDetaching([$targetUser->id]);

        Activity::create([
            'list_id' => $list->id,
            'user_id' => $user->id,
            'action' => 'compartió la lista con',
            'subject_name' => $validated['email'],
            'created_at' => now(),
        ]);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Acceso concedido a ' . $validated['email']);
    }

    public function destroy(ShoppingList $list): RedirectResponse
    {
        $user = Auth::user();

        if ($list->owner_id !== $user->id) {
            abort(403);
        }

        $list->delete();

        return redirect()->route('lists.index')
            ->with('status', 'Lista eliminada con éxito.');
    }
}
