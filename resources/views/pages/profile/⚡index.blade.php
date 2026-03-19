<?php

use Livewire\Component;

new class extends Component
{
    public $user;

    public function mount()
    {
        $this->user = auth()->user()->load([
            'employee.position.department',
            'employee.manager.user'
        ]);
    }
};
?>

<div class="p-6 max-w-5xl mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">My Profile</h2>

        <a href="{{ route('profile.edit') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
           Edit Profile
        </a>
    </div>

    <!-- Profile Card -->
    <div class="bg-white shadow rounded-xl p-6 mb-6 flex items-center gap-6">

        <!-- Avatar -->
        <img
            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=100"
            class="w-24 h-24 rounded-full border"
        />

        <!-- Basic Info -->
        <div>
            <h3 class="text-xl font-semibold">{{ $user->name }}</h3>
            <p class="text-gray-500">{{ $user->email }}</p>

            @if($user->employee)
                <p class="mt-2 text-sm text-gray-600">
                    {{ $user->employee->position->name ?? '-' }}
                    •
                    {{ $user->employee->position->department->name ?? '-' }}
                </p>
            @endif
        </div>

    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Account Info -->
        <div class="bg-white shadow rounded-xl p-5">
            <h3 class="font-semibold mb-4 border-b pb-2">
                Account Information
            </h3>

            <div class="space-y-2 text-sm">
                <p><span class="font-medium">Name:</span> {{ $user->name }}</p>
                <p><span class="font-medium">Email:</span> {{ $user->email }}</p>
            </div>
        </div>

        <!-- Employee Info -->
        <div class="bg-white shadow rounded-xl p-5">
            <h3 class="font-semibold mb-4 border-b pb-2">
                Employee Information
            </h3>

            @if($user->employee)

                <div class="space-y-2 text-sm">

                    <p>
                        <span class="font-medium">Department:</span>
                        {{ $user->employee->position->department->name ?? '-' }}
                    </p>

                    <p>
                        <span class="font-medium">Position:</span>
                        {{ $user->employee->position->name ?? '-' }}
                    </p>

                    <p>
                        <span class="font-medium">Manager:</span>
                        {{ $user->employee->manager->user->name ?? '-' }}
                    </p>

                    <p>
                        <span class="font-medium">Salary:</span>
                        {{ $user->employee->salary
                            ? number_format($user->employee->salary, 2)
                            : '-' }}
                    </p>

                    <p>
                        <span class="font-medium">Base Salary:</span>
                        {{ $user->employee->position?->base_salary
                            ? number_format($user->employee->position->base_salary, 2)
                            : '-' }}
                    </p>

                    <p>
                        <span class="font-medium">Hire Date:</span>
                        {{ $user->employee->hire_date
                            ? \Carbon\Carbon::parse($user->employee->hire_date)->format('F d, Y')
                            : '-' }}
                    </p>

                </div>

            @else
                <p class="text-gray-500 text-sm">
                    No employee record found.
                </p>
            @endif

        </div>

    </div>

</div>
