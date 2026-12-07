<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <script>window.Flux.applyAppearance('light')</script>
    </head>
    <body class="min-h-screen bg-slate-100 antialiased text-slate-900">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 px-4 py-10 sm:px-6">
            <div class="flex w-full max-w-md flex-col gap-5">
                <a href="{{ route('home') }}" class="flex items-center justify-center gap-3" wire:navigate>
                    <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-200">
                        <x-app-logo-icon class="size-6" />
                    </span>
                    <span class="text-left"><span class="block text-base font-bold tracking-tight text-slate-900">ShiftLog</span><span class="mt-0.5 block text-xs text-slate-500">Handover & log kendala</span></span>
                </a>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
                    <div class="flex flex-col gap-6">
                    {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
