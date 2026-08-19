@props(['isActive' => false, 'link' => '#'])
<a href="{{ $link }}"
    class="flex items-center rounded-sm gap-2 px-2 py-1.5 text-sm font-medium text-neutral-600 dark:text-neutral-300 underline-offset-2 focus-visible:underline focus:outline-hidden {{ $isActive ? 'dark:bg-white/10 bg-black/5' : 'dark:hover:bg-white/5 hover:bg-black/5' }}"
    {{ $attributes }}>
    {{ $slot }}
</a>
