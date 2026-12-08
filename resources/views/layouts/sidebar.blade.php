<!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-sidebar text-white flex flex-col transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:static">
            <!-- Logo -->
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="text-blue-900 w-6 h-6"></i>
                </div>
                <div class="ml-3">
                    <h1 class="text-lg font-bold">HR Manager</h1>
                    <p class="text-xs text-blue-200">HR & Payroll System</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 px-3 mb-3">
                    Main Menu
                </p>

                <a href="/hrm/dashboard" class="sidebar-link active flex items-center gap-3 px-3 py-3 rounded-lg mb-2">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 px-3 mt-7 mb-3">
                    Human Resources
                </p>

                <a href="/hrm/leave-type" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span class="text-sm">Leave Type</span>
                </a>

                <a href="/hrm/leave" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    <span class="text-sm">Leave</span>
                    <span class="ml-auto text-xs bg-red-500 px-2 py-0.5 rounded-full">5</span>
                </a>

                <a href="/hrm/attendance" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                    <span class="text-sm">Attendance</span>
                </a>

                <a href="/hrm/payroll" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                    <span class="text-sm">Payroll</span>
                </a>

                <a href="/hrm/holiday" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="calendar-days" class="w-5 h-5"></i>
                    <span class="text-sm">Holiday</span>
                </a>

                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 px-3 mt-7 mb-3">
                    Organization
                </p>

                <a href="/taxonomies?type=hrm_department"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                    <span class="text-sm">Departments</span>
                </a>

                <a href="/taxonomies?type=hrm_designation"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="briefcase-business" class="w-5 h-5"></i>
                    <span class="text-sm">Designations</span>
                </a>

                <a href="/hrm/sales-target" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="target" class="w-5 h-5"></i>
                    <span class="text-sm">Sales Targets</span>
                </a>

                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 px-3 mt-7 mb-3">
                    Configuration
                </p>

                <a href="/hrm/settings" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg mb-1">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span class="text-sm">Settings</span>
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-full flex items-center justify-center">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold">HR Administrator</p>
                        <p class="text-xs text-blue-200">System Admin</p>
                    </div>
                </div>
            </div>
        </aside>
