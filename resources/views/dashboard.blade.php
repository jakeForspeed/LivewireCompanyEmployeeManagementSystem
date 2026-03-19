<x-layouts::app :title="__('Dashboard')">

<div class="p-6 space-y-8">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
            Welcome back 👋
        </h1>
        <p class="text-gray-500">
            Here’s what’s happening in your system today.
        </p>
    </div>


    {{-- ================= ADMIN DASHBOARD ================= --}}
    @can('employees.view')

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Employees --}}
        <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow">
            <p class="text-sm opacity-80">Total Employees</p>
            <h2 class="text-3xl font-bold">{{ $totalEmployees }}</h2>
        </div>

        {{-- Departments --}}
        <div class="p-5 rounded-2xl bg-gradient-to-r from-green-500 to-green-600 text-white shadow">
            <p class="text-sm opacity-80">Departments</p>
            <h2 class="text-3xl font-bold">{{ $totalDepartments }}</h2>
        </div>

        {{-- Positions --}}
        <div class="p-5 rounded-2xl bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow">
            <p class="text-sm opacity-80">Positions</p>
            <h2 class="text-3xl font-bold">{{ $totalPositions }}</h2>
        </div>

        {{-- Salary --}}
        <div class="p-5 rounded-2xl bg-gradient-to-r from-pink-500 to-pink-600 text-white shadow">
            <p class="text-sm opacity-80">Total Salary</p>
            <h2 class="text-2xl font-bold">
                ₱{{ number_format($totalSalary, 2) }}
            </h2>
        </div>

    </div>


    {{-- ================= CARDS GRID ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Employees --}}
        <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
                Recent Hires
            </h3>

            <div class="space-y-3">
                @forelse($recentEmployees as $emp)
                    <div class="flex justify-between items-center border-b pb-2">
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white">
                                {{ $emp->user->name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $emp->created_at->format('M d, Y') }}
                            </p>
                        </div>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded">
                            New
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500">No recent hires.</p>
                @endforelse
            </div>
        </div>


        {{-- Quick Insights --}}
        <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
                Quick Insights
            </h3>

            @php
                $noManagers = \App\Models\Employee::whereNull('manager_id')->count();
            @endphp

            <div class="space-y-4">

                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">
                        Employees without manager
                    </span>
                    <span class="font-bold text-red-500">
                        {{ $noManagers }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">
                        Avg Salary
                    </span>
                    <span class="font-bold">
                        ₱{{ number_format($totalEmployees ? $totalSalary / $totalEmployees : 0, 2) }}
                    </span>
                </div>

            </div>
        </div>

    </div>

    @endcan


    {{-- ================= USER DASHBOARD ================= --}}
    @if($myEmployee)

    <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow max-w-2xl">

        <h3 class="text-lg font-semibold mb-6 text-gray-800 dark:text-white">
            My Profile
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium">{{ $myEmployee->user->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">{{ $myEmployee->user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Department</p>
                <p class="font-medium">
                    {{ $myEmployee->position->department->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Position</p>
                <p class="font-medium">
                    {{ $myEmployee->position->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Manager</p>
                <p class="font-medium">
                    {{ $myEmployee->manager->user->name ?? 'None' }}
                </p>
            </div>

            @can('view salary')
            <div>
                <p class="text-sm text-gray-500">Salary</p>
                <p class="font-medium text-green-600">
                    ₱{{ number_format($myEmployee->salary, 2) }}
                </p>
            </div>
            @endcan

            <div>
                <p class="text-sm text-gray-500">Hire Date</p>
                <p class="font-medium">
                    {{ $myEmployee->hire_date }}
                </p>
            </div>

        </div>

    </div>

    @endif

</div>

</x-layouts::app>
