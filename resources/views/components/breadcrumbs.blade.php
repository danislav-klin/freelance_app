@props([
    'current',
    'items' => [],
])

<nav
    {{ $attributes->class(['text-sm']) }}
    aria-label="Навигационная цепочка"
>
    <ol class="flex flex-wrap items-center gap-2">
        <li>
            <a
                href="{{ route('home') }}"
                class="text-stone-500 transition hover:text-orange-700"
            >
                Главная
            </a>
        </li>

        {{-- Промежуточные страницы --}}
        @foreach ($items as $item)
            <li class="text-stone-400" aria-hidden="true">/</li>

            <li>
                <a
                    href="{{ $item['url'] }}"
                    class="text-stone-500 transition hover:text-orange-700"
                >
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach

        <li class="text-stone-400" aria-hidden="true">/</li>

        <li class="font-medium text-orange-700" aria-current="page">
            {{ $current }}
        </li>
    </ol>
</nav>