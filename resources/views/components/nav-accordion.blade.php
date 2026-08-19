@props([
    'expanded' => false,
    'label' => null,
    'items' => [['label' => null, 'link' => '#', 'isActive' => false]],
])

<div x-data="{ isExpanded: @js($expanded) }" class="flex flex-col">
    <button type="button" x-on:click="isExpanded = ! isExpanded"
        class="flex items-center justify-between text-neutral-600 dark:text-neutral-300 rounded-radius gap-2 px-2 py-1.5 text-sm font-medium underline-offset-2 focus:outline-hidden focus-visible:underline"
        x-bind:class="isExpanded ? 'bg-black/10 dark:text-dark-300 dark:bg-white/10' :
            'hover:bg-black/5 dark:hover:bg-white/5'">

        <span class="mr-auto text-left">{{ $label }}</span>
        <x-icons.chevron-up-down class="size-5" />
    </button>

    <ul x-cloak x-collapse x-show="isExpanded" class="pl-4">
        @foreach ($items as $item)
            <li class="border-l px-2 py-0.5 border-neutral-300 dark:border-neutral-700">

                <a href="{{ $item['link'] }}"
                    class="flex items-center gap-2 px-2 py-1.5 text-sm rounded-sm text-neutral-600 dark:text-neutral-300 underline-offset-2 focus-visible:underline focus:outline-hidden {{ boolval($item['isActive'] ?? null) ? 'dark:bg-white/10 bg-black/10' : 'dark:hover:bg-white/5 hover:bg-black/5' }}">
                    <span>{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
