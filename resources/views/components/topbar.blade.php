<header class="relative z-50 flex items-center justify-between bg-gradient-to-r from-red-700 via-red-600 to-red-500 shadow-xl p-4 rounded-b-2xl">
    <!-- Mobile menu toggle button -->
    <button class="md:hidden text-white text-2xl hover:text-yellow-200 transition-transform transform hover:scale-110" id="mobileMenuBtn" aria-label="Open menu">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- Search -->
    <form method="GET" action="{{ route('siswa.index') }}" class="flex-1 max-w-md mx-4">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Cari siswa..."
               class="w-full rounded-lg bg-red-100/60 border border-red-300 px-3 py-2 text-red-900 placeholder-red-700 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-300 transition-all duration-300 hover:bg-red-200/80 shadow-inner">
    </form>

    <!-- User Menu -->
    <div class="relative z-50">
        <button id="userMenuBtn" 
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition transform hover:scale-105 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.797.755 6.879 2.047M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            {{ Auth::user()->name ?? 'Guest' }}
        </button>
        <div id="userMenuDropdown" 
             class="hidden absolute right-0 mt-2 w-52 bg-gradient-to-br from-red-600 to-red-400 text-white 
                    rounded-lg shadow-2xl overflow-hidden z-50 animate-fadeIn border border-red-300">
            <a href="{{ route('profile.edit') }}" 
               class="block px-4 py-2 hover:bg-yellow-300 hover:text-red-900 transition-all">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full text-left px-4 py-2 hover:bg-yellow-300 hover:text-red-900 transition-all">Log Out</button>
            </form>
        </div>
    </div>
</header>

<script>
    // Toggle dropdown user menu
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    userMenuBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        userMenuDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!userMenuBtn.contains(e.target) && !userMenuDropdown.contains(e.target)) {
            userMenuDropdown.classList.add('hidden');
        }
    });
</script>
