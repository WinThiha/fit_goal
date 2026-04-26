<x-app-layout>
    <x-slot name="header">
        <h2 class="font-headline-md text-headline-md text-on-surface leading-tight">
            {{ __('navigation.dashboard') }}
        </h2>
    </x-slot>

    <!-- Main Content Canvas -->
    <main class="max-w-7xl mx-auto px-container-padding py-stack-lg">
        <!-- Header -->
        <div class="mb-stack-lg">
            <h1 class="font-headline-lg text-headline-lg text-on-surface mb-unit">Daily Performance</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Stay disciplined. Track your metrics.</p>
        </div>

        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <!-- BMI Card -->
            @if($profile)
            <div class="md:col-span-4 bg-surface-container rounded-xl p-gutter border-t-[4px] border-t-primary-container shadow-[0_0_15px_rgba(216,27,96,0.05)] flex flex-col justify-between">
                <div class="flex justify-between items-start mb-stack-md">
                    <span class="font-label-caps text-label-caps text-on-surface-variant">Current BMI</span>
                    <span class="material-symbols-outlined text-primary-container">monitor_weight</span>
                </div>
                <div>
                    <div class="font-display-bold-italic text-display-bold-italic text-on-surface mb-unit">{{ $bmi }}</div>
                    <div class="inline-flex items-center bg-surface-container-high px-3 py-1 rounded border border-outline-variant">
                        <span class="w-2 h-2 rounded-full @if($bmi_category == 'Normal weight') bg-primary-container @else bg-yellow-500 @endif mr-2"></span>
                        <span class="font-body-md text-body-md text-on-surface-variant text-sm">{{ $bmi_category }}</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Calories Card -->
            <div class="md:col-span-8 bg-surface-container rounded-xl p-gutter border border-outline-variant flex flex-col justify-center">
                <div class="flex justify-between items-center mb-stack-sm">
                    <span class="font-label-caps text-label-caps text-on-surface-variant">{{ __('food.total_calories') }} Today</span>
                    <span class="material-symbols-outlined text-primary-container">local_fire_department</span>
                </div>
                <div class="flex items-baseline gap-2 mb-stack-md">
                    <span class="font-display-bold-italic text-display-bold-italic text-primary-container">{{ number_format($today_calories, 0) }}</span>
                    <span class="font-headline-md text-headline-md text-on-surface-variant">/ {{ number_format($daily_calorie_target, 0) }} kcal</span>
                </div>
                @php
                    $percent = $daily_calorie_target > 0 ? min(100, ($today_calories / $daily_calorie_target) * 100) : 0;
                @endphp
                <!-- Slanted Progress Indicator -->
                <div class="w-full h-4 bg-surface-container-highest rounded-full overflow-hidden skew-x-[-15deg] transform origin-left">
                    <div class="h-full bg-primary-container transition-all" style="width: {{ $percent }}%; box-shadow: 0 0 10px rgba(216, 27, 96, 0.5);"></div>
                </div>
                <div class="flex justify-between mt-unit font-label-caps text-label-caps text-on-surface-variant text-[10px]">
                    <span>{{ number_format($percent, 1) }}%</span>
                    <span>Remaining: {{ number_format(max(0, $daily_calorie_target - $today_calories), 0) }}</span>
                </div>
            </div>

            <!-- AI Tips Section -->
            <div class="md:col-span-12 bg-surface-container-low rounded-xl p-container-padding border border-outline-variant mt-stack-md">
                <div class="flex items-center gap-3 mb-stack-md border-b border-surface-container-highest pb-stack-sm">
                    <span class="material-symbols-outlined text-primary-container text-3xl" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                    <h2 class="font-headline-md text-headline-md text-on-surface">AI Tips</h2>
                </div>
                
                <div id="ai-loading" class="hidden flex justify-center py-6">
                    <div class="animate-pulse text-on-surface-variant italic">{{ __('suggestions.generating') }}</div>
                </div>

                <div id="ai-result-container" class="hidden flex gap-4 items-start bg-surface rounded-xl p-6 border border-surface-container-highest shadow-inner">
                    <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(216,27,96,0.5)]">
                        <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                    </div>
                    <div class="font-body-md text-on-surface-variant leading-relaxed w-full">
                        <p class="mb-4 text-on-surface" id="ai-intro">Here is a quick summary based on your metrics:</p>
                        <div id="ai-result" class="prose prose-invert prose-p:text-on-surface-variant prose-headings:text-primary-container max-w-none"></div>
                    </div>
                </div>

                <div class="mt-stack-lg flex justify-start">
                    <button id="ai-tips-btn" onclick="getAiTips()" class="w-full md:w-auto bg-surface border border-primary-container text-primary-container font-label-caps text-label-caps uppercase py-3 px-6 rounded hover:bg-primary-container hover:text-white transition-all duration-200">
                        {{ __('suggestions.get_ai_tips') }}
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script>
    async function getAiTips() {
        document.getElementById('ai-tips-btn').disabled = true;
        document.getElementById('ai-loading').classList.remove('hidden');
        document.getElementById('ai-result-container').classList.add('hidden');

        try {
            const res = await fetch('{{ route('suggestions.generate') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();
            const textToParse = data.suggestion ?? data.error ?? 'Error';
            document.getElementById('ai-result').innerHTML = marked.parse(textToParse);
            document.getElementById('ai-result-container').classList.remove('hidden');
        } catch (e) {
            document.getElementById('ai-result').textContent = '{{ __('messages.error') }}';
            document.getElementById('ai-result-container').classList.remove('hidden');
        } finally {
            document.getElementById('ai-loading').classList.add('hidden');
            document.getElementById('ai-tips-btn').disabled = false;
        }
    }
    </script>
</x-app-layout>
