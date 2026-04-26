<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('profile.edit_profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ $profile->exists ? route('profile.update') : route('profile.store') }}">
                    @csrf
                    @if($profile->exists)
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <x-input-label for="date_of_birth" :value="__('profile.date_of_birth')" />
                        <x-text-input id="date_of_birth" name="date_of_birth" type="text" class="js-flatpickr mt-1 block w-full"
                            placeholder="YYYY-MM-DD" autocomplete="off"
                            :value="old('date_of_birth', $profile->date_of_birth?->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label :value="__('profile.gender')" />
                        <div class="mt-1 flex gap-6">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="gender" value="male"
                                    {{ old('gender', $profile->gender) === 'male' ? 'checked' : '' }}>
                                {{ __('profile.male') }}
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="gender" value="female"
                                    {{ old('gender', $profile->gender) === 'female' ? 'checked' : '' }}>
                                {{ __('profile.female') }}
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="weight_kg" :value="__('profile.weight_kg')" />
                        <x-text-input id="weight_kg" name="weight_kg" type="number" step="0.1" class="mt-1 block w-full"
                            :value="old('weight_kg', $profile->weight_kg)" required />
                        <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="height_cm" :value="__('profile.height_cm')" />
                        <x-text-input id="height_cm" name="height_cm" type="number" step="0.1" class="mt-1 block w-full"
                            :value="old('height_cm', $profile->height_cm)" required />
                        <x-input-error :messages="$errors->get('height_cm')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="target_weight_kg" :value="__('profile.target_weight_kg')" />
                        <x-text-input id="target_weight_kg" name="target_weight_kg" type="number" step="0.1" class="mt-1 block w-full"
                            :value="old('target_weight_kg', $profile->target_weight_kg)" required />
                        <x-input-error :messages="$errors->get('target_weight_kg')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="target_duration_days" :value="__('profile.target_duration_days')" />
                        <x-text-input id="target_duration_days" name="target_duration_days" type="number" class="mt-1 block w-full"
                            :value="old('target_duration_days', $profile->target_duration_days)" required />
                        <x-input-error :messages="$errors->get('target_duration_days')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="activity_level" :value="__('profile.activity_level')" />
                        <select id="activity_level" name="activity_level"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">-- Optional --</option>
                            @foreach(['sedentary','lightly_active','moderately_active','very_active','extra_active'] as $level)
                                <option value="{{ $level }}"
                                    {{ old('activity_level', $profile->activity_level) === $level ? 'selected' : '' }}>
                                    {{ __('profile.' . $level) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('activity_level')" class="mt-2" />
                    </div>

                    <x-primary-button>{{ __('profile.save_profile') }}</x-primary-button>
                </form>
            </div>

            @if(isset($history) && $history->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">{{ __('profile.weight_history') }}</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="py-2 pr-4">Date</th>
                            <th class="py-2 pr-4">{{ __('profile.weight_kg') }}</th>
                            <th class="py-2">{{ __('profile.target_weight_kg') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $record)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $record->recorded_at->format('Y-m-d H:i') }}</td>
                            <td class="py-2 pr-4">{{ $record->weight_kg }} kg</td>
                            <td class="py-2">{{ $record->target_weight_kg }} kg</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
