<!-- TOP HEADER -->
<header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-5 lg:px-8">
    <div class="flex items-center gap-4">
        <button id="menuBtn" class="lg:hidden text-slate-600">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>

        <div>
            <h2 class="text-lg font-bold text-slate-800">Dashboard</h2>
            <p class="text-xs text-slate-500 hidden sm:block">
                Welcome to your HR management workspace
            </p>
        </div>
    </div>

    <!-- RIGHT HEADER -->
    <div class="flex items-center gap-4">
        <!-- Notification -->
        <button class="relative p-2.5 rounded-full hover:bg-slate-100 text-slate-600">
            <i data-lucide="bell" class="w-5 h-5"></i>
            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
        </button>

        <div class="h-8 border-l border-slate-200"></div>

        <!-- User Profile -->

        <div class="relative" id="userDropdown">

            <!-- Toggle Button -->
            <button type="button" id="userDropdownBtn" class="flex items-center gap-3 text-left focus:outline-none">

                <div class="hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        Shane Da Silva
                    </p>
                    <p class="text-xs text-slate-500">HR Manager</p>
                </div>

                <div
                    class="w-10 h-10 rounded-full bg-blue-100 text-blue-700
            flex items-center justify-center font-bold">
                    SD
                </div>

                <i data-lucide="chevron-down" id="dropdownIcon"
                    class="w-4 h-4 text-slate-500 hidden sm:block transition-transform">
                </i>
            </button>

            <!-- Dropdown Menu -->
            <div id="userDropdownMenu"
                class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl
        shadow-lg border border-slate-100 z-50 overflow-hidden">

                <!-- User Information -->
                <div class="px-4 py-3 border-b border-slate-100">
                    <p class="text-sm font-semibold text-slate-800">
                        Shane Da Silva
                    </p>
                    <p class="text-xs text-slate-500">
                        shane@example.com
                    </p>
                </div>

                <!-- Menu Items -->
                <div class="p-2">

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                text-sm text-slate-600 hover:bg-slate-100">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        My Profile
                    </a>

                    <a href="/hrm/settings"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                text-sm text-slate-600 hover:bg-slate-100">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        Settings
                    </a>

                    <div class="border-t border-slate-100 my-2"></div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5
                    rounded-lg text-sm text-red-600 hover:bg-red-50">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</header>
