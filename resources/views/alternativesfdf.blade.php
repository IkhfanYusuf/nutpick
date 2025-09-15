<x-app-layout>
    <x-slot name="header">
        {{ __('Alternatif') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Page for view list of alternative and add alternatives data.') }}
    </x-slot>

    <div class="mx-auto space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <button class="bg-blue-400 rounded py-2 px-8 font-bold text-white text-sm">Add Alternative</button>
            </div>
        </div>
    </div>
</x-app-layout>
