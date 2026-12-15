<li x-data="{ editing: false }" class="border-b border-stone-100 last:border-0">
    <div class="group flex items-start gap-3 py-2.5">
        <form action="{{ route('products.toggle', $product) }}" method="POST" class="pt-0.5">
            @csrf
            @method('PATCH')
            <input type="checkbox" {{ $product->is_completed ? 'checked' : '' }}
                onchange="this.form.submit()"
                aria-label="Marcar {{ $product->name }} como completado"
                class="h-[18px] w-[18px] cursor-pointer rounded border-stone-300 text-stone-900 focus:ring-stone-900" />
        </form>

        <div class="min-w-0 flex-1">
            <p class="text-sm {{ $product->is_completed ? 'text-stone-400 line-through' : 'text-stone-900' }}">
                {{ $product->name }}
            </p>
            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[12px] text-stone-500">
                @if ($product->quantity)
                    <span>{{ $product->quantity }}</span>
                @endif
                @if ($product->notes)
                    <span class="text-stone-400">{{ $product->notes }}</span>
                @endif
                @foreach ($product->tags as $tag)
                    <span class="inline-flex items-center gap-1 text-stone-500">
                        <span class="h-1.5 w-1.5 rounded-full bg-stone-400"></span>{{ $tag->name }}
                    </span>
                @endforeach
                @if ($product->is_completed && $product->completedByUser)
                    <span class="text-stone-400">por {{ $product->completedByUser->name }}</span>
                @endif
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-1 opacity-100 transition focus-within:opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
            <button type="button" @click="editing = !editing"
                class="rounded px-1.5 py-1 text-[12px] text-stone-500 hover:text-stone-900">
                <span x-text="editing ? 'Cerrar' : 'Editar'">Editar</span>
            </button>

            <form action="{{ route('products.destroy', $product) }}" method="POST"
                onsubmit="return confirm('¿Quitar este artículo de la lista?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded px-1.5 py-1 text-[12px] text-stone-500 hover:text-red-700">
                    Quitar
                </button>
            </form>
        </div>
    </div>

    <div x-show="editing" style="display: none" class="pb-3 pl-8">
        <form action="{{ route('products.update', $product) }}" method="POST"
            class="grid grid-cols-2 gap-x-4 gap-y-2 sm:grid-cols-12 sm:items-end">
            @csrf
            @method('PATCH')

            <div class="col-span-2 sm:col-span-4">
                <label class="block text-[10px] uppercase tracking-[0.06em] text-stone-400" for="name-{{ $product->id }}">Artículo</label>
                <input id="name-{{ $product->id }}" type="text" name="name" value="{{ $product->name }}" required
                    class="w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1 text-sm focus:border-stone-900 focus:ring-0" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[10px] uppercase tracking-[0.06em] text-stone-400" for="qty-{{ $product->id }}">Cantidad</label>
                <input id="qty-{{ $product->id }}" type="text" name="quantity" value="{{ $product->quantity }}"
                    class="w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1 text-sm focus:border-stone-900 focus:ring-0" />
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[10px] uppercase tracking-[0.06em] text-stone-400" for="cat-{{ $product->id }}">Categoría</label>
                <input id="cat-{{ $product->id }}" type="text" name="category" value="{{ $product->category?->name }}" list="category-names"
                    class="w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1 text-sm focus:border-stone-900 focus:ring-0" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[10px] uppercase tracking-[0.06em] text-stone-400" for="notes-{{ $product->id }}">Notas</label>
                <input id="notes-{{ $product->id }}" type="text" name="notes" value="{{ $product->notes }}"
                    class="w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1 text-sm focus:border-stone-900 focus:ring-0" />
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="h-8 w-full rounded-md bg-stone-900 text-[12px] font-medium text-white hover:bg-stone-800">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</li>
