<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-10 px-4 bg-stone-900 border border-transparent rounded-lg text-[13px] font-medium text-white hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition']) }}>
    {{ $slot }}
</button>
