@php
    $currentUser = auth('web')->user();

    $studentName = $currentUser?->first_name
        ?? $currentUser?->name
        ?? 'Ученик';
@endphp

<section class="border-b border-orange-100 bg-orange-50">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-6 gap-y-4 px-5 py-4 lg:px-8">

        <x-breadcrumbs current="Кабинет ученика" />

        <div class="flex min-w-0 flex-1 items-center gap-4">
            <span class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700 sm:flex"
                aria-hidden="true">
                ⌂
            </span>

            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-widest text-orange-700">
                    Личный кабинет
                </p>

                <h1 class="truncate text-xl font-bold tracking-tight text-stone-900 sm:text-2xl">
                    Привет, {{ $studentName }}!
                </h1>
            </div>
        </div>

        <a href="{{ route('catalog') }}"
            class="inline-flex shrink-0 items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-700">
            <span class="mr-2 text-lg leading-none" aria-hidden="true">+</span>
            Найти занятие
        </a>
    </div>
</section>