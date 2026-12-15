@extends('layouts.layout')

@section('title', 'Настройки профиля')

@section('content')
    @include('layouts.nav')

    <main class="min-h-screen bg-stone-50 px-5 py-10">
        <div class="mx-auto max-w-4xl">
            <x-breadcrumbs current="Настройки профиля" />

            <div class="mt-6 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-2xl font-bold text-stone-900">
                    Настройки профиля
                </h1>

                <p class="mt-3 text-sm leading-6 text-stone-600">
                    Здесь появится форма редактирования профиля.
                </p>
            </div>
        </div>
    </main>

    @include('layouts.footer')
@endsection