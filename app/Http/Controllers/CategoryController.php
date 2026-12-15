<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\ShoppingList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * CRUD de categorías de una lista.
 *
 * Cualquier usuario con acceso a la lista (propietario o miembro) puede crear,
 * renombrar y eliminar categorías.
 */
class CategoryController extends Controller
{
    public function store(Request $request, ShoppingList $list): RedirectResponse
    {
        $this->authorize('update', $list);

        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')->where('list_id', $list->id),
            ],
        ]);

        $category = Category::create([
            'list_id' => $list->id,
            'name' => trim($validated['name']),
            'position' => (int) $list->categories()->max('position') + 1,
        ]);

        $this->log($list, 'creó la categoría', $category->name);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Categoría «'.$category->name.'» creada.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $list = $category->shoppingList;

        $this->authorize('update', $list);

        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')
                    ->where('list_id', $list->id)
                    ->ignore($category->id),
            ],
        ]);

        $oldName = $category->name;

        // Los productos apuntan por category_id, así que el renombrado se aplica
        // automáticamente a todos los artículos de la categoría.
        $category->update([
            'name' => trim($validated['name']),
        ]);

        $this->log($list, 'renombró la categoría «'.$oldName.'» como', $category->name);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Categoría actualizada.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $list = $category->shoppingList;

        $this->authorize('update', $list);

        $name = $category->name;

        // products.category_id es nullOnDelete: los artículos no se borran, pasan
        // a "Sin categoría" para poder reasignarlos desde el formulario.
        $category->delete();

        $this->log($list, 'eliminó la categoría', $name);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Categoría «'.$name.'» eliminada. Sus productos quedan en «Sin categoría».');
    }

    private function log(ShoppingList $list, string $action, string $subject): void
    {
        Activity::create([
            'list_id' => $list->id,
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_name' => $subject,
            'created_at' => now(),
        ]);
    }
}
