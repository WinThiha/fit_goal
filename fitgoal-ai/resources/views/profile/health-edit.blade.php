<x-app-layout>
    <div class="flex-grow pt-24 pb-24 md:pb-12 px-4 md:px-container-padding flex flex-col items-center">
        <div class="w-full max-w-2xl mt-8">
            <h1 class="font-headline-lg text-headline-lg mb-8 text-center text-gray-900 dark:text-primary-fixed-dim">{{ __('profile.edit_profile') }}</h1>
            
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-6">{{ session('success') }}</div>
            @endif

            <!-- Edit Form Card -->
            <div class="bg-[#1E1E1E] rounded-xl border border-[#333333] shadow-lg overflow-hidden relative">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-[#D81B60] to-transparent opacity-75"></div>
                <form method="POST" action="{{ route('profile.update') }}" class="p-6 md:p-8 space-y-6">
                    @csrf
                    @if($profile->exists)
                        @method('PUT')
                    @endif

                    <!-- Metrics -->
                    <h3 class="font-headline-md text-xl text-primary-fixed-dim mb-4">Physical Metrics</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="gender">{{ __('profile.gender') }}</label>
                            <select name="gender" id="gender" class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 font-body-md outline-none transition-colors appearance-none cursor-pointer">
                                <option value="male" {{ old('gender', $profile->gender) === 'male' ? 'selected' : '' }}>{{ __('profile.male') }}</option>
                                <option value="female" {{ old('gender', $profile->gender) === 'female' ? 'selected' : '' }}>{{ __('profile.female') }}</option>
                                <option value="other" {{ old('gender', $profile->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                <option value="prefer_not" {{ old('gender', $profile->gender) === 'prefer_not' ? 'selected' : '' }}>Prefer not to say</option>
                            </select>
                            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                        </div>
                        
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="date_of_birth">{{ __('profile.date_of_birth') }}</label>
                            <input name="date_of_birth" id="date_of_birth" type="date" value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}" 
                                class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 font-body-md outline-none transition-colors [color-scheme:dark]" required />
                            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="weight_kg">{{ __('profile.weight_kg') }}</label>
                            <div class="relative flex items-center">
                                <input name="weight_kg" id="weight_kg" type="number" step="0.1" value="{{ old('weight_kg', $profile->weight_kg) }}"
                                    class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 pr-16 font-body-md outline-none transition-colors" required />
                                <div class="absolute right-0 flex h-full">
                                    <span class="text-secondary font-label-caps text-label-caps uppercase pr-6 self-center">KG</span>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                        </div>
                        
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="height_cm">{{ __('profile.height_cm') }}</label>
                            <div class="relative flex items-center">
                                <input name="height_cm" id="height_cm" type="number" step="0.1" value="{{ old('height_cm', $profile->height_cm) }}"
                                    class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 pr-16 font-body-md outline-none transition-colors" required />
                                <div class="absolute right-0 flex h-full">
                                    <span class="text-secondary font-label-caps text-label-caps uppercase pr-6 self-center">CM</span>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('height_cm')" class="mt-2" />
                        </div>
                    </div>

                    <div class="space-y-4 pt-4">
                        <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block">{{ __('profile.activity_level') }}</label>
                        <div x-data="{ activity_level: '{{ old('activity_level', $profile->activity_level) }}' }" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach([
                                'sedentary' => 'Sedentary', 
                                'lightly_active' => 'Lightly Active', 
                                'moderately_active' => 'Moderately Active', 
                                'very_active' => 'Very Active', 
                                'extra_active' => 'Extra Active'
                            ] as $value => $label)
                                <label class="flex items-center p-4 border rounded cursor-pointer transition-colors group"
                                    :class="activity_level === '{{ $value }}' ? 'border-primary-container bg-[#1E1E1E]' : 'border-[#333333] hover:border-primary-container'">
                                    <input type="radio" name="activity_level" value="{{ $value }}" class="hidden" x-model="activity_level" />
                                    <div class="w-5 h-5 border-2 rounded-full mr-3 transition-all flex items-center justify-center"
                                        :class="activity_level === '{{ $value }}' ? 'border-primary-container bg-primary-container' : 'border-[#333333] group-hover:border-primary-container'">
                                        <div class="w-2 h-2 bg-black rounded-full" :class="activity_level === '{{ $value }}' ? 'opacity-100' : 'opacity-0'"></div>
                                    </div>
                                    <span class="font-body-md" :class="activity_level === '{{ $value }}' ? 'text-on-surface font-semibold' : 'text-tertiary'">
                                        {{ __('profile.' . $value) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('activity_level')" class="mt-2" />
                    </div>

                    <hr class="border-[#333333] my-8"/>
                    
                    <h3 class="font-headline-md text-xl text-primary-fixed-dim mb-4">Goals</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="target_weight_kg">{{ __('profile.target_weight_kg') }}</label>
                            <div class="relative flex items-center">
                                <input name="target_weight_kg" id="target_weight_kg" type="number" step="0.1" value="{{ old('target_weight_kg', $profile->target_weight_kg) }}"
                                    class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 pr-16 font-body-md outline-none transition-colors" required />
                                <div class="absolute right-0 flex h-full">
                                    <span class="text-secondary font-label-caps text-label-caps uppercase pr-6 self-center">KG</span>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('target_weight_kg')" class="mt-2" />
                        </div>
                        
                        <div class="space-y-2">
                            <label class="font-label-caps text-label-caps text-secondary uppercase tracking-wider block" for="target_duration_days">{{ __('profile.target_duration_days') }}</label>
                            <input name="target_duration_days" id="target_duration_days" type="number" value="{{ old('target_duration_days', $profile->target_duration_days) }}"
                                class="w-full bg-surface-container-low border-b-2 border-transparent border-b-[#333333] focus:border-b-primary-container focus:ring-0 text-on-surface p-3 font-body-md outline-none transition-colors" required />
                            <x-input-error :messages="$errors->get('target_duration_days')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-8 flex flex-col md:flex-row gap-4 justify-end">
                        <a href="{{ url()->previous() }}" class="px-6 py-3 border border-primary-container text-primary-container font-label-caps text-label-caps uppercase tracking-wider rounded hover:bg-[#1E1E1E] hover:scale-105 transition-all duration-200 text-center">
                            Cancel
                        </a>
                        <button type="submit" class="px-8 py-3 bg-primary-container text-white font-label-caps text-label-caps uppercase tracking-wider font-bold rounded shadow-[0_0_15px_rgba(216,27,96,0.3)] hover:scale-105 hover:bg-[#bc004f] transition-all duration-200">
                            {{ __('profile.save_profile') }}
                        </button>
                    </div>
                </form>
            </div>

            @if(isset($history) && $history->isNotEmpty())
                <div class="mt-12 w-full">
                    <h3 class="font-headline-md text-xl text-primary-fixed-dim mb-4">{{ __('profile.weight_history') }}</h3>
                    <div class="bg-[#1E1E1E] rounded-xl border border-[#333333] overflow-hidden">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-surface-container-low text-secondary font-label-caps text-label-caps uppercase tracking-wider">
                                <tr>
                                    <th class="p-4">Date</th>
                                    <th class="p-4">{{ __('profile.weight_kg') }}</th>
                                    <th class="p-4">{{ __('profile.target_weight_kg') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#333333]">
                                @foreach($history as $record)
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="p-4 text-on-surface">{{ $record->recorded_at->format('M d, Y') }}</td>
                                        <td class="p-4 text-on-surface">{{ $record->weight_kg }} kg</td>
                                        <td class="p-4 text-on-surface">{{ $record->target_weight_kg }} kg</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
