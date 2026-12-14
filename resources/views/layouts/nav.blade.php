{{-- Навигация --}}
<header class="border-b border-orange-100 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">

        {{-- Логотип --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
            <span
                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-600 text-xl font-bold text-white"
                aria-hidden="true">
                B
            </span>

            <span class="text-base font-bold tracking-tight text-stone-900 sm:text-lg">
                биржа занятий
            </span>
        </a>

        {{-- Меню для больших экранов --}}
        <nav class="hidden items-center gap-7 lg:flex" aria-label="Основная навигация">
            <a href="{{ route('catalog') }}" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                Каталог
            </a>

            <a href="{{ route('tutors') }}" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                Репетиторы
            </a>

            <a href="{{ route('subjects') }}"
                class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                Предметы
            </a>

            <a href="{{ route('guide') }}" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                Справочник
            </a>
        </nav>

        <div class="hidden shrink-0 items-center gap-2 lg:flex">
            <a href="{{ route('login') }}"
                class="rounded-xl px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-orange-50 hover:text-orange-700">
                Войти
            </a>

            <a href="{{ route('register') }}"
                class="rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-700">
                Зарегистрироваться
            </a>
        </div>
        {{-- Мобильное меню --}}
    <details class="group relative ml-auto shrink-0 lg:hidden">
        <summary
            class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-xl
               border border-orange-200 bg-orange-50 text-orange-800
               hover:bg-orange-100 focus-visible:outline-2 focus-visible:outline-offset-2
               focus-visible:outline-orange-600 [&::-webkit-details-marker]:hidden">
            <span class="sr-only">Меню сайта</span>

            {{-- Бургер: меню закрыто --}}
            <svg class="h-6 w-6 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            {{-- Крестик: меню открыто --}}
            <svg class="hidden h-6 w-6 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18" />
            </svg>
        </summary>

        <nav class="absolute right-0 top-full z-50 mt-3 w-64 max-w-[calc(100vw-2.5rem)]
               rounded-2xl border border-orange-100 bg-white p-2
               shadow-xl shadow-stone-900/10"
            aria-label="Мобильная навигация">
            @foreach ([
        'catalog' => 'Каталог',
        'tutors' => 'Репетиторы',
        'subjects' => 'Предметы',
        'guide' => 'Справочник',
    ] as $routeName => $label)
                <a href="{{ route($routeName) }}"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700
                       hover:bg-orange-50 hover:text-orange-800">
                    {{ $label }}
                </a>
            @endforeach

            <div class="mt-2 space-y-1 border-t border-orange-100 pt-2">
                <a href="{{ route('login') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-semibold text-stone-700
                       hover:bg-orange-50 hover:text-orange-800">
                    Войти
                </a>

                <a href="{{ route('register') }}"
                    class="block rounded-xl bg-orange-700 px-4 py-3 text-center
                       text-sm font-semibold text-white hover:bg-orange-800">
                    Зарегистрироваться
                </a>
            </div>
        </nav>
    </details>
    </div>

    
</header>
