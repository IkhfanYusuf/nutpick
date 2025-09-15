<x-app-layout>
    <x-slot name="header">
        {{ __('Kriteria') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('This is dashboard.') }}
    </x-slot>

    <div class="mx-auto space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form method="POST" action="{{ route('matrix.calculate') }}">
                    @csrf
                    <div class="overflow-x-auto bg-white rounded-lg shadow p-4">
                        <table class="w-full text-sm text-center text-gray-600 border">
                            <thead class="bg-gray-50 text-gray-500">
                                <tr>
                                    <th class="px-4 py-2">Criteria</th>
                                    @foreach ($criteria as $c)
                                        <th class="px-4 py-2">{{ $c->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($criteria as $i => $row)
                                    <tr>
                                        <td class="px-4 py-2 font-semibold bg-gray-50">{{ $row->name }}</td>
                                        @foreach ($criteria as $j => $col)
                                            <td class="px-4 py-2">
                                                @if ($i === $j)
                                                    1
                                                @elseif ($i < $j)
                                                    <input type="number"
                                                        name="pair_{{ $i }}_{{ $j }}"
                                                        step="0.01" min="0.111" max="9"
                                                        class="w-20 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        required>
                                                @else
                                                    <span class="text-gray-400 italic">auto</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Calculate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-modal name="add-criterion" focusable>
        <div class="bg-white p-6">
            <header>
                <h2 class="text-lg font-medium text-gray-900 mb-2">
                    {{ __('Add Criterion') }}
                </h2>
                <hr>
            </header>

            <form method="POST" action="{{ route('criteria.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Weight</label>
                    <input type="number" name="default_weight" step="0.01"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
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
