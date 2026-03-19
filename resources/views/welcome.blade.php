<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Management System</title>
    @vite('resources/css/app.css')
    <script defer src="https://unpkg.com/alpinejs"></script>
</head>
<body class="bg-gray-100 dark:bg-zinc-900 text-gray-800 dark:text-gray-100">

<div class="min-h-screen flex items-center justify-center px-6 py-10">

    <div class="max-w-5xl w-full grid lg:grid-cols-2 gap-10 items-center">

        <!-- LEFT SIDE HERO -->
        <div class="space-y-6">
            <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                Manage Your Company <br>
                <span class="text-blue-600">Employees Easily</span>
            </h1>

            <p class="text-gray-500 text-lg">
                Modern employee management system for attendance, payroll, and reports.
            </p>

            <!-- AUTH BUTTONS -->
            <div class="flex gap-4 mt-6">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-6 py-3 rounded-lg bg-blue-600 text-white shadow hover:bg-blue-700 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-lg bg-white shadow border hover:bg-gray-50 transition">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-lg bg-blue-600 text-white shadow hover:bg-blue-700 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- RIGHT SIDE STATS -->
        <div class="grid grid-cols-2 gap-6">
            <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-blue-500 to-blue-700 shadow-lg">
                <p class="text-sm">Total Employees</p>
                <h2 class="text-3xl font-bold">120+</h2>
            </div>

            <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-green-500 to-green-700 shadow-lg">
                <p class="text-sm">Departments</p>
                <h2 class="text-3xl font-bold">8</h2>
            </div>

            <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-purple-500 to-purple-700 shadow-lg">
                <p class="text-sm">Positions</p>
                <h2 class="text-3xl font-bold">24</h2>
            </div>

            <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-pink-500 to-red-500 shadow-lg">
                <p class="text-sm">Payroll Managed</p>
                <h2 class="text-3xl font-bold">₱1.2M</h2>
            </div>
        </div>

    </div>
</div>

</body>
</html>
