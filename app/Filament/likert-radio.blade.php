<div x-data="{ selected: @entangle($attributes->wire('model')) }">
    <div class="w-full overflow-x-auto">
        <table class="w-full text-center text-sm">
            <thead>
                <tr>
                    <th class="w-1/6"></th>
                    @foreach(['1' => 'Sangat Buruk', '2' => 'Buruk', '3' => 'Cukup', '4' => 'Baik', '5' => 'Sangat Baik'] as $val => $label)
                        <th class="pb-3 font-medium text-gray-600 dark:text-gray-300 px-2">{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-left pr-4 text-gray-700 dark:text-gray-200">Skor</td>
                    @foreach([1, 2, 3, 4, 5] as $val)
                        <td class="py-2 px-2">
                            <input
                                type="radio"
                                name="likert_skor"
                                value="{{ $val }}"
                                x-on:change="selected = {{ $val }}"
                                :checked="selected == {{ $val }}"
                                class="w-5 h-5 accent-amber-500 cursor-pointer"
                            />
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
</div>