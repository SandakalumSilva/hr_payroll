@extends('layouts.app')
@section('content')
    <!-- PAGE CONTENT -->

        <!-- Page Heading -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-7 gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">HR Overview</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Here's what's happening with your organization today.
                </p>
            </div>

            <div class="text-sm text-slate-500 flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span id="currentDate"></span>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between items-center">
                    <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="users" class="text-blue-600"></i>
                    </div>
                    <span class="text-xs text-green-600 font-medium">+8.2%</span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Total Employees</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">248</h3>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between items-center">
                    <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="user-check" class="text-green-600"></i>
                    </div>
                    <span class="text-xs text-green-600 font-medium">Today</span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Present Today</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">218</h3>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between items-center">
                    <div class="w-11 h-11 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="calendar-clock" class="text-orange-600"></i>
                    </div>
                    <span class="text-xs text-orange-600 font-medium">Pending</span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Leave Requests</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">12</h3>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between items-center">
                    <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="wallet" class="text-purple-600"></i>
                    </div>
                    <span class="text-xs text-slate-500 font-medium">This Month</span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Total Payroll</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">$45,850</h3>
            </div>
        </div>

        <!-- CONTENT GRID -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Attendance -->
            <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-bold text-slate-800">Attendance Overview</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Today's employee attendance
                        </p>
                    </div>
                    <a href="/hrm/attendance" class="text-sm text-blue-600 font-medium hover:underline">
                        View All
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-green-50 rounded-xl p-4">
                        <p class="text-xs text-green-700">Present</p>
                        <h3 class="text-2xl font-bold text-green-700 mt-2">218</h3>
                    </div>

                    <div class="bg-red-50 rounded-xl p-4">
                        <p class="text-xs text-red-700">Absent</p>
                        <h3 class="text-2xl font-bold text-red-700 mt-2">15</h3>
                    </div>

                    <div class="bg-orange-50 rounded-xl p-4">
                        <p class="text-xs text-orange-700">Late</p>
                        <h3 class="text-2xl font-bold text-orange-700 mt-2">10</h3>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-xs text-blue-700">On Leave</p>
                        <h3 class="text-2xl font-bold text-blue-700 mt-2">5</h3>
                    </div>
                </div>

                <div class="mt-7">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-600">Attendance Rate</span>
                        <span class="font-semibold text-slate-800">87.9%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-3">
                        <div class="bg-blue-600 h-3 rounded-full" style="width: 87.9%"></div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h3 class="font-bold text-slate-800 mb-5">Quick Actions</h3>

                <div class="space-y-3">
                    <a href="/hrm/leave"
                        class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:bg-blue-50">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="calendar-plus" class="text-blue-600 w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                Manage Leaves
                            </p>
                            <p class="text-xs text-slate-500">Review leave requests</p>
                        </div>
                    </a>

                    <a href="/hrm/attendance"
                        class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:bg-blue-50">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="clock" class="text-green-600 w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                Attendance
                            </p>
                            <p class="text-xs text-slate-500">
                                View attendance records
                            </p>
                        </div>
                    </a>

                    <a href="/hrm/payroll"
                        class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:bg-blue-50">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="wallet" class="text-purple-600 w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                Process Payroll
                            </p>
                            <p class="text-xs text-slate-500">
                                Manage employee salaries
                            </p>
                        </div>
                    </a>

                    <a href="/hrm/sales-target"
                        class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:bg-blue-50">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="target" class="text-orange-600 w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                Sales Targets
                            </p>
                            <p class="text-xs text-slate-500">
                                Manage employee targets
                            </p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- RECENT LEAVE REQUESTS -->
        <div class="bg-white rounded-xl border border-slate-200 mt-6 p-6">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h3 class="font-bold text-slate-800">Recent Leave Requests</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Latest employee leave applications
                    </p>
                </div>
                <a href="/hrm/leave" class="text-sm text-blue-600 font-medium">
                    View All
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Employee</th>
                            <th class="px-4 py-3">Leave Type</th>
                            <th class="px-4 py-3">From</th>
                            <th class="px-4 py-3">To</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-4 font-medium text-slate-800">
                                John Smith
                            </td>
                            <td class="px-4 py-4 text-slate-600">Annual Leave</td>
                            <td class="px-4 py-4 text-slate-600">Dec 10, 2026</td>
                            <td class="px-4 py-4 text-slate-600">Dec 12, 2026</td>
                            <td class="px-4 py-4">
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs">Pending</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-medium text-slate-800">
                                Sarah Johnson
                            </td>
                            <td class="px-4 py-4 text-slate-600">Sick Leave</td>
                            <td class="px-4 py-4 text-slate-600">Dec 08, 2026</td>
                            <td class="px-4 py-4 text-slate-600">Dec 09, 2026</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Approved</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-medium text-slate-800">
                                Michael Brown
                            </td>
                            <td class="px-4 py-4 text-slate-600">Casual Leave</td>
                            <td class="px-4 py-4 text-slate-600">Dec 15, 2026</td>
                            <td class="px-4 py-4 text-slate-600">Dec 16, 2026</td>
                            <td class="px-4 py-4">
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs">Pending</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
@endsection
