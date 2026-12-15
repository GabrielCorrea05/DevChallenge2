<x-guest-layout>
    <div class="mb-7">
        <h1 class="text-[20px] font-semibold tracking-tight text-stone-900">Entra en tu lista</h1>
        <p class="mt-1 text-[13px] text-stone-500">Las listas que compartes con otras personas, en un solo sitio.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Correo electrónico</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 placeholder:text-stone-300 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-[11px] font-medium uppercase tracking-[0.06em] text-stone-500">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="mt-1 w-full border-0 border-b border-stone-300 bg-transparent px-0 py-2 text-sm text-stone-900 focus:border-stone-900 focus:ring-0" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900" />
                <span class="ms-2 text-[13px] text-stone-600">Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[13px] text-stone-500 underline-offset-2 hover:text-stone-900 hover:underline">
                    He olvidado la contraseña
                </a>
            @endif
        </div>

        <button type="submit"
            class="h-10 w-full rounded-lg bg-stone-900 text-[13px] font-medium text-white transition hover:bg-stone-800">
            Entrar
        </button>
    </form>

    <x-google-login-button />

    <p class="mt-6 text-center text-[13px] text-stone-500">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="font-medium text-stone-900 underline-offset-2 hover:underline">Crear una</a>
    </p>

    <div class="mt-8 border-t border-stone-100 pt-4">
        <p class="text-[11px] uppercase tracking-[0.06em] text-stone-400">Cuentas de prueba</p>
        <p class="mt-1 text-[12px] text-stone-500">test@example.com · contraseña <span class="text-stone-700">password</span></p>
        <p class="text-[12px] text-stone-500">oscar@ejemplo.com · contraseña <span class="text-stone-700">password</span></p>
    </div>
</x-guest-layout>
