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
    public $name;
    public $email;
    public $password;
    public $role;

    public $department_id;
    public $position_id;
    public $manager_id;

    public $salary;
    public $hire_date;

    public $roles = [];
    public $departments = [];
    public $positions = [];
    public $managers = [];

    public function mount()
    {
        $this->departments = Department::all();
        $this->roles = Role::all();
    }

    // 🔥 When department changes → load positions
    public function updatedDepartmentId($value)
    {
        $this->positions = Position::where('department_id', $value)->get();
        $this->position_id = null; // reset position

        // Filter managers based on department
        $this->managers = Employee::with('user')
            ->whereHas('position',function($query) use($value){
                $query->where('department_id',$value);
            })
            ->get();
        // reset selected manager
        $this->manager_id=null;
    }

    // 🔥 Auto-fill salary from position
    public function updatedPositionId($value)
    {
        $position = Position::find($value);

        if ($position) {
            $this->salary = $position->base_salary;
        }
    }

    public function save()
    {
        $this->validate([
            'name'        => 'required',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6',
            'position_id' => 'required',
            'role'        => 'required'
        ]);

        DB::transaction(function () {

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password)
            ]);

            // 🔥 ASSIGN ROLE HERE
            $user->assignRole($this->role);

            Employee::create([
                'user_id' => $user->id,
                'position_id' => $this->position_id,
                'manager_id' => $this->manager_id,
                'employee_number' => 'EN' . rand(100000, 999999),
                'salary' => $this->salary,
                'hire_date' => $this->hire_date
            ]);
        });

        return redirect('/employee');
    }

};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Create Employee</h2>

    <form wire:submit.prevent="save">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" wire:model="name"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" wire:model="email"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" wire:model="password"
                class="w-full border p-2 rounded">
        </div>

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

        <div class="mb-3">
            <label>Salary</label>

            <input type="number"
                wire:model="salary"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Hire Date</label>

            <input type="date"
                wire:model="hire_date"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>
