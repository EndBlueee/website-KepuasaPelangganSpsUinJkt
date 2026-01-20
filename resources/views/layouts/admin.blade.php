<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Pasca Feedback</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased " x-data="{ sidebarOpen: window.innerWidth >= 1024 }" @resize.window="sidebarOpen = window.innerWidth >= 1024 ? true : false">
    <div class="flex h-screen bg-gray-200">
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0"
            :class="sidebarOpen ? '!translate-x-0' : '!-translate-x-full'">

            <div class="flex items-center justify-center h-20 border-b border-gray-100">
                <div class="flex items-center gap-2">

                    <div>
                        <h1 class="text-lg font-bold text-gray-800 leading-tight">SPs FEEDBACK</h1>
                        
                    </div>
                </div>
            </div>

            <button @click="sidebarOpen = false" class="absolute top-0 right-0 m-4 text-gray-600 hover:text-gray-900 lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <nav class="p-4 space-y-1 overflow-y-auto">
                <p class="px-4 mt-4 mb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
                {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-700 font-semibold shadow-sm ' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M3 6a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3V6ZM3 15.75a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-2.25Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3v-2.25Z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-3">Dashboard</span>
                </a>


                <a href="{{ route('admin.kuesioner') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
                {{ request()->routeIs('admin.kuesioner*') ? 'bg-red-50 text-red-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                        <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-3">Kuesioner</span>
                </a>
                <a href="{{ route('admin.responden') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
                {{ request()->routeIs('admin.responden*') ? 'bg-red-50 text-red-700 font-semibold shadow-sm ' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                        <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                    </svg>
                    <span class="ml-3">Responden</span>
                </a>



                <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group
                {{ request()->routeIs('admin.laporan.*') ? 'bg-red-50 text-red-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875ZM9.75 17.25a.75.75 0 0 0-1.5 0V18a.75.75 0 0 0 1.5 0v-.75Zm2.25-3a.75.75 0 0 1 .75.75v3a.75.75 0 0 1-1.5 0v-3a.75.75 0 0 1 .75-.75Zm3.75-1.5a.75.75 0 0 0-1.5 0V18a.75.75 0 0 0 1.5 0v-5.25Z" clip-rule="evenodd" />
                        <path d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z" />
                    </svg>
                    <span class="ml-2">Laporan</span>
                </a>

                <div x-data="{ openSettings: {{ request()->routeIs('admin.users*') ? 'true' : 'false' }} }" class="mt-2">

                    <button @click="!sidebarOpen ? sidebarOpen = true : openSettings = !openSettings"
                        class="flex items-center w-full px-4 py-3 rounded-lg transition-colors duration-200 group whitespace-nowrap text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm"
                        :class="!sidebarOpen ? 'justify-center' : 'justify-between'">

                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 flex-shrink-0">
                                <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 5.389c-.421.077-.815.166-1.182.272l-1.59-1.59c-.647-.647-1.696-.647-2.343 0L2.76 5.246c-.647.647-.647 1.695 0 2.342l1.59 1.59c-.105.368-.195.761-.272 1.183l-1.566.18c-.904.15-1.566.932-1.566 1.85v1.795c0 .917.662 1.699 1.567 1.85l1.566.18c.077.421.166.815.272 1.183l-1.59 1.59c-.647.647-1.696-.647-2.343 0l1.174 1.175c.647.647 1.696.647 2.343 0l1.59-1.59c.368.105.761.195 1.183.272l.18 1.566c.15.904.932 1.566 1.85 1.566h1.795c.917 0 1.699-.662 1.85-1.567l.18-1.566c.421-.077.815-.166 1.183-.272l1.59 1.59c.647.647 1.696.647 2.343 0l1.175-1.175c.647-.647.647-1.696 0-2.343l-1.59-1.59c.105-.368.195-.761.272-1.183l1.566-.18c.904-.15 1.566-.932 1.566-1.85v-1.795c0-.917-.662-1.699-1.567-1.85l-1.566-.18c-.077-.421-.166-.815-.272-1.183l1.59-1.59c.647-.647 1.696-.647 2.343 0l-1.175-1.175c-.647-.647-1.696-.647-2.343 0l-1.59 1.59c-.368-.105-.761-.195-1.183-.272l-.18-1.566c-.15-.904-.932-1.566-1.85-1.566h-1.795ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                            </svg>

                            <span class="ml-3 font-medium transition-all duration-200 overflow-hidden"
                                :class="!sidebarOpen ? 'opacity-0 w-0 hidden' : 'opacity-100 w-auto'">
                                Pengaturan
                            </span>
                        </div>

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="size-4 transition-transform duration-200 flex-shrink-0"
                            :class="{ 'rotate-180': openSettings, 'hidden': !sidebarOpen }">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="openSettings" x-transition x-cloak class="space-y-1 mt-1"
                        :class="!sidebarOpen ? 'hidden' : ''">

                        <a href="{{ route('admin.users.index') }}"
                            class="flex items-center pl-11 pr-4 py-3 text-sm rounded-lg transition-colors duration-200 group whitespace-nowrap
                       {{ request()->routeIs('admin.users*') ? 'text-red-600 font-semibold ' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
                            <span class="{{ request()->routeIs('admin.users*') ? 'bg-red-600' : 'bg-gray-400 group-hover:bg-gray-600' }}"></span>
                            Manajemen Admin
                        </a>


                        <form action="{{ route('logout') }}" method="POST" id="sidebar-logout-form">
                            @csrf
                            <button type="button" onclick="confirmSidebarLogout()"
                                class="w-full flex items-center pl-11 pr-4 py-3 text-sm text-red-600 rounded-lg transition-colors duration-200 group whitespace-nowrap hover:bg-red-50 font-medium hover:shadow-sm">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>
            </nav>
        </aside>
        <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300 ease-in-out lg:ml-64"
            :class="!sidebarOpen ? '!ml-0' : ''">
            <header class="flex items-center justify-between gap-4 p-4 h-16 bg-white border-b border-gray-200 shadow-sm z-10">
                <div class="flex items-center gap-4">

                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                            <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75ZM2 10a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 10Zm0 5.25a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-700">@yield('title', 'Admin Panel')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-700">
                            Hallo, {{ Auth::user()->name ?? 'User' }} 
                        </p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">
                        {{ str_replace('_', ' ', Auth::user()->role ?? 'Guest') }}
                        </p>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-hidden overflow-y-auto bg-gray-100 p-6">
                @yield('content')
                <footer class="mt-10 pt-6 border-t border-gray-200">
                    <div class="flex flex-col md:flex-row justify-center items-center text-xs text-gray-500">
                        <p>&copy; {{ date('Y') }} <span class="font-semibold text-gray-700">Pasca Feedback</span>. All rights reserved.</p>
                    </div>
                </footer>
            </main>

        </div>
    </div>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmSidebarLogout() {
            Swal.fire({
                title: 'Yakin ingin keluar?',
                text: "Anda harus login kembali untuk mengakses halaman ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444', // Merah
                cancelButtonColor: '#6B7280', // Abu-abu
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('sidebar-logout-form').submit();
                }
            })
        }
    </script>
    @stack('scripts')

</body>

</html>