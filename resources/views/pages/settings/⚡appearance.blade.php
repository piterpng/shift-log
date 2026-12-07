<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Tampilan')" :subheading="__('Pilih tampilan yang nyaman digunakan')">
        <flux:radio.group x-data variant="segmented" x-model="$flux.appearance" aria-label="Tema aplikasi">
            <flux:radio value="light" icon="sun">Terang</flux:radio>
            <flux:radio value="dark" icon="moon">Gelap</flux:radio>
        </flux:radio.group>
    </x-pages::settings.layout>
</section>
