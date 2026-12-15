<x-app-layout>
    <div class="min-h-screen bg-stone-50">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-10">

            @if (session('status'))
                <p class="mb-6 rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2 text-sm text-emerald-800">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <ul class="mb-6 space-y-1 rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <header class="flex items-baseline justify-between gap-4">
                <div>
                    <h1 class="text-[19px] font-semibold tracking-tight text-stone-900">Mis listas</h1>
                    <p class="mt-0.5 text-[13px] text-stone-500">
                        {{ $lists->count() }} {{ $lists->count() === 1 ? 'lista' : 'listas' }}
                        <span class="text-stone-300">·</span>
                        {{ Auth::user()->name }}
                    </p>
                </div>
            </header>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                <select
                    onchange="if (this.value) window.location.href = '{{ route('lists.index') }}?list_id=' + this.value"
                    class="h-10 flex-1 rounded-lg border-stone-300 bg-white text-[13px] text-stone-800 focus:border-stone-900 focus:ring-stone-900">
                    <option value="" disabled {{ ! $activeList ? 'selected' : '' }}>Elige una lista</option>
                    @foreach ($lists as $list)
                        <option value="{{ $list->id }}" {{ $activeList && $activeList->id === $list->id ? 'selected' : '' }}>
                            {{ $list->name }}{{ $list->owner_id === Auth::id() ? '' : ' · compartida' }}
                        </option>
                    @endforeach
                </select>

                <form action="{{ route('lists.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nueva lista" required
                        class="h-10 flex-1 rounded-lg border-stone-300 bg-white text-[13px] placeholder:text-stone-400 focus:border-stone-900 focus:ring-stone-900 sm:w-48" />
                    <button type="submit"
                        class="h-10 rounded-lg bg-stone-900 px-4 text-[13px] font-medium text-white transition hover:bg-stone-800">
                        Crear
                    </button>
                </form>
            </div>

            @if ($activeList)
                <section class="mt-8 rounded-xl border border-stone-200 bg-white">
                    <div class="flex flex-col gap-4 border-b border-stone-100 px-5 py-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h2 class="text-[17px] font-semibold text-stone-900">{{ $activeList->name }}</h2>
                            <p class="mt-0.5 text-[13px] text-stone-500">
                                {{ $activeList->products->count() }} {{ $activeList->products->count() === 1 ? 'artículo' : 'artículos' }}
                                <span class="text-stone-300">·</span>
                                {{ $activeList->members->count() }} {{ $activeList->members->count() === 1 ? 'persona' : 'personas' }}
                                <span class="text-stone-300">·</span>
                                creada por {{ $activeList->owner->name }}
                            </p>
                        </div>

                        @if ($activeList->owner_id === Auth::id())
                            <form action="{{ route('lists.destroy', $activeList) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar esta lista y todo su contenido?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] text-stone-500 transition hover:text-red-700">
                                    Eliminar lista
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="border-b border-stone-100 px-5 py-4">
                        <div class="flex items-center justify-between text-[13px]">
                            <span class="text-stone-600">
                                {{ $activeList->products->where('is_completed', true)->count() }} de {{ $activeList->products->count() }} en la cesta
                            </span>
                            <span class="text-stone-400 tabular-nums">
                                {{ $activeList->products->count() > 0 ? round(($activeList->products->where('is_completed', true)->count() / $activeList->products->count()) * 100) : 0 }}%
                            </span>
                        </div>
                        <div class="mt-2 h-[3px] w-full rounded-full bg-stone-100">
                            <div class="h-[3px] rounded-full bg-emerald-600"
                                style="width: {{ $activeList->products->count() > 0 ? round(($activeList->products->where('is_completed', true)->count() / $activeList->products->count()) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="border-b border-stone-100 px-5 py-4"
                        x-data="{
                            name: '',
                            category: '',
                            tag: '',
                            keywords: {{ Js::from($categoryKeywords) }},
                            suggestCategory() {
                                const words = this.name.toLowerCase().trim().split(/\s+/);
                                for (const word of words) {
                                    if (this.keywords[word]) {
                                        this.category = this.keywords[word];
                                        break;
                                    }
                                }
                            }
                        }">
                        <form action="{{ route('products.store', $activeList) }}" method="POST"
                            class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-12 sm:items-end">
                            @csrf

                            <div class="sm:col-span-4">
                                <label for="product-name" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Artículo</label>
                                <input id="product-name" type="text" name="name" x-model="name" @input="suggestCategory" required
                                    placeholder="Llet"
                                    class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1.5 text-sm text-stone-900 placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="product-quantity" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Cantidad</label>
                                <input id="product-quantity" type="text" name="quantity" placeholder="1 L"
                                    class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1.5 text-sm text-stone-900 placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="product-category" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Categoría</label>
                                <input id="product-category" type="text" name="category" x-model="category" required list="category-names"
                                    placeholder="Làctics"
                                    class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1.5 text-sm text-stone-900 placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="product-tag" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Etiqueta</label>
                                <select id="product-tag" name="tag" x-model="tag"
                                    class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-1.5 text-sm text-stone-900 focus:border-stone-900 focus:ring-0">
                                    <option value="">Ninguna</option>
                                    <option value="Bonpreu-Esclat">Bonpreu-Esclat</option>
                                    <option value="Mercadona">Mercadona</option>
                                    <option value="Urgente">Urgente</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit"
                                    class="h-9 w-full rounded-lg bg-stone-900 text-[13px] font-medium text-white transition hover:bg-stone-800">
                                    Añadir
                                </button>
                            </div>
                        </form>

                        @if ($catalog->isNotEmpty())
                            <div class="mt-4 flex flex-wrap items-center gap-1.5">
                                <span class="mr-1 text-[11px] uppercase tracking-[0.06em] text-stone-400">Habituales</span>
                                @foreach ($catalog as $item)
                                    <form action="{{ route('products.quick', $activeList) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $item->name }}">
                                        <input type="hidden" name="category" value="{{ $item->category_name }}">
                                        <button type="submit"
                                            class="rounded-full border border-stone-200 px-2.5 py-1 text-[12px] text-stone-600 transition hover:border-stone-400 hover:text-stone-900">
                                            {{ $item->name }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <datalist id="category-names">
                        @foreach ($activeList->categories as $category)
                            <option value="{{ $category->name }}"></option>
                        @endforeach
                    </datalist>

                    <div class="px-5 py-4">
                        @forelse ($groupedProducts as $categoryName => $products)
                            <div class="{{ $loop->first ? '' : 'mt-6' }}">
                                <div class="flex items-baseline justify-between">
                                    <h3 class="text-[11px] font-medium uppercase tracking-[0.08em] text-stone-500">{{ $categoryName }}</h3>
                                    <span class="text-[11px] tabular-nums text-stone-400">{{ $products->count() }}</span>
                                </div>

                                <ul class="mt-1">
                                    @foreach ($products as $product)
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
                                                        onsubmit="return confirm('¿Quitar «{{ $product->name }}» de la lista?');">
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
                                    @endforeach
                                </ul>
                            </div>
                        @empty
                            <p class="py-8 text-center text-[13px] text-stone-400">
                                Esta lista está vacía. Añade el primer artículo arriba.
                            </p>
                        @endforelse
                    </div>

                    <div class="border-t border-stone-100 px-5 py-4">
                        <details class="group">
                            <summary class="flex cursor-pointer select-none items-center justify-between text-[13px] text-stone-600 hover:text-stone-900">
                                <span>Categorías <span class="tabular-nums text-stone-400">{{ $activeList->categories->count() }}</span></span>
                                <span class="text-stone-400 transition-transform group-open:rotate-180">⌄</span>
                            </summary>

                            <div class="mt-3 space-y-2">
                                @forelse ($activeList->categories as $category)
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('categories.update', $category) }}" method="POST" class="flex flex-1 items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="name" value="{{ $category->name }}" required
                                                aria-label="Nombre de la categoría {{ $category->name }}"
                                                class="w-full border-0 border-b border-transparent bg-transparent px-0 py-1 text-sm text-stone-800 hover:border-stone-200 focus:border-stone-900 focus:ring-0" />
                                            <button type="submit" class="shrink-0 rounded px-1.5 py-1 text-[12px] text-stone-500 hover:text-stone-900">
                                                Guardar
                                            </button>
                                        </form>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            onsubmit="return confirm('¿Eliminar la categoría «{{ $category->name }}»? Sus artículos pasarán a «Sin categoría».');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="shrink-0 rounded px-1.5 py-1 text-[12px] text-stone-400 hover:text-red-700">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-[13px] text-stone-400">Sin categorías todavía.</p>
                                @endforelse

                                <form action="{{ route('categories.store', $activeList) }}" method="POST" class="flex items-center gap-2 pt-2">
                                    @csrf
                                    <input type="text" name="name" placeholder="Nueva categoría" required
                                        aria-label="Nombre de la nueva categoría"
                                        class="w-full border-0 border-b border-stone-200 bg-transparent px-0 py-1 text-sm placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
                                    <button type="submit" class="shrink-0 rounded px-1.5 py-1 text-[12px] font-medium text-stone-700 hover:text-stone-900">
                                        Añadir
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>

                    <div class="border-t border-stone-100 px-5 py-4">
                        <details class="group">
                            <summary class="flex cursor-pointer select-none items-center justify-between text-[13px] text-stone-600 hover:text-stone-900">
                                <span>Personas con acceso <span class="tabular-nums text-stone-400">{{ $activeList->members->count() }}</span></span>
                                <span class="text-stone-400 transition-transform group-open:rotate-180">⌄</span>
                            </summary>

                            <div class="mt-3 space-y-1.5">
                                @foreach ($activeList->members as $member)
                                    <div class="flex items-center justify-between text-[13px]">
                                        <span class="text-stone-700">{{ $member->email }}</span>
                                        <span class="text-stone-400">{{ $member->id === $activeList->owner_id ? 'propietario' : 'miembro' }}</span>
                                    </div>
                                @endforeach

                                <form action="{{ route('lists.share', $activeList) }}" method="POST" class="flex items-center gap-2 pt-2">
                                    @csrf
                                    <input type="email" name="email" placeholder="correo@ejemplo.com" required
                                        aria-label="Correo de la persona a invitar"
                                        class="w-full border-0 border-b border-stone-200 bg-transparent px-0 py-1 text-sm placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
                                    <button type="submit" class="shrink-0 rounded px-1.5 py-1 text-[12px] font-medium text-stone-700 hover:text-stone-900">
                                        Dar acceso
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>

                    @if ($activeList->activities->isNotEmpty())
                        <div class="border-t border-stone-100 px-5 py-4">
                            <h3 class="text-[11px] font-medium uppercase tracking-[0.08em] text-stone-500">Actividad reciente</h3>
                            <ul class="mt-2 space-y-1">
                                @foreach ($activeList->activities->take(6) as $activity)
                                    <li class="flex items-baseline justify-between gap-3 text-[12px] text-stone-500">
                                        <span class="truncate">
                                            <span class="text-stone-700">{{ $activity->user?->name ?? 'Alguien' }}</span>
                                            {{ $activity->action }}
                                            <span class="text-stone-700">{{ $activity->subject_name }}</span>
                                        </span>
                                        <span class="shrink-0 text-stone-400">{{ $activity->created_at?->diffForHumans() }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @else
                <div class="mt-10 rounded-xl border border-dashed border-stone-300 px-6 py-12 text-center">
                    <p class="text-[14px] text-stone-600">Elige una lista o crea la primera.</p>
                    <p class="mt-1 text-[13px] text-stone-400">Podrás compartirla y editarla entre varias personas.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
