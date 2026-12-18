@extends('layouts.layout')

@section('title', 'Настройки профиля')

@section('description', 'Управление личными данными и настройками аккаунта.')

@section('content')

    @include('layouts.nav')

    <main class="min-h-screen bg-stone-50">

        @include('layouts.personal_account')

        <div class="mx-auto grid max-w-7xl items-start gap-6 px-5 py-8 lg:grid-cols-[250px_minmax(0,1fr)] lg:px-8 lg:py-10">

            @include('layouts.side_navigation')

            <div class="min-w-0">
                @include('profile.partials.edit-form')
            </div>

        </div>
    </main>

    @include('layouts.footer')

@endsection