<header class="fixed top-0 w-full border-b border-[#333333] shadow-[0_0_15px_rgba(216,27,96,0.1)] flex justify-between items-center px-6 py-6 z-50 bg-[#0A0A0A] h-[80px]">
    <div class="flex items-center gap-2">
        <span class="text-2xl font-black italic text-[#D81B60]">Fit Goal</span>
    </div>
    <!-- Desktop Nav -->
    <nav class="hidden md:flex items-center gap-8 font-lexend uppercase tracking-wider text-sm font-bold">
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('dashboard') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('food.create') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('food.create') }}">Log Food</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('food.history') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('food.history') }}">History</a>
        <a class="transition-colors hover:bg-[#1E1E1E] hover:scale-105 duration-200 px-2 py-1 rounded {{ request()->routeIs('profile.health.edit') ? 'text-[#D81B60] border-b-2 border-[#D81B60]' : 'text-gray-400 hover:text-white' }}" href="{{ route('profile.health.edit') }}">Profile</a>
    </nav>
    <div class="flex items-center gap-4">
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button aria-label="Account" class="text-gray-400 hover:text-[#D81B60] transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="account_circle">account_circle</span>
                </button>
            </x-slot>
            <x-slot name="content">
                <div class="px-4 py-2 border-b border-[#333333]">
                    <div class="font-medium text-sm text-on-surface">{{ auth()->user()->name }}</div>
                </div>
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-gray-400 hover:text-white hover:bg-[#1E1E1E]">
                        {{ __('navigation.logout') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>

<!-- BottomNavBar for Mobile -->
<nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 py-2 md:hidden bg-[#1E1E1E] border-t border-[#333333] shadow-2xl">
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('dashboard') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('dashboard') }}">
        <span class="material-symbols-outlined mb-1 text-xl {{ request()->routeIs('dashboard') ? 'filled' : '' }}" data-icon="dashboard">dashboard</span>
        <span class="font-lexend text-[10px] uppercase font-bold">Dashboard</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('food.create') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('food.create') }}">
        <span class="material-symbols-outlined mb-1 text-xl {{ request()->routeIs('food.create') ? 'filled' : '' }}" data-icon="add_circle">add_circle</span>
        <span class="font-lexend text-[10px] uppercase font-bold">Log</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('food.history') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('food.history') }}">
        <span class="material-symbols-outlined mb-1 text-xl {{ request()->routeIs('food.history') ? 'filled' : '' }}" data-icon="history">history</span>
        <span class="font-lexend text-[10px] uppercase font-bold">History</span>
    </a>
    <a class="flex flex-col items-center justify-center p-2 transition-all {{ request()->routeIs('profile.health.edit') ? 'text-[#D81B60] bg-[#0A0A0A] rounded-lg scale-110 shadow-[0_0_10px_rgba(216,27,96,0.2)]' : 'text-gray-500 hover:text-[#D81B60]' }}" href="{{ route('profile.health.edit') }}">
        <span class="material-symbols-outlined mb-1 text-xl {{ request()->routeIs('profile.health.edit') ? 'filled' : '' }}" data-icon="person">person</span>
        <span class="font-lexend text-[10px] uppercase font-bold">Profile</span>
    </a>
</nav>

{{-- Hidden legacy nav for Alpine.js/Dropdown to work if needed --}}
<nav x-data="{ open: false }" class="hidden">
    <!-- ...existing code... -->
</nav>
