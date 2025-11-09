<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Spin & Win')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gradient-to-b from-slate-100 to-white text-slate-800">
    <div class="min-h-screen flex flex-col">

        <header class="bg-white/60 backdrop-blur-md sticky top-0 z-50 shadow-sm">
            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold shadow-md">SW</div>
                    <div>
                        <div class="font-semibold text-lg">Spin & Win</div>
                        <div class="text-xs text-slate-500">Win prizes, collect points</div>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('how-it-works') }}" class="text-sm font-medium text-slate-700 hover:text-purple-600 transition">How it works</a>
                    <a href="{{ route('leaderboard') }}" class="text-sm font-medium text-slate-700 hover:text-purple-600 transition">Leaderboard</a>

                    @auth
                        <span class="text-sm text-slate-600">Hi, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-purple-600 hover:text-purple-800 transition">Login</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium bg-purple-600 text-white px-4 py-1.5 rounded-lg hover:bg-purple-700 transition">Register</a>
                    @endauth
                </nav>

                <button id="menuBtn" class="md:hidden flex flex-col justify-center items-center w-8 h-8 text-slate-700 hover:text-purple-600 focus:outline-none">
                    <span class="w-6 h-0.5 bg-current mb-1 transition-all"></span>
                    <span class="w-6 h-0.5 bg-current mb-1 transition-all"></span>
                    <span class="w-6 h-0.5 bg-current transition-all"></span>
                </button>
            </div>

            <nav id="mobileMenu" class="md:hidden hidden flex flex-col bg-white/90 backdrop-blur-md border-t border-slate-200">
                <a href="{{ route('how-it-works') }}" class="px-6 py-3 text-sm font-medium text-slate-700 hover:bg-purple-50 hover:text-purple-600 transition">How it works</a>
                <a href="#leaderboard" class="px-6 py-3 text-sm font-medium text-slate-700 hover:bg-purple-50 hover:text-purple-600 transition">Leaderboard</a>

                @auth
                    <span class="px-6 py-2 text-sm text-slate-600">Hi, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="px-6 pb-3">
                        @csrf
                        <button type="submit" class="w-full text-left text-sm font-medium text-red-500 hover:text-red-700 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-3 text-sm font-medium text-purple-600 hover:bg-purple-50 hover:text-purple-700 transition">Login</a>
                    <a href="{{ route('register') }}" class="px-6 py-3 text-sm font-medium bg-purple-600 text-white text-center rounded-lg mx-4 mb-3 hover:bg-purple-700 transition">Register</a>
                @endauth
            </nav>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-white border-t py-6">
            <div class="max-w-6xl mx-auto px-4 text-center text-sm text-slate-500">
                © {{ date('Y') }} <span class="font-semibold text-purple-600">Spin & Win</span> 
            </div>
        </footer>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        let open = false;

        menuBtn.addEventListener('click', () => {
            open = !open;
            mobileMenu.classList.toggle('hidden');
            menuBtn.classList.toggle('text-purple-600');

            const bars = menuBtn.querySelectorAll('span');
            if (open) {
                bars[0].classList.add('rotate-45', 'translate-y-2');
                bars[1].classList.add('opacity-0');
                bars[2].classList.add('-rotate-45', '-translate-y-2');
            } else {
                bars[0].classList.remove('rotate-45', 'translate-y-2');
                bars[1].classList.remove('opacity-0');
                bars[2].classList.remove('-rotate-45', '-translate-y-2');
            }
        });
    </script>
</body>
</html>
