@php
    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    $meals = [
        'breakfast' => ['icon' => 'wb_sunny',     'tone' => 'amber'],
        'lunch'     => ['icon' => 'restaurant',   'tone' => 'sky'],
        'dinner'    => ['icon' => 'nights_stay',  'tone' => 'indigo'],
    ];
@endphp

<section class="text-on-surface">
    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-gray-300 dark:border-[#333333] pb-stack-sm">
        <div>
            <h1 class="font-headline-lg text-[28px] sm:text-[32px] text-gray-900 dark:text-on-surface">
                {{ __('meal_plan.title') }}
            </h1>
            <p class="mt-1 font-body-md text-sm text-gray-600 dark:text-tertiary">
                {{ __('meal_plan.intro') }}
            </p>
        </div>

        @if ($mealPlan)
            <form method="post" action="{{ route('meal-plan.store') }}" class="shrink-0">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-primary-container hover:bg-inverse-primary text-white font-label-caps text-[12px] uppercase tracking-[0.2em] px-5 py-3 rounded transition-colors shadow-lg shadow-primary-container/20">
                    <span class="material-symbols-outlined text-base">refresh</span>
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
            class="mt-stack-md text-sm font-medium text-emerald-400"
        >{{ __('meal_plan.generated_success') }}</p>
    @endif

    @if (session('meal_plan_error'))
        <p class="mt-stack-md text-sm font-medium text-error">
            {{ session('meal_plan_error') }}
        </p>
    @endif

    @if ($mealPlan)
        <p class="mt-stack-sm font-label-caps text-[10px] text-gray-500 dark:text-tertiary uppercase tracking-[0.2em]">
            {{ __('meal_plan.generated_at', ['date' => $mealPlan->created_at->format('Y-m-d H:i')]) }}
        </p>

        <div class="mt-stack-md grid grid-cols-1 lg:grid-cols-2 gap-stack-md">
            @foreach ($days as $day)
                @php $dayData = $mealPlan->plan_data[$day] ?? null; @endphp
                @if ($dayData)
                    <article class="bg-[#1E1E1E] border border-[#333333] rounded-xl overflow-hidden relative group hover:border-primary-container/60 transition-colors">
                        <div class="absolute top-0 left-0 w-1 h-full bg-primary-container"></div>

                        <header class="flex items-center justify-between px-stack-md py-stack-sm bg-[#0A0A0A] border-b border-[#333333] pl-6">
                            <h2 class="font-headline-md text-[18px] text-on-surface uppercase tracking-wider">
                                {{ __('meal_plan.days.' . $day) }}
                            </h2>
                            <div class="text-right">
                                <span class="block font-label-caps text-[9px] text-tertiary uppercase tracking-[0.2em]">{{ __('meal_plan.daily_total') }}</span>
                                <span class="font-headline-md text-[18px] text-primary-container">
                                    {{ $dayData['total'] ?? 0 }}
                                    <span class="text-[10px] text-tertiary font-body-md">{{ __('meal_plan.calories_unit') }}</span>
                                </span>
                            </div>
                        </header>

                        <div class="divide-y divide-[#333333]">
                            @foreach ($meals as $meal => $cfg)
                                @php $mealData = $dayData[$meal] ?? null; @endphp
                                @if ($mealData)
                                    <div class="flex items-start gap-stack-sm px-stack-md py-stack-sm pl-6">
                                        <div class="shrink-0 bg-surface-container-highest p-2 rounded-full flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary-container text-[18px]">{{ $cfg['icon'] }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-label-caps text-[10px] text-tertiary uppercase tracking-[0.2em]">
                                                {{ __('meal_plan.meals.' . $meal) }}
                                            </p>
                                            <p class="mt-0.5 font-body-md text-[15px] text-on-surface leading-snug">
                                                {{ $mealData['name'] ?? '' }}
                                            </p>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <span class="font-headline-md text-[16px] text-on-surface">{{ $mealData['calories'] ?? 0 }}</span>
                                            <span class="block font-label-caps text-[9px] text-tertiary uppercase tracking-[0.2em]">{{ __('meal_plan.calories_unit') }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    @else
        <div class="mt-stack-lg bg-[#1E1E1E] border border-dashed border-[#333333] rounded-xl p-stack-lg text-center">
            <span class="material-symbols-outlined text-primary-container text-[48px]">restaurant_menu</span>
            <p class="mt-stack-sm font-body-md text-tertiary">{{ __('meal_plan.empty_state') }}</p>
            <form method="post" action="{{ route('meal-plan.store') }}" class="mt-stack-md">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-primary-container hover:bg-inverse-primary text-white font-label-caps text-[12px] uppercase tracking-[0.2em] px-6 py-3 rounded transition-colors shadow-lg shadow-primary-container/20">
                    <span class="material-symbols-outlined text-base">add</span>
                    {{ __('meal_plan.generate_button') }}
                </button>
            </form>
        </div>
    @endif
</section>
