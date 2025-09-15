<x-app-layout>
    <x-slot name="header">
        {{ __('Alternatif') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('This is dashboard.') }}
    </x-slot>

    <div class="mx-auto space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-end items-center mb-4">
                    <button x-on:click.prevent="$dispatch('open-modal', 'add-alternative')"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        + Add Alternative
                    </button>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @elseif ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Nutrition Score</th>
                                <th class="px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alternatives as $index => $alternative)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $alternative->name }}</td>
                                    <td class="px-6 py-4">{{ $alternative->description }}</td>
                                    <td class="px-6 py-4">{{ $alternative->nutrition_score }}</td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        {{-- <a href="{{ route('criteria.edit', $criterion) }}"
                                            class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a> --}}
                                        <form action="{{ route('alternatives.destroy', $alternative) }}" method="POST"
                                            class="inline-block" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="add-alternative" focusable>
        <div class="bg-white p-6">
            <header>
                <h2 class="text-lg font-medium text-gray-900 mb-2">
                    {{ __('Add Alternative') }}
                </h2>
                <hr>
            </header>

            <form method="POST" action="{{ route('alternatives.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nutrition Score</label>
                    <input type="number" step="0.01" name="nutrition_score"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" x-on:click="$dispatch('close')"
                        class="rounded-lg bg-gray-300 px-4 py-2 text-gray-600 hover:text-gray-800">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
