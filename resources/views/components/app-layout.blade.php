@props(['title' => 'Panel'])

<x-layouts.app :title="$title">
    {{ $slot }}
</x-layouts.app>
