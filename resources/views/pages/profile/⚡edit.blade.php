<?php

use Livewire\Component;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

new class extends Component
{
    public $user;

    // 👤 User fields
    public $name;
    public $email;

    // 🧑‍💼 Employee fields
    public $hire_date;

    // 🔐 Password fields
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        $this->user = Auth::user()->load('employee');

        $this->name = $this->user->name;
        $this->email = $this->user->email;

        if ($this->user->employee) {
            $this->hire_date = $this->user->employee->hire_date;
        }
    }

    // ✅ UPDATE PROFILE
    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'hire_date' => 'nullable|date',
        ]);

        // Update user
        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        // Update or create employee
        if ($this->user->employee) {
            $this->user->employee->update([
                'hire_date' => $this->hire_date,
            ]);
        } else {
            Employee::create([
                'user_id' => $this->user->id,
                'employee_number' => 'EN' . rand(100000, 999999),
                'hire_date' => $this->hire_date,
            ]);
        }

        session()->flash('success', 'Profile updated successfully!');
    }

    // 🔐 CHANGE PASSWORD
    public function changePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($this->current_password, $this->user->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        $this->user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset([
            'current_password',
            'new_password',
            'new_password_confirmation',
        ]);

        session()->flash('password_success', 'Password changed successfully!');
    }
};
?>

<div class="p-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Edit Profile</h2>

        <a href="{{ route('profile.index') }}"
           class="text-gray-600 hover:underline">
            ← Back
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session()->has('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- PROFILE FORM -->
    <div class="bg-white shadow rounded-xl p-6">

        <form wire:submit.prevent="updateProfile" class="space-y-6">

            <!-- ACCOUNT INFO -->
            <div>
                <h3 class="font-semibold mb-3 border-b pb-2">
                    Account Information
                </h3>

                <div class="grid md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm">Name</label>
                        <input type="text"
                               wire:model="name"
                               class="w-full border rounded px-3 py-2 mt-1">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="text-sm">Email</label>
                        <input type="email"
                               wire:model="email"
                               class="w-full border rounded px-3 py-2 mt-1">
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <!-- EMPLOYEE INFO -->
            <div>
                <h3 class="font-semibold mb-3 border-b pb-2">
                    Employee Information
                </h3>

                <div class="grid md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm">Hire Date</label>
                        <input type="date"
                               wire:model="hire_date"
                               class="w-full border rounded px-3 py-2 mt-1">
                        @error('hire_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <!-- ACTION -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Save Changes
                </button>
            </div>

        </form>

    </div>

    <!-- PASSWORD SUCCESS -->
    @if(session()->has('password_success'))
        <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('password_success') }}
        </div>
    @endif

    <!-- CHANGE PASSWORD -->
    <div class="bg-white shadow rounded-xl p-6 mt-6">

        <h3 class="font-semibold mb-4 border-b pb-2">
            Change Password
        </h3>

        <form wire:submit.prevent="changePassword" class="space-y-4">

            <div>
                <label class="text-sm">Current Password</label>
                <input type="password"
                       wire:model="current_password"
                       class="w-full border rounded px-3 py-2 mt-1">
                @error('current_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-sm">New Password</label>
                <input type="password"
                       wire:model="new_password"
                       class="w-full border rounded px-3 py-2 mt-1">
                @error('new_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-sm">Confirm New Password</label>
                <input type="password"
                       wire:model="new_password_confirmation"
                       class="w-full border rounded px-3 py-2 mt-1">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700">
                    Update Password
                </button>
            </div>

        </form>

    </div>

</div>
