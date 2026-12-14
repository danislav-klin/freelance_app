{{-- Навигация --}}
    <header class="border-b border-orange-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">

            {{-- Логотип --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-600 text-xl font-bold text-white"
                    aria-hidden="true"
                >
                    б
                </span>

                <span class="text-base font-bold tracking-tight text-stone-900 sm:text-lg">
                    биржа занятий
                </span>
            </a>

            {{-- Меню для больших экранов --}}
            <nav class="hidden items-center gap-7 lg:flex" aria-label="Основная навигация">
                <a href="#catalog" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                    Каталог
                </a>

                <a href="{{ route('tutors') }}" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                    Репетиторы
                </a>

                <a href="{{ route('subjects') }}" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                    Предметы
                </a>

                <a href="#guide" class="text-sm font-medium text-stone-600 transition hover:text-orange-600">
                    Справочник
                </a>
            </nav>

            {{-- Временные заглушки до создания страниц авторизации --}}
            <div class="hidden shrink-0 items-center gap-2 sm:flex">
                <span class="rounded-xl px-4 py-2.5 text-sm font-semibold text-stone-700">
                    Войти
                </span>

                <span class="rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white">
                    Зарегистрироваться
                </span>
            </div>
        </div>

        {{-- Меню для планшетов и телефонов --}}
        <nav
            class="flex gap-6 overflow-x-auto border-t border-orange-50 px-5 py-3 lg:hidden"
            aria-label="Мобильная навигация"
        >
            <a href="#catalog" class="shrink-0 text-sm font-medium text-stone-600">
                Каталог
            </a>

            <a href="#tutors" class="shrink-0 text-sm font-medium text-stone-600">
                Репетиторы
            </a>

            <a href="#subjects" class="shrink-0 text-sm font-medium text-stone-600">
                Предметы
            </a>

            <a href="#guide" class="shrink-0 text-sm font-medium text-stone-600">
                Справочник
            </a>

            <span class="shrink-0 text-sm font-medium text-stone-400 sm:hidden">
                Войти
            </span>

            <span class="shrink-0 text-sm font-medium text-orange-600 sm:hidden">
                Регистрация
            </span>
        </nav>
    </header>