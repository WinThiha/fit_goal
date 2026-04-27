<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>FIT GOAL | Dominate Your Potential</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('fit-goal.ico') }}">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            pink: '#ff2d75',
                            dark: '#120d0e',
                            card: '#1c1416',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { background-color: #120d0e; color: #e5e7eb; }
        .text-glow { text-shadow: 0 0 15px rgba(255, 45, 117, 0.4); }
        .hero-gradient { background: radial-gradient(circle at center, rgba(255, 45, 117, 0.05) 0%, rgba(18, 13, 14, 1) 70%); }
        .card-border-gradient { border: 1px solid rgba(255, 45, 117, 0.1); transition: all 0.3s ease; }
        .card-border-gradient:hover { border-color: rgba(255, 45, 117, 0.5); background-color: rgba(255, 45, 117, 0.02); }
    </style>
</head>
<body class="antialiased">
    <header class="fixed top-0 left-0 w-full z-50 bg-brand-dark/80 backdrop-blur-md border-b border-white/5">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center">
                <span class="text-brand-pink italic font-black text-2xl tracking-tighter">FIT GOAL</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-brand-pink text-white text-sm font-bold uppercase tracking-widest hover:bg-brand-pink/90 transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 border border-brand-pink text-brand-pink text-sm font-bold uppercase tracking-widest hover:bg-brand-pink/10 transition-colors">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-6 py-2 bg-brand-pink text-white text-sm font-bold uppercase tracking-widest hover:bg-brand-pink/90 transition-colors">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="relative pt-32 pb-20 overflow-hidden min-h-[90vh] flex flex-col items-center justify-center hero-gradient" id="hero">
            <div class="absolute inset-0 flex justify-center items-center opacity-30 pointer-events-none">
                <img alt="Hero Athletic Duo" class="h-full w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0zQTMCb1g7AJY2MhtWzDOKJhkkaJVZ17iv8WXg7UZSjD9VMsgvvpOMXtUwxSzm-9ckhQ0aoTIxJaeXHY6-OjOKyggdhC8EVAtDrePcFrx_o1unJRvWpQIb-ljw1tH8W18LSUCbnp8f-0BkbKiT-lobDO3cpHqjqeVYcUZI_Y5tVQBkR5QPl9fugk3gxbDWAatDVI1wbHRxlJNEvVT6DGjOicoGYabT-XzWFpXsHbbcQPQmQmBVdsOzAcBE6Q6it_MMpRc38yagp0">
            </div>

            <div class="relative z-10 text-center max-w-4xl px-6">
                <div class="mb-8 inline-flex items-center justify-center w-16 h-16 bg-brand-pink/10 border border-brand-pink/30 rounded-lg">
                    <svg class="h-8 w-8 text-brand-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </div>

                <h1 class="text-5xl md:text-7xl font-black text-white uppercase tracking-tight mb-6">
                    Dominate Your<br>
                    <span class="text-brand-pink text-glow">Potential</span>
                </h1>

                <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto leading-relaxed mb-10">
                    Precision tracking, data-driven insights, and relentless performance optimization. Engineered for athletes who demand excellence.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    @auth
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-10 py-4 bg-brand-pink text-white text-sm font-bold uppercase tracking-[0.2em] hover:bg-brand-pink/90 transition-all transform hover:scale-105">
                            Go to Dashboard
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-4 bg-brand-pink text-white text-sm font-bold uppercase tracking-[0.2em] hover:bg-brand-pink/90 transition-all transform hover:scale-105">
                                Register
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-4 border border-white/20 text-white text-sm font-bold uppercase tracking-[0.2em] hover:bg-white/5 transition-all">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        <section class="py-24 bg-brand-dark border-t border-white/5" id="arsenal">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-black text-white uppercase tracking-widest mb-4">The Arsenal</h2>
                    <div class="h-1.5 w-20 bg-brand-pink mx-auto"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="card-border-gradient bg-brand-card p-10 flex flex-col relative overflow-hidden group">
                        <div class="mb-6 inline-flex items-center justify-center w-12 h-12 bg-white/5 border border-white/10 rounded group-hover:border-brand-pink/50 transition-colors">
                            <svg class="h-6 w-6 text-brand-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white uppercase tracking-wider mb-4">Food Tracking</h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-8">
                            Log every meal with text or a single photo. Calories, items, and totals — parsed by AI, stored cleanly, ready to review at a glance.
                        </p>
                        <a href="{{ route('login') }}" class="mt-auto inline-flex items-center text-brand-pink text-xs font-black uppercase tracking-[0.2em] hover:translate-x-2 transition-transform">
                            Start Tracking <span class="ml-2">→</span>
                        </a>
                        <div class="absolute -right-4 -top-4 text-white/5 pointer-events-none opacity-20">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13.133l4.468-4.467 3.532 3.533 5.468-5.467 4.532 4.533V21H3v-7.867z"></path></svg>
                        </div>
                    </div>

                    <div class="card-border-gradient bg-brand-card p-10 flex flex-col relative overflow-hidden group">
                        <div class="mb-6 inline-flex items-center justify-center w-12 h-12 bg-white/5 border border-white/10 rounded group-hover:border-brand-pink/50 transition-colors">
                            <svg class="h-6 w-6 text-brand-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white uppercase tracking-wider mb-4">Meal Plan</h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-8">
                            A 7-day, AI-generated plan tuned to your goals, calorie target, and locale. Regenerate any time — keep what works.
                        </p>
                        <a href="{{ route('login') }}" class="mt-auto inline-flex items-center text-brand-pink text-xs font-black uppercase tracking-[0.2em] hover:translate-x-2 transition-transform">
                            Build Your Plan <span class="ml-2">→</span>
                        </a>
                        <div class="absolute -right-4 -top-4 text-white/5 pointer-events-none opacity-20">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"></path></svg>
                        </div>
                    </div>

                    <div class="card-border-gradient bg-brand-card p-10 flex flex-col relative overflow-hidden group">
                        <div class="mb-6 inline-flex items-center justify-center w-12 h-12 bg-white/5 border border-white/10 rounded group-hover:border-brand-pink/50 transition-colors">
                            <svg class="h-6 w-6 text-brand-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white uppercase tracking-wider mb-4">AI Coaching</h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-8">
                            Personalized suggestions from your profile, weight trend, and recent intake. Practical guidance — not generic advice.
                        </p>
                        <a href="{{ route('login') }}" class="mt-auto inline-flex items-center text-brand-pink text-xs font-black uppercase tracking-[0.2em] hover:translate-x-2 transition-transform">
                            View Intelligence <span class="ml-2">→</span>
                        </a>
                        <div class="absolute -right-4 -top-4 text-white/5 pointer-events-none opacity-20">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-brand-dark/50 border-t border-white/5">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <p class="text-[10px] uppercase tracking-[0.4em] text-gray-500 font-bold mb-10">Trusted By Elite Competitors</p>
                <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-30 grayscale hover:grayscale-0 transition-all duration-700">
                    <span class="text-xl font-black italic text-white tracking-tighter bg-white/5 px-6 py-2 rounded">VANGUARD</span>
                    <span class="text-xl font-black italic text-white tracking-tighter bg-white/5 px-6 py-2 rounded">APEX</span>
                    <span class="text-xl font-black italic text-white tracking-tighter bg-white/5 px-6 py-2 rounded">IRON SYNDICATE</span>
                    <span class="text-xl font-black italic text-white tracking-tighter bg-white/5 px-6 py-2 rounded">VELOCITY</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-brand-dark py-10 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-12">
                <span class="text-brand-pink italic font-black text-xl tracking-tighter">FIT GOAL</span>
                <div class="hidden md:flex gap-8">
                    <a href="#" class="text-[10px] uppercase font-bold tracking-widest text-gray-500 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-[10px] uppercase font-bold tracking-widest text-gray-500 hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="text-[10px] uppercase font-bold tracking-widest text-gray-500 hover:text-white transition-colors">Support</a>
                    <a href="#" class="text-[10px] uppercase font-bold tracking-widest text-gray-500 hover:text-white transition-colors">Contact</a>
                </div>
            </div>
            <div class="text-[10px] uppercase font-bold tracking-widest text-gray-600">
                © {{ date('Y') }} FIT GOAL PERFORMANCE. ENGINEERED FOR EXCELLENCE.
            </div>
        </div>
    </footer>
</body>
</html>
