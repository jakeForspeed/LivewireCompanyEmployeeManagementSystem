<?php

use Livewire\Component;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Models\Position;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

new class extends Component
{
    public $employee;

    public $name;
    public $email;
    public $password;

    public $department_id;
    public $position_id;
    public $manager_id;

    public $salary;
    public $hire_date;

    public $role;

    public $departments = [];
    public $positions = [];
    public $managers = [];
    public $roles = [];

    public function mount($id)
    {
        // abort_unless(auth()->user()->hasRole('Admin'), 403);

        $this->employee = Employee::with('user', 'position.department')->findOrFail($id);

        // User info
        $this->name = $this->employee->user->name;
        $this->email = $this->employee->user->email;

        // Employee info
        $this->position_id = $this->employee->position_id;
        $this->department_id = $this->employee->position->department->id ?? null;
        $this->manager_id = $this->employee->manager_id;
        $this->salary = $this->employee->salary;
        $this->hire_date = $this->employee->hire_date;

        // Role
        $this->role = $this->employee->user->getRoleNames()->first();

        // Load dropdowns
        $this->departments = Department::all();
        $this->roles = Role::all();

        // Load dependent data
        $this->loadPositions();
        $this->loadManagers();
    }

    public function loadPositions()
    {
        $this->positions = Position::where('department_id', $this->department_id)->get();
    }

    public function loadManagers()
    {
        $this->managers = Employee::with('user')
            ->whereHas('position', function ($query) {
                $query->where('department_id', $this->department_id);
            })
            ->where('id', '!=', $this->employee->id) // prevent self as manager
            ->get();
    }

    public function updatedDepartmentId()
    {
        $this->loadPositions();
        $this->position_id = null;

        $this->loadManagers();
        $this->manager_id = null;
    }

    public function updatedPositionId($value)
    {
        $position = Position::find($value);

        if ($position) {
            $this->salary = $position->base_salary;
        }
    }

    public function update()
    {
        $this->validate([
            'name'        => 'required',
            'email'       => 'required|email|unique:users,email,' . $this->employee->user->id,
            'position_id' => 'required',
            'role'        => 'required'
        ]);

        DB::transaction(function () {

            // Update User
            $user = $this->employee->user;

            $user->update([
                'name'  => $this->name,
                'email' => $this->email,
            ]);

            // Optional password update
            if ($this->password) {
                $user->update([
                    'password' => Hash::make($this->password)
                ]);
            }

            // 🔥 Update Role (IMPORTANT)
            $user->syncRoles([$this->role]);

            // Update Employee
            $this->employee->update([
                'position_id' => $this->position_id,
                'manager_id'  => $this->manager_id ?: null,
                'salary'      => $this->salary,
                'hire_date'   => $this->hire_date
            ]);

        });

        return redirect('/employee');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Edit Employee</h2>

    <form wire:submit.prevent="update">

        <!-- Name -->
        <div class="mb-3">
            <label>Name</label>
            <input type="text" wire:model="name"
                class="w-full border p-2 rounded">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" wire:model="email"
                class="w-full border p-2 rounded">
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password (leave blank if unchanged)</label>
            <input type="password" wire:model="password"
                class="w-full border p-2 rounded">
        </div>

        <!-- Role -->
        <div class="mb-3">
            <label>Role</label>
            <select wire:model="role"
                class="w-full border p-2 rounded">
                <option value="">Select Role</option>
                @foreach($roles as $roleItem)
                    <option value="{{ $roleItem->name }}">
                        {{ $roleItem->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Department -->
        <div class="mb-3">
            <label>Department</label>
            <select wire:model.live="department_id"
                class="w-full border p-2 rounded">

                <option value="">Select Department</option>

                @foreach($departments as $department)
                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Manager -->
        <div class="mb-3">
            <label>Manager</label>
            <select wire:model="manager_id"
                class="w-full border p-2 rounded">

                <option value="">No Manager</option>

                @foreach($managers as $manager)
                    <option value="{{ $manager->id }}">
                        {{ $manager->user->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Position -->
        <div class="mb-3">
            <label>Position</label>
            <select wire:model.live="position_id"
                class="w-full border p-2 rounded">

                <option value="">Select Position</option>

                @foreach($positions as $position)
                    <option value="{{ $position->id }}">
                        {{ $position->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Salary -->
        <div class="mb-3">
            <label>Salary</label>
            <input type="number"
                wire:model="salary"
                class="w-full border p-2 rounded">
        </div>

        <!-- Hire Date -->
        <div class="mb-3">
            <label>Hire Date</label>
            <input type="date"
                wire:model="hire_date"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>
