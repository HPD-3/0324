<aside id="sidebar"
       class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-red-700 via-red-600 to-red-500
              border-r border-red-700 text-red-50 transform -translate-x-full md:translate-x-0
              transition-transform duration-300 shadow-xl z-40">

    <!-- Header -->
    <div class="flex items-center justify-between p-5 bg-red-800 border-b border-red-700 shadow">
        <h2 class="text-2xl font-extrabold tracking-wide text-white">Menu Siswa</h2>
        <!-- Tombol Close mobile -->
        <button id="closeSidebar"
                class="md:hidden text-red-100 hover:text-yellow-300 transition-transform transform hover:scale-125 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Menu -->
    <nav class="p-5 space-y-4">
        <a href="{{ route('siswa.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg text-base font-semibold transition-all duration-200
                  hover:bg-red-600/80 hover:pl-7 hover:shadow-lg
                  {{ request()->routeIs('siswa.index') ? 'bg-red-700 shadow-md text-white' : 'text-red-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
            </svg>
            Home
        </a>

        <a href="{{ route('siswa.create') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg text-base font-semibold transition-all duration-200
                  hover:bg-red-600/80 hover:pl-7 hover:shadow-lg
                  {{ request()->routeIs('siswa.create') ? 'bg-red-700 shadow-md text-white' : 'text-red-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Siswa
        </a>
    </nav>
</aside>
