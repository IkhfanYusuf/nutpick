<x-app-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('This is dashboard.') }}
    </x-slot>

    <div class="mx-auto space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                {{ __("You're logged in!") }}
                <div>test</div>
            </div>
        </div>
    </div>
</x-app-layout>
