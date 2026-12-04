<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['title' => '403 — Доступ запрещён'])
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-zinc-800">
        <main class="flex min-h-svh flex-col items-center justify-center p-6 text-center">
            <div class="flex w-full max-w-md flex-col items-center gap-4 rounded-xl border border-zinc-200 bg-zinc-50 p-8 dark:border-zinc-700 dark:bg-zinc-900">
                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center justify-center">
                    <x-app-logo-icon class="size-9 fill-current text-black dark:text-white" />
                </a>

                <flux:heading size="xl" level="1">403 — Доступ запрещён</flux:heading>
                <flux:text>У вас нет прав для просмотра этой страницы.</flux:text>

                <flux:button variant="primary" :href="auth()->check() ? route('dashboard') : route('home')" class="mt-2">
                    На главную
                </flux:button>
            </div>
        </main>

        @fluxScripts
    </body>
</html>
