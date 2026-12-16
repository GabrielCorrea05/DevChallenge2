<x-guest-layout>
    <div class="mb-7">
        <h1 class="text-[20px] font-semibold tracking-tight text-stone-900">Crear cuenta</h1>
        <p class="mt-1 text-[13px] text-stone-500">Tarda diez segundos. Después podrás invitar a quien quieras a tus listas.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Nombre</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Repite la contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
            class="h-10 w-full rounded-lg bg-stone-900 text-[13px] font-medium text-white transition hover:bg-stone-800">
            Crear cuenta
        </button>
    </form>

    <x-google-login-button />

    <p class="mt-6 text-center text-[13px] text-stone-500">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="font-medium text-stone-900 underline-offset-2 hover:underline">Entrar</a>
    </p>
</x-guest-layout>
