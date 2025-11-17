<!-- Sidebar -->
<div id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-secondary-900 border-r border-secondary-200 dark:border-secondary-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-between h-16 px-6 border-secondary-200 dark:border-secondary-700">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('/logo-haadirin.png') }}" class="w-8" alt="Logo Haadirin">
                <span class="text-xl font-bold text-secondary-800 dark:text-white">Haadirin</span>
            </div>
            <button id="closeSidebar"
                class="lg:hidden p-2 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-colors duration-300">
                <svg class="w-5 h-5 text-secondary-600 dark:text-secondary-300" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <hr class="border-secondary-200 dark:border-secondary-700">

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}"
                class="flex items-center px-4 py-3 font-medium {{ request()->routeIs('dashboard') ? 'text-white bg-gradient-to-r from-primary-500 to-primary-600' : 'text-secondary-600 dark:text-secondary-300 hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-colors duration-300' }} rounded ">
                <i class="fi fi-rr-dashboard mr-4 flex item-center text-lg"></i>
                Dashboard
            </a>

        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
            <div class="flex items-center space-x-3">
                <div
                    class="w-10 h-10 bg-gradient-to-r from-primary-400 to-primary-500 rounded-full flex items-center justify-center">
                    <span class="text-sm font-medium text-white">{{ Auth::user()->getInitials() }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-secondary-900 dark:text-white truncate">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-secondary-500 dark:text-secondary-400 truncate">{{ Auth::user()->email }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
