<?php

use Livewire\Component;
use App\Models\Department;

new class extends Component
{
    public $departmentId;
    public $name;
    public $description;

    public function mount($id)
    {
        $department = Department::findOrFail($id);

        $this->departmentId = $department->id;
        $this->name = $department->name;
        $this->description = $department->description;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|unique:departments,name,'.$this->departmentId,
            'description' => 'nullable'
        ]);

        Department::findOrFail($this->departmentId)
            ->update([
                'name' => $this->name,
                'description' => $this->description
            ]);

        return redirect()->route('department')
            ->with('success','Department updated');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Edit Department</h2>

    <form wire:submit.prevent="update">

        <div class="mb-4">
            <label class="block mb-1">Name</label>

            <input type="text"
                   wire:model="name"
                   class="w-full border p-2 rounded">

            @error('name')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>

            <textarea wire:model="description"
                      class="w-full border p-2 rounded"></textarea>
        </div>

        <button
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>
