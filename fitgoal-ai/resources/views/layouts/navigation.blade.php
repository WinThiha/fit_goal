<header class="fixed top-0 w-full border-b border-[#333333] shadow-[0_0_15px_rgba(216,27,96,0.1)] flex justify-between items-center px-6 py-6 z-50 bg-[#0A0A0A] dark:bg-[#0A0A0A] h-[80px]">
    <div class="flex items-center gap-2">
        <span class="text-2xl font-black italic text-[#D81B60]">Fit Goal</span>
    </div>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex items-center gap-8 font-lexend uppercase tracking-wider text-sm font-bold">
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('dashboard') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('dashboard') }}">{{ __('navigation.dashboard') }}</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('profile.health.edit') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('profile.health.edit') }}">{{ __('navigation.profile') }}</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('food.create') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('food.create') }}">{{ __('navigation.log_food') }}</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('food.history*') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('food.history') }}">{{ __('navigation.history') }}</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('meal-plan.*') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('meal-plan.index') }}">{{ __('navigation.meal_plan') }}</a>
    </nav>

    <div class="flex items-center gap-4">
        <!-- Language toggle -->
        @auth
        <div class="hidden sm:flex gap-1 text-xs">
            @foreach(['en' => 'EN', 'my' => 'MY', 'ja' => 'JP'] as $code => $label)
                <button type="button" onclick="setLocale('{{ $code }}')"
                    class="px-2 py-1 rounded font-bold tracking-wider transition-colors
                        {{ auth()->user()->locale === $code
                            ? 'bg-[#D81B60] text-white'
                            : 'bg-[#1E1E1E] text-gray-400 hover:text-white hover:bg-[#333333]' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        @endauth

        <!-- Theme toggle -->
        <button type="button" id="theme-toggle" aria-label="Toggle theme"
            class="text-gray-400 hover:text-[#D81B60] transition-colors">
            <span class="material-symbols-outlined text-2xl" id="theme-toggle-icon">dark_mode</span>
        </button>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button aria-label="Account" class="text-gray-400 hover:text-[#D81B60] transition-colors">
                    <span class="material-symbols-outlined text-2xl">account_circle</span>
                </button>
            </x-slot>
            <x-slot name="content">
                <div class="px-4 py-2 border-b border-[#333333]">
                    <div class="font-medium text-sm text-on-surface">{{ auth()->user()->name }}</div>
                </div>

                <x-dropdown-link :href="route('profile.edit')" class="text-gray-400 hover:text-white hover:bg-[#1E1E1E]">
                    {{ __('navigation.user_info') }}
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-gray-400 hover:text-white hover:bg-[#1E1E1E]">
                        {{ __('navigation.logout') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>

<!-- BottomNavBar for Mobile -->
<nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 py-2 md:hidden bg-[#1E1E1E] border-t border-[#333333] shadow-2xl">
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('dashboard') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('dashboard') }}">
        <span class="material-symbols-outlined mb-1 text-xl" data-icon="dashboard">dashboard</span>
        <span class="font-lexend text-[10px] uppercase font-bold">{{ __('navigation.dashboard') }}</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('profile.health.edit') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('profile.health.edit') }}">
        <span class="material-symbols-outlined mb-1 text-xl" data-icon="person">person</span>
        <span class="font-lexend text-[10px] uppercase font-bold">{{ __('navigation.profile') }}</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('food.create') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('food.create') }}">
        <span class="material-symbols-outlined mb-1 text-xl" data-icon="add_circle">add_circle</span>
        <span class="font-lexend text-[10px] uppercase font-bold">{{ __('navigation.log_food') }}</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('food.history*') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('food.history') }}">
        <span class="material-symbols-outlined mb-1 text-xl" data-icon="history">history</span>
        <span class="font-lexend text-[10px] uppercase font-bold">{{ __('navigation.history') }}</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('meal-plan.*') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('meal-plan.index') }}">
        <span class="material-symbols-outlined mb-1 text-xl" data-icon="restaurant_menu">restaurant_menu</span>
        <span class="font-lexend text-[10px] uppercase font-bold">{{ __('navigation.meal_plan') }}</span>
    </a>
</nav>

{{-- Hidden legacy nav for Alpine.js/Dropdown to work if needed --}}
<nav x-data="{ open: false }" class="hidden">
    <!-- ...existing code... -->
</nav>

<script>
    async function setLocale(locale) {
        try {
            await fetch('{{ route('locale.update') }}', {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ locale }),
            });
            window.location.reload();
        } catch (e) {
            console.error('Locale switch failed', e);
        }
    }
</script>
