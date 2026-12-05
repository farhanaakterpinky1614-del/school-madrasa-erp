@extends('layouts.guest')

@section('title', __('ui.login'))

@section('content')
    <div class="overflow-hidden rounded-2xl sme-surface-solid shadow-sme">
        <div class="sme-topbar-accent"></div>
        <div class="p-6 sm:p-8">
        <h1 class="sme-page-title text-[1.35rem]">{{ __('ui.login') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('ui.login_help') }}</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <x-ui.input name="email" type="email" :label="__('ui.field_email')" :value="old('email')" required autocomplete="username" :error="$errors->first('email')" />
            <x-ui.input name="password" type="password" :label="__('ui.field_password')" required autocomplete="current-password" :error="$errors->first('password')" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <label class="flex min-h-10 items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="rounded border-sme text-primary-600 focus:ring-primary-500/30">
                    {{ __('ui.remember_me') }}
                </label>
                <a href="{{ route('password.request') }}" class="sme-link-action text-sm">{{ __('ui.forgot_password') }}</a>
            </div>

            <x-ui.button type="submit" class="w-full justify-center">{{ __('ui.sign_in') }}</x-ui.button>
        </form>

        @if (session('status'))
            <p class="mt-4 text-center text-sm text-emerald-700 dark:text-emerald-300">{{ session('status') }}</p>
        @endif

        <p class="mt-6 text-center text-sm text-muted">
            {{ __('ui.no_account') }}
            <a href="{{ route('register') }}" class="sme-link-action">{{ __('ui.register_institution') }}</a>
        </p>
        </div>
    </div>
@endsection
