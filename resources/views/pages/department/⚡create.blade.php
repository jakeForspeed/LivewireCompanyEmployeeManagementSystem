<?php

use Livewire\Component;
use App\Models\Department;

new class extends Component
{
    public string $name;
    public string $description;

    public function save()
    {
        $this->validate([
            'name' => 'required'
        ]);

        Department::create([
            'name' => $this->name,
            'description' => $this->description
        ]);

        return redirect('/department');

    }

};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Create Department</h2>

    <form wire:submit.prevent="save">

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

            <textarea wire:model="description" class="w-full border p-2 rounded"></textarea>

        </div>

        <button
            class="bg-green-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>

