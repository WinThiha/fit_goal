<x-app-layout>
    <div class="bg-background text-on-background min-h-screen flex flex-col font-body-md antialiased pt-[80px] pb-[80px] md:pb-0">
        <!-- Main Canvas -->
        <main class="flex-grow container mx-auto px-container-padding py-stack-lg max-w-5xl flex flex-col gap-stack-lg">
            <header class="flex justify-between items-end border-b border-[#333333] pb-stack-sm">
                <h1 class="font-headline-lg text-[32px] text-on-surface">History</h1>
                <div class="flex gap-stack-sm">
                    <form method="GET" id="date-form">
                        <input name="date" onchange="document.getElementById('date-form').submit()" class="bg-[#1E1E1E] text-on-surface px-4 py-2 rounded border border-[#333333] hover:border-primary-container transition-colors focus:ring-1 focus:ring-primary-container outline-none font-body-md" type="date" value="{{ request('date', now()->toDateString()) }}"/>
                    </form>
                </div>
            </header>

            <!-- Layout for History -->
            <div class="flex flex-col gap-stack-md w-full max-w-4xl mx-auto">
                <!-- List of Entries -->
                <div class="flex flex-col gap-stack-md w-full">
                    @forelse($logs as $log)
                        <!-- Entry Item -->
                        <div onclick="showDetail('{{ $log->log_date->format('Y-m-d') }}')" class="bg-[#1E1E1E] rounded-lg p-stack-md border border-[#333333] hover:border-primary-container transition-all cursor-pointer group flex flex-col sm:flex-row justify-between items-start sm:items-center gap-stack-md relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1 h-full bg-primary-container"></div>
                            <div class="flex items-center gap-stack-md z-10 pl-2">
                                <div class="bg-surface-container-highest p-3 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary-container">{{ $log->input_type === 'image' ? 'photo_camera' : 'restaurant' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <h4 class="font-headline-md text-[20px] leading-tight text-on-surface">{{ $log->created_at->format('Y-m-d H:i:s') }}</h4>
                                    <span class="text-sm text-tertiary">1 entry</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-stack-lg w-full sm:w-auto justify-between sm:justify-end border-t sm:border-t-0 border-[#333333] pt-stack-md sm:pt-0">
                                <div class="text-center sm:text-right">
                                    <span class="block font-label-caps text-[10px] text-tertiary uppercase">Calories</span>
                                    <span class="font-headline-md text-[18px] text-on-surface">{{ number_format($log->total_calories, 0) }}</span>
                                </div>
                                <div class="text-center sm:text-right hidden sm:block">
                                    <span class="material-symbols-outlined text-tertiary group-hover:text-primary-container transition-colors">chevron_right</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-[#1E1E1E] rounded-lg p-stack-lg border border-[#333333] text-center text-tertiary">
                            No food logs found for this period.
                        </div>
                    @endforelse
                </div>

                @if($logs->hasPages())
                    <div class="mt-4">{{ $logs->withQueryString()->links() }}</div>
                @endif
            </div>
        </main>

<<<<<<< HEAD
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
=======
        <!-- Details Modal -->
        <div id="detail-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-container-padding hidden">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeModal()"></div>
            <div class="relative bg-[#1E1E1E] border border-[#333333] shadow-[0_0_30px_rgba(216,27,96,0.15)] rounded-xl w-full max-w-md overflow-hidden flex flex-col">
                <header class="p-stack-md border-b border-[#333333] flex justify-between items-center bg-[#0A0A0A]">
                    <div>
                        <h2 class="font-headline-md text-[24px] text-on-surface">Daily Details</h2>
                        <p id="modal-date" class="font-body-md text-sm text-tertiary"></p>
                    </div>
                    <button onclick="closeModal()" class="text-tertiary hover:text-white transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </header>
                <div class="p-stack-md flex-grow overflow-y-auto max-h-[60vh]">
                    <div id="modal-content" class="flex flex-col gap-stack-md">
                        <!-- Content injected via JS -->
>>>>>>> 037761debee1d5710fe505936aae64b107a5b66b
                    </div>
                </div>
                <footer class="p-stack-md border-t border-[#333333] bg-[#0A0A0A]">
                    <button onclick="closeModal()" class="w-full bg-primary-container hover:bg-inverse-primary text-white font-label-caps text-[12px] uppercase py-3 rounded transition-colors shadow-lg shadow-primary-container/20">
                        Close
                    </button>
                </footer>
            </div>
        </div>

        <script>
        async function showDetail(date) {
            const modal = document.getElementById('detail-modal');
            const content = document.getElementById('modal-content');
            const dateSpan = document.getElementById('modal-date');

            modal.classList.remove('hidden');
            dateSpan.textContent = date;
            content.innerHTML = '<div class="text-tertiary italic">Loading...</div>';

            try {
                const res = await fetch(`/food/history/${date}`, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await res.json();

                let html = `
                    <div>
                        <h3 class="font-label-caps text-[12px] text-tertiary uppercase tracking-wider mb-stack-sm border-b border-[#333333] pb-1">Nutrition Totals</h3>
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <div class="bg-[#0A0A0A] p-3 rounded border border-[#333333]">
                                <span class="block font-label-caps text-[10px] text-tertiary uppercase mb-1">Calories</span>
                                <span class="font-headline-md text-[20px] text-primary-container">${Math.round(data.day_total)}</span>
                            </div>
                            <div class="bg-[#0A0A0A] p-3 rounded border border-[#333333]">
                                <span class="block font-label-caps text-[10px] text-tertiary uppercase mb-1">Target</span>
                                <span class="font-headline-md text-[20px] text-on-surface">${Math.round(data.daily_target)}</span>
                            </div>
                        </div>
                    </div>
                `;

                data.entries.forEach(entry => {
                    const type = entry.input_type === 'image' ? 'photo_camera' : 'edit_note';
                    html += `
                        <div class="mt-stack-sm">
                            <h3 class="font-label-caps text-[12px] text-tertiary uppercase tracking-wider mb-stack-sm border-b border-[#333333] pb-1">Entry: ${entry.total_calories} kcal</h3>
                            <div class="mt-2 flex flex-col gap-2">
                                ${(entry.gemini_response?.items || []).map(item => `
                                    <div class="bg-[#0A0A0A] p-3 rounded border border-[#333333] flex justify-between items-center">
                                        <div>
                                            <span class="block font-body-md text-[16px] text-on-surface font-semibold">${item.name}</span>
                                            <span class="font-body-md text-[12px] text-tertiary">${item.quantity} ${item.unit}</span>
                                        </div>
                                        <span class="text-primary-fixed font-bold">${item.calories}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                });

                content.innerHTML = html;
            } catch (e) {
                content.innerHTML = '<div class="text-error">Failed to load details.</div>';
            }
        }

        function closeModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }
        </script>
    </div>
</x-app-layout>
