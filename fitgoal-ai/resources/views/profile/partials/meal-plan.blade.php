@php
    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    $meals = [
        'breakfast' => ['icon' => '🌅', 'iconBg' => 'bg-amber-50',  'label' => 'text-amber-700'],
        'lunch'     => ['icon' => '🍱', 'iconBg' => 'bg-sky-50',    'label' => 'text-sky-700'],
        'dinner'    => ['icon' => '🌙', 'iconBg' => 'bg-indigo-50', 'label' => 'text-indigo-700'],
    ];
@endphp

<section>
    <header class="flex items-start justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">
                {{ __('meal_plan.title') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ __('meal_plan.intro') }}
            </p>
        </div>

        @if ($mealPlan)
            <form method="post" action="{{ route('meal-plan.store') }}" class="shrink-0">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582M20 20v-5h-.581M5.5 9A7.5 7.5 0 0119 12.5M18.5 15A7.5 7.5 0 015 11.5"/>
                    </svg>
                    {{ __('meal_plan.regenerate_button') }}
                </button>
            </form>
        @endif
    </header>

    @if (session('meal_plan_status') === 'meal_plan_generated')
        <p
            x-data="{ show: true }"
            x-show="show"
            x-transition
            x-init="setTimeout(() => show = false, 3000)"
            class="mt-4 text-sm font-medium text-green-600"
        >{{ __('meal_plan.generated_success') }}</p>
    @endif

    @if (session('meal_plan_error'))
        <p class="mt-4 text-sm font-medium text-red-600">
            {{ session('meal_plan_error') }}
        </p>
    @endif

    @if ($mealPlan)
        <p class="mt-3 text-xs text-gray-500">
            {{ __('meal_plan.generated_at', ['date' => $mealPlan->created_at->format('Y-m-d H:i')]) }}
        </p>

        <div class="mt-5 grid grid-cols-1 lg:grid-cols-2 gap-5">
            @foreach ($days as $day)
                @php $dayData = $mealPlan->plan_data[$day] ?? null; @endphp
                @if ($dayData)
                    <div class="border border-gray-200 rounded-xl bg-white shadow-sm overflow-hidden">
                        <div class="flex items-center justify-between px-5 py-3 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-gray-200">
                            <h3 class="text-base font-bold text-gray-900">
                                {{ __('meal_plan.days.' . $day) }}
                            </h3>
                            <span class="inline-flex items-baseline gap-1 text-sm">
                                <span class="font-semibold text-indigo-700">{{ $dayData['total'] ?? 0 }}</span>
                                <span class="text-xs text-gray-500">{{ __('meal_plan.calories_unit') }}</span>
                            </span>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach ($meals as $meal => $cfg)
                                @php $mealData = $dayData[$meal] ?? null; @endphp
                                @if ($mealData)
                                    <div class="flex items-start gap-3 px-5 py-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $cfg['iconBg'] }} text-lg">
                                            {{ $cfg['icon'] }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold uppercase tracking-wide {{ $cfg['label'] }}">
                                                {{ __('meal_plan.meals.' . $meal) }}
                                            </p>
                                            <p class="mt-0.5 text-sm text-gray-800 leading-snug">
                                                {{ $mealData['name'] ?? '' }}
                                            </p>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $mealData['calories'] ?? 0 }}
                                            </p>
                                            <p class="text-[10px] uppercase text-gray-400 tracking-wide">
                                                {{ __('meal_plan.calories_unit') }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="mt-6 p-8 border-2 border-dashed border-gray-300 rounded-xl text-center bg-gray-50">
            <p class="text-sm text-gray-600">{{ __('meal_plan.empty_state') }}</p>
            <form method="post" action="{{ route('meal-plan.store') }}" class="mt-4">
                @csrf
                <x-primary-button>{{ __('meal_plan.generate_button') }}</x-primary-button>
            </form>
        </div>
    @endif
</section>
