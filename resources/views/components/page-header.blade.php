@props(['title', 'caption', 'subTitle'])
<section class="bg-slate-50 dark:bg-neutral-950">
    <div class="mx-auto max-w-7xl px-6 py-14 lg:px-8">

        <p class="text-sm font-bold uppercase tracking-wider text-primary-600">
            {{ $title }}
        </p>

        <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            {{ $caption }}
        </h1>

        <p class="mt-3 max-w-2xl text-slate-600 dark:text-slate-400">
            {{ $subTitle }}
        </p>

    </div>
</section>
