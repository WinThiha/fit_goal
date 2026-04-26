<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('navigation.history') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <!-- Date Filter -->
            <form method="GET" class="mb-6 flex gap-3 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Filter by Date</label>
                    <input type="text" name="date" value="{{ request('date') }}"
                        placeholder="YYYY-MM-DD" autocomplete="off"
                        class="js-flatpickr mt-1 border-gray-300 rounded-md shadow-sm">
                </div>
                <button type="submit" class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">Filter</button>
                @if(request('date'))
                    <a href="{{ route('food.history') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Clear</a>
                @endif
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                @forelse($logs as $log)
                @php $logDate = \Illuminate\Support\Carbon::parse($log->log_date)->format('Y-m-d'); @endphp
                <div class="flex items-center justify-between p-4 border-b">
                    <div>
                        <p class="font-semibold">{{ $logDate }}</p>
                        <p class="text-sm text-gray-500">{{ $log->entry_count }} {{ $log->entry_count == 1 ? 'entry' : 'entries' }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="font-bold text-indigo-600">{{ number_format($log->day_total, 0) }} kcal</span>
                        <button onclick="showDetail('{{ $logDate }}')"
                            class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                            View Details
                        </button>
                    </div>
                </div>
                @empty
                <p class="p-6 text-center text-gray-500">No food logs found.</p>
                @endforelse
            </div>

            <div class="mt-4">{{ $logs->withQueryString()->links() }}</div>

        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modal-date" class="text-lg font-bold"></h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <div id="modal-content">Loading...</div>
            </div>
        </div>
    </div>

    <script>
    async function showDetail(date) {
        document.getElementById('detail-modal').classList.remove('hidden');
        document.getElementById('modal-date').textContent = date;
        document.getElementById('modal-content').innerHTML = '<p class="text-gray-500">Loading...</p>';

        const res = await fetch(`/food/history/${date}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        });
        const data = await res.json();

        let html = '';
        data.entries.forEach(entry => {
            const type = entry.input_type === 'image' ? '📷 Image' : '📝 Text';
            const items = (entry.gemini_response?.items || []);
            html += `<div class="mb-4 border rounded p-3">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs bg-gray-100 px-2 py-1 rounded">${type}</span>
                    <span class="text-sm font-semibold">${entry.total_calories} kcal</span>
                </div>`;
            items.forEach(item => {
                html += `<div class="flex justify-between text-sm py-1">
                    <span>${item.name} — ${item.quantity} ${item.unit}</span>
                    <span>${item.calories} kcal</span>
                </div>`;
            });
            html += `</div>`;
        });

        const gap = data.gap;
        const gapClass = gap >= 0 ? 'text-green-600' : 'text-red-600';
        html += `<div class="border-t pt-3 mt-2 text-sm">
            <div class="flex justify-between font-bold"><span>Day Total</span><span>${data.day_total} kcal</span></div>
            <div class="flex justify-between text-gray-500"><span>Daily Target</span><span>${data.daily_target} kcal</span></div>
            <div class="flex justify-between ${gapClass} font-semibold"><span>Gap</span><span>${gap > 0 ? '+' : ''}${gap.toFixed(0)} kcal</span></div>
        </div>`;

        document.getElementById('modal-content').innerHTML = html;
    }

    function closeModal() {
        document.getElementById('detail-modal').classList.add('hidden');
    }
    </script>
</x-app-layout>
