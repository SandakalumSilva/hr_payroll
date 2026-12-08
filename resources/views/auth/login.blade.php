{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | HR & Payroll Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-50">

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

    <!-- LEFT SECTION -->
    <section class="hidden lg:flex flex-col justify-between bg-[#00008B] p-12 xl:p-16 text-white relative overflow-hidden">

        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-blue-500/20"></div>
        <div class="absolute -bottom-40 -left-20 w-96 h-96 rounded-full bg-blue-400/20"></div>

        <!-- Logo -->
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                <i data-lucide="users" class="w-7 h-7 text-[#00008B]"></i>
            </div>

            <div>
                <h1 class="text-xl font-bold">HR Manager</h1>
                <p class="text-xs text-blue-200">HR & Payroll System</p>
            </div>
        </div>

        <!-- Introduction -->
        <div class="relative z-10 max-w-xl">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm mb-8">
                <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                Employee Management Platform
            </div>

            <h2 class="text-4xl xl:text-5xl font-bold leading-tight">
                Manage your workforce with confidence.
            </h2>

            <p class="text-blue-200 text-base leading-8 mt-6">
                Simplify your HR operations with one powerful platform.
                Manage employees, attendance, leaves, payroll and
                organizational activities in one secure workspace.
            </p>

            <div class="mt-10 space-y-6">

                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <span class="text-sm text-blue-100">Employee Management</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    </div>
                    <span class="text-sm text-blue-100">Attendance & Leave Management</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <span class="text-sm text-blue-100">Payroll Management</span>
                </div>

            </div>
        </div>

        <div class="relative z-10 text-xs text-blue-300">
            © {{ date('Y') }} HR Manager. All rights reserved.
        </div>

    </section>


    <!-- RIGHT SECTION -->
    <section class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-16 bg-white">

        <div class="w-full max-w-md">

            <!-- Mobile Logo -->
            <div class="flex items-center gap-3 mb-12 lg:hidden">
                <div class="w-11 h-11 bg-[#00008B] rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-white"></i>
                </div>

                <div>
                    <h1 class="text-lg font-bold text-slate-900">HR Manager</h1>
                    <p class="text-xs text-slate-500">HR & Payroll System</p>
                </div>
            </div>

            <!-- Heading -->
            <div class="mb-8">

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-6">
                    <i data-lucide="lock-keyhole" class="w-6 h-6 text-blue-700"></i>
                </div>

                <h2 class="text-3xl font-bold text-slate-900">
                    Welcome back!
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Please enter your credentials to access your account.
                </p>

            </div>


            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl">
                    <div class="flex items-center gap-2 text-green-700 text-sm">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        {{ session('status') }}
                    </div>
                </div>
            @endif


            <!-- General Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex items-center gap-2 text-red-700 text-sm font-medium">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        Login failed. Please check your credentials.
                    </div>
                </div>
            @endif


            <!-- LOGIN FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">

                @csrf

                <!-- Email -->
                <div>

                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>

                    <div class="relative">

                        <i data-lucide="mail"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full pl-12 pr-4 py-3.5 rounded-xl border
                            @error('email') border-red-400 @else border-slate-200 @enderror
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                            outline-none text-sm text-slate-800"
                        >

                    </div>

                    @error('email')
                        <p class="text-sm text-red-600 mt-2 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- Password -->
                <div>

                    <div class="flex items-center justify-between mb-2">

                        <label for="password" class="text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-blue-700 hover:text-blue-900">
                                Forgot password?
                            </a>
                        @endif

                    </div>

                    <div class="relative">

                        <i data-lucide="lock"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            class="w-full pl-12 pr-12 py-3.5 rounded-xl border
                            @error('password') border-red-400 @else border-slate-200 @enderror
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                            outline-none text-sm text-slate-800"
                        >

                        <button type="button"
                            id="togglePassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">

                            <i data-lucide="eye" id="eyeIcon" class="w-5 h-5"></i>

                        </button>

                    </div>

                    @error('password')
                        <p class="text-sm text-red-600 mt-2 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- Remember Me -->
                <div class="flex items-center">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="w-4 h-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"
                    >

                    <label for="remember" class="ml-2 text-sm text-slate-600">
                        Remember me
                    </label>

                </div>


                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-[#00008B] hover:bg-blue-900 text-white
                    font-semibold py-3.5 rounded-xl transition duration-200
                    flex items-center justify-center gap-2 shadow-lg shadow-blue-900/10">

                    Sign In
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>

                </button>

            </form>


            <!-- Footer -->
            <div class="mt-10 pt-6 border-t border-slate-100 text-center">

                <p class="text-xs text-slate-400">
                    Secure HR & Payroll Management System
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Developed by
                    <span class="font-semibold text-slate-600">
                        Sandakelum Silva
                    </span>
                </p>

            </div>

        </div>

    </section>

</div>


<!-- Password Toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';

            document.getElementById('eyeIcon').setAttribute(
                'data-lucide',
                isPassword ? 'eye-off' : 'eye'
            );

            lucide.createIcons();
        });

        lucide.createIcons();

    });
</script>

</body>
</html>
