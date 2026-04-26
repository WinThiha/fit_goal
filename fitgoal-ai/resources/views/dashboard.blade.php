<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('navigation.dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- BMI Card -->
            @if($profile)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">BMI</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $bmi }}</p>
                <p class="text-sm text-gray-500">{{ $bmi_category }}</p>
            </div>
            @endif

            <!-- Calorie Progress -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">{{ __('food.total_calories') }} Today</h3>
                <div class="flex items-end gap-4 mb-3">
                    <span class="text-3xl font-bold text-green-600">{{ number_format($today_calories, 0) }}</span>
                    <span class="text-gray-400">/ {{ number_format($daily_calorie_target, 0) }} kcal</span>
                </div>
                @php
                    $percent = $daily_calorie_target > 0 ? min(100, ($today_calories / $daily_calorie_target) * 100) : 0;
                    $barColor = $percent > 100 ? 'bg-red-500' : ($percent > 80 ? 'bg-yellow-400' : 'bg-green-500');
                @endphp
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="{{ $barColor }} h-4 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ number_format($percent, 1) }}% of daily target</p>
            </div>

            <!-- AI Tips Button + Result -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <button id="ai-tips-btn" onclick="getAiTips()"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-semibold">
                    {{ __('suggestions.get_ai_tips') }}
                </button>
                <div id="ai-loading" class="mt-4 hidden text-gray-500 italic">{{ __('suggestions.generating') }}</div>
                <div id="ai-result" class="mt-4 hidden bg-indigo-50 rounded p-4 text-gray-800 whitespace-pre-wrap"></div>
            </div>

        </div>
    </div>

    <script>
    async function getAiTips() {
        document.getElementById('ai-tips-btn').disabled = true;
        document.getElementById('ai-loading').classList.remove('hidden');
        document.getElementById('ai-result').classList.add('hidden');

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
            document.getElementById('ai-result').textContent = data.suggestion ?? data.error ?? 'Error';
            document.getElementById('ai-result').classList.remove('hidden');
        } catch (e) {
            document.getElementById('ai-result').textContent = '{{ __('messages.error') }}';
            document.getElementById('ai-result').classList.remove('hidden');
        } finally {
            document.getElementById('ai-loading').classList.add('hidden');
            document.getElementById('ai-tips-btn').disabled = false;
        }
    }
    </script>
</x-app-layout>

                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
