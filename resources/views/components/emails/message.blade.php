<x-emails.layout>
    {{-- Styles --}}
    <x-slot:styles>
        <x-emails.styles />
    </x-slot:styles>

    {{-- Header --}}
    <x-slot:header>
        <x-emails.header :message="$message"/>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Footer --}}
    <x-slot:footer>
        <x-emails.footer />
    </x-slot:footer>
</x-emails.layout>
