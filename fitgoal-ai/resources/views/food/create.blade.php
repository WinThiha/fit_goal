<x-app-layout>
<div class="bg-background text-on-background min-h-screen flex flex-col font-body-md antialiased pb-24 md:pb-0 pt-20">

    <!-- Main Canvas -->
    <main class="flex-grow w-full max-w-4xl mx-auto p-container-padding flex flex-col gap-[32px]">
        <!-- Header -->
        <header class="flex flex-col gap-[8px]">
            <h1 class="font-display-bold-italic text-[48px] uppercase text-on-background italic font-bold">Fuel Entry</h1>
            <p class="font-body-md text-[16px] text-secondary">Record your intake. Precision drives performance.</p>
        </header>

        <!-- Date Picker -->
        <div class="flex flex-col gap-2 w-full md:w-fit">
            <label for="log-date" class="font-label-caps text-[12px] text-tertiary uppercase tracking-wider">Log Date</label>
            <input type="date" id="log-date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}"
                class="bg-[#1E1E1E] text-on-surface px-4 py-2 rounded border border-[#333333] hover:border-primary-container transition-colors focus:ring-1 focus:ring-primary-container outline-none font-body-md">
        </div>

        <!-- Input Type Toggle -->
        <div class="flex bg-surface-container-highest rounded-lg p-1 border border-outline-variant w-full md:w-fit self-start">
            <button id="tab-text" onclick="switchTab('text')" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-2 rounded bg-primary-container text-on-primary-container font-label-caps text-[12px] uppercase transition-all shadow-[0_0_10px_rgba(216,27,96,0.3)]">
                <span class="material-symbols-outlined text-[18px]">edit_note</span>
                Text
            </button>
            <button id="tab-image" onclick="switchTab('image')" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-2 rounded text-secondary hover:text-on-surface hover:bg-surface-container transition-all font-label-caps text-[12px] uppercase">
                <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                Image
            </button>
        </div>

        <!-- Logging Card -->
        <div class="bg-surface border border-outline-variant rounded-xl flex flex-col overflow-hidden shadow-lg shadow-black/50">
            <!-- Active Indicator Line -->
            <div class="h-1 w-full bg-gradient-to-r from-primary-container to-surface"></div>
            
            <div class="p-[24px] flex flex-col gap-[16px]">
                
                <!-- Text Mode Input -->
                <div id="text-mode" class="relative">
                    <label class="sr-only" for="food-text">Describe your meal</label>
                    <textarea id="food-text" class="w-full bg-surface-container-low text-on-surface font-body-md text-[16px] p-4 rounded-t-lg border-b-2 border-surface-container-highest focus:border-primary-container focus:ring-0 focus:outline-none transition-colors resize-y placeholder-on-surface-variant/50" placeholder="e.g., 200g grilled chicken breast, 1 cup brown rice, and 1tbsp olive oil..." rows="4"></textarea>
                </div>
                
                <!-- Image Mode Input -->
                <div id="image-mode" class="relative hidden">
                    <input type="file" id="food-image" accept="image/*" class="block w-full text-sm text-secondary file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-surface-container-low file:text-primary file:font-semibold" />
                    <canvas id="resize-canvas" class="hidden"></canvas>
                </div>

                <!-- Analyze Button -->
                <div class="flex justify-end mt-4">
                    <button onclick="analyzeFood()" class="border border-primary-container text-primary-container font-label-caps text-[12px] uppercase py-2 px-6 rounded hover:bg-primary-container/10 transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">bolt</span>
                        Analyze
                    </button>
                </div>

                <div id="analyze-loading" class="mt-4 hidden text-secondary italic">Loading...</div>
                <div id="analyze-error" class="mt-4 hidden bg-error-container text-on-error-container p-3 rounded"></div>

                <!-- Analysis Results (Hidden initially) -->
                <div id="confirm-section" class="hidden flex-col gap-[16px] border-t border-outline-variant pt-[16px]">
                    <h2 class="font-headline-md text-[24px] text-on-surface">Analysis Breakdown</h2>
                    <div class="w-full overflow-x-auto rounded-lg border border-outline-variant bg-surface-container">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-outline-variant bg-surface-container-high font-label-caps text-[12px] uppercase text-secondary">
                                    <th class="p-4 font-bold">Food Item</th>
                                    <th class="p-4 font-bold">Quantity</th>
                                    <th class="p-4 font-bold">Calories</th>
                                </tr>
                            </thead>
                            <tbody id="food-items-table" class="font-body-md text-[16px] text-on-surface divide-y divide-outline-variant">
                                <!-- JS inserts here -->
                            </tbody>
                            <tfoot class="border-t-2 border-outline-variant font-headline-md text-[24px] text-on-surface bg-surface-container-high">
                                <tr>
                                    <td class="p-4 font-bold" colspan="2">Total Calories</td>
                                    <td id="total-calories-display" class="p-4 text-primary-fixed font-bold"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Card Footer / Form Action -->
            <form id="save-form" method="POST" action="{{ route('food.store') }}" class="m-0 p-0 hidden">
                @csrf
                <input type="hidden" name="raw_input" id="hidden-raw-input">
                <input type="hidden" name="input_type" id="hidden-input-type" value="text">
                <input type="hidden" name="image_path" id="hidden-image-path">
                <input type="hidden" name="gemini_response" id="hidden-gemini-response">
                <input type="hidden" name="total_calories" id="hidden-total-calories">
                <input type="hidden" name="log_date" id="hidden-log-date" value="{{ now()->toDateString() }}">

                <div class="bg-surface-container-lowest p-[24px] border-t border-outline-variant flex gap-4">
                    <button type="submit" class="flex-1 bg-primary-container text-on-primary-container font-label-caps text-[12px] uppercase py-4 rounded-lg shadow-[0_4px_14px_rgba(216,27,96,0.2)] hover:bg-inverse-primary hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">save</span>
                        Save Log
                    </button>
                    <button type="button" onclick="resetForm()" class="flex-none bg-surface-container-low text-secondary font-label-caps text-[12px] uppercase py-4 px-6 rounded-lg hover:text-on-surface transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
    let currentTab = 'text';
    const classActive = "flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-2 rounded bg-primary-container text-on-primary-container font-label-caps text-[12px] uppercase transition-all shadow-[0_0_10px_rgba(216,27,96,0.3)]";
    const classInactive = "flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-2 rounded text-secondary hover:text-on-surface hover:bg-surface-container transition-all font-label-caps text-[12px] uppercase";

    // Keep hidden log_date in sync with the picker, including any later changes
    document.addEventListener('DOMContentLoaded', () => {
        const picker = document.getElementById('log-date');
        const hidden = document.getElementById('hidden-log-date');
        if (picker && hidden) picker.addEventListener('change', () => hidden.value = picker.value);
    });

    function switchTab(tab) {
        currentTab = tab;
        document.getElementById('text-mode').classList.toggle('hidden', tab !== 'text');
        document.getElementById('image-mode').classList.toggle('hidden', tab !== 'image');
        document.getElementById('tab-text').className = tab === 'text' ? classActive : classInactive;
        document.getElementById('tab-image').className = tab === 'image' ? classActive : classInactive;
    }

    async function analyzeFood() {
        document.getElementById('analyze-loading').classList.remove('hidden');
        document.getElementById('analyze-error').classList.add('hidden');
        document.getElementById('confirm-section').classList.remove('flex');
        document.getElementById('confirm-section').classList.add('hidden');
        document.getElementById('save-form').classList.add('hidden');

        const formData = new FormData();

        if (currentTab === 'text') {
            const text = document.getElementById('food-text').value.trim();
            if (!text) { showError('Please enter food description.'); return; }
            formData.append('input_type', 'text');
            formData.append('raw_input', text);
        } else {
            const file = document.getElementById('food-image').files[0];
            if (!file) { showError('Please select an image.'); return; }
            const resized = await resizeImage(file, 1024);
            formData.append('input_type', 'image');
            formData.append('raw_input', file.name);
            formData.append('image', resized, file.name);
        }

        try {
            const res = await fetch('{{ route("food.analyze") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: formData,
            });
            const data = await res.json();

            if (!data.success) {
                showError(data.error || 'Analysis failed.');
                return;
            }

            renderResult(data.data, formData.get('raw_input'), formData.get('input_type'), data.image_path ?? '');
        } catch (e) {
            showError('Analysis failed.');
        } finally {
            document.getElementById('analyze-loading').classList.add('hidden');
        }
    }

    function renderResult(data, rawInput, inputType, imagePath) {
        const tbody = document.getElementById('food-items-table');
        tbody.innerHTML = '';
        (data.items || []).forEach(item => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-surface-container-highest transition-colors';
            tr.innerHTML = `<td class="p-4">${item.name}</td><td class="p-4 text-on-surface-variant">${item.quantity} ${item.unit}</td><td class="p-4 text-primary-fixed">${item.calories} kcal</td>`;
            tbody.appendChild(tr);
        });
        document.getElementById('total-calories-display').textContent = data.total_calories + ' kcal';
        document.getElementById('hidden-raw-input').value = rawInput;
        document.getElementById('hidden-input-type').value = inputType;
        document.getElementById('hidden-image-path').value = imagePath;
        document.getElementById('hidden-gemini-response').value = JSON.stringify(data);
        document.getElementById('hidden-total-calories').value = data.total_calories;
        document.getElementById('hidden-log-date').value = document.getElementById('log-date').value;
        document.getElementById('confirm-section').classList.remove('hidden');
        document.getElementById('confirm-section').classList.add('flex');
        document.getElementById('save-form').classList.remove('hidden');
    }

    function showError(msg) {
        document.getElementById('analyze-error').textContent = msg;
        document.getElementById('analyze-error').classList.remove('hidden');
        document.getElementById('analyze-loading').classList.add('hidden');
    }

    function resetForm() {
        document.getElementById('confirm-section').classList.remove('flex');
        document.getElementById('confirm-section').classList.add('hidden');
        document.getElementById('save-form').classList.add('hidden');
        document.getElementById('food-text').value = '';
        document.getElementById('food-image').value = '';
    }

    async function resizeImage(file, maxPx) {
        return new Promise(resolve => {
            const img = new Image();
            const url = URL.createObjectURL(file);
            img.onload = () => {
                const canvas = document.getElementById('resize-canvas');
                let w = img.width, h = img.height;
                if (w > maxPx || h > maxPx) {
                    if (w > h) { h = Math.round(h * maxPx / w); w = maxPx; }
                    else { w = Math.round(w * maxPx / h); h = maxPx; }
                }
                canvas.width = w; canvas.height = h;
                canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                canvas.toBlob(blob => resolve(blob), file.type, 0.85);
                URL.revokeObjectURL(url);
            };
            img.src = url;
        });
    }
</script>
</x-app-layout>