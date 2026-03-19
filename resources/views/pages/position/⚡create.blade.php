<?php

use Livewire\Component;
use App\Models\Department;
use App\Models\Position;

new class extends Component
{
    public $department_id;
    public $name;
    public $base_salary;

    public $departments = [];

    public function mount()
    {
        $this->departments = Department::all();
    }

    public function save()
    {
        $this->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|unique:positions,name,NULL,id,department_id,' . $this->department_id,
            'base_salary' => 'nullable|numeric'
        ]);

        Position::create([
            'department_id' => $this->department_id,
            'name' => $this->name,
            'base_salary' => $this->base_salary
        ]);

        return redirect('/position');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Create Position</h2>

    <form wire:submit.prevent="save">

        <div class="mb-3">
            <label>Department</label>

            <select wire:model="department_id"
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
            <label>Position Name</label>

            <input type="text"
                wire:model="name"
                step="0.01"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Base Salary</label>

            <input type="number"
                wire:model="base_salary"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>
