<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('food.log_food') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Tab Toggle -->
                <div class="flex gap-4 mb-6 border-b pb-3">
                    <button id="tab-text" onclick="switchTab('text')"
                        class="tab-btn px-4 py-2 rounded font-semibold bg-indigo-600 text-white">
                        {{ __('food.text_mode') }}
                    </button>
                    <button id="tab-image" onclick="switchTab('image')"
                        class="tab-btn px-4 py-2 rounded font-semibold bg-gray-200 text-gray-700">
                        {{ __('food.image_mode') }}
                    </button>
                </div>

                <!-- Text Mode -->
                <div id="text-mode">
                    <textarea id="food-text" rows="4"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="{{ __('food.enter_food_description') }}"></textarea>
                </div>

                <!-- Image Mode -->
                <div id="image-mode" class="hidden">
                    <input type="file" id="food-image" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-indigo-50 file:text-indigo-700" />
                    <canvas id="resize-canvas" class="hidden"></canvas>
                </div>

                <button onclick="analyzeFood()"
                    class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-semibold">
                    {{ __('food.analyze') }}
                </button>

                <div id="analyze-loading" class="mt-4 hidden text-gray-500 italic">{{ __('messages.loading') }}</div>
                <div id="analyze-error" class="mt-4 hidden bg-red-100 text-red-700 p-3 rounded"></div>

                <!-- Confirmation Section (hidden until analysis) -->
                <div id="confirm-section" class="hidden mt-6 border-t pt-6">
                    <h3 class="font-semibold text-lg mb-3">{{ __('food.analysis_result') }}</h3>

                    <table class="w-full text-sm mb-4">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-1 pr-4">{{ __('food.food_item') }}</th>
                                <th class="py-1 pr-4">{{ __('food.quantity') }}</th>
                                <th class="py-1">{{ __('food.calories') }}</th>
                            </tr>
                        </thead>
                        <tbody id="food-items-table"></tbody>
                        <tfoot>
                            <tr class="font-bold border-t">
                                <td class="py-2" colspan="2">{{ __('food.total_calories') }}</td>
                                <td id="total-calories-display" class="py-2"></td>
                            </tr>
                        </tfoot>
                    </table>

                    <form id="save-form" method="POST" action="{{ route('food.store') }}">
                        @csrf
                        <input type="hidden" name="raw_input" id="hidden-raw-input">
                        <input type="hidden" name="input_type" id="hidden-input-type" value="text">
                        <input type="hidden" name="image_path" id="hidden-image-path">
                        <input type="hidden" name="gemini_response" id="hidden-gemini-response">
                        <input type="hidden" name="total_calories" id="hidden-total-calories">
                        <input type="hidden" name="log_date" value="{{ now()->toDateString() }}">

                        <div class="flex gap-4">
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 font-semibold">
                                {{ __('food.save_log') }}
                            </button>
                            <button type="button" onclick="resetForm()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 font-semibold">
                                {{ __('messages.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
    let currentTab = 'text';

    function switchTab(tab) {
        currentTab = tab;
        document.getElementById('text-mode').classList.toggle('hidden', tab !== 'text');
        document.getElementById('image-mode').classList.toggle('hidden', tab !== 'image');
        document.getElementById('tab-text').className = tab === 'text'
            ? 'tab-btn px-4 py-2 rounded font-semibold bg-indigo-600 text-white'
            : 'tab-btn px-4 py-2 rounded font-semibold bg-gray-200 text-gray-700';
        document.getElementById('tab-image').className = tab === 'image'
            ? 'tab-btn px-4 py-2 rounded font-semibold bg-indigo-600 text-white'
            : 'tab-btn px-4 py-2 rounded font-semibold bg-gray-200 text-gray-700';
    }

    async function analyzeFood() {
        document.getElementById('analyze-loading').classList.remove('hidden');
        document.getElementById('analyze-error').classList.add('hidden');
        document.getElementById('confirm-section').classList.add('hidden');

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
            const res = await fetch('{{ route('food.analyze') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: formData,
            });
            const data = await res.json();

            if (!data.success) {
                showError(data.error || '{{ __('food.analysis_failed') }}');
                return;
            }

            renderResult(data.data, formData.get('raw_input'), formData.get('input_type'), data.image_path ?? '');
        } catch (e) {
            showError('{{ __('food.analysis_failed') }}');
        } finally {
            document.getElementById('analyze-loading').classList.add('hidden');
        }
    }

    function renderResult(data, rawInput, inputType, imagePath) {
        const tbody = document.getElementById('food-items-table');
        tbody.innerHTML = '';
        (data.items || []).forEach(item => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td class="py-1 pr-4">${item.name}</td><td class="py-1 pr-4">${item.quantity} ${item.unit}</td><td class="py-1">${item.calories} kcal</td>`;
            tbody.appendChild(tr);
        });
        document.getElementById('total-calories-display').textContent = data.total_calories + ' kcal';
        document.getElementById('hidden-raw-input').value = rawInput;
        document.getElementById('hidden-input-type').value = inputType;
        document.getElementById('hidden-image-path').value = imagePath;
        document.getElementById('hidden-gemini-response').value = JSON.stringify(data);
        document.getElementById('hidden-total-calories').value = data.total_calories;
        document.getElementById('confirm-section').classList.remove('hidden');
    }

    function showError(msg) {
        document.getElementById('analyze-error').textContent = msg;
        document.getElementById('analyze-error').classList.remove('hidden');
        document.getElementById('analyze-loading').classList.add('hidden');
    }

    function resetForm() {
        document.getElementById('confirm-section').classList.add('hidden');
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
