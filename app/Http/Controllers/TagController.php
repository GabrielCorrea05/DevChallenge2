<?php

namespace App\Http\Controllers;

use App\Models\ShoppingList;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function store(Request $request, ShoppingList $list): RedirectResponse
    {
        $this->authorize('view', $list);

        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        Tag::firstOrCreate([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
        ]);

        return redirect()->route('lists.index', ['list_id' => $list->id])
            ->with('status', 'Etiqueta guardada en tu cuenta.');
    }
}
