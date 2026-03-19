<?php

use Livewire\Component;
use App\Models\Department;

new class extends Component
{
    public $departments = null;

    public function mount()
    {
        $this->departments = Department::all();
    }

    public function delete($id)
    {
        Department::findOrFail($id)->delete();
    }

};
?>

<div>


    <div class="p-6">

    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Departments</h2>


        @role('Admin')
        <a href="{{ route('department.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
           Create Department
        </a>
        @endrole

    </div>

    <table class="w-full border">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Description</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($departments as $department)

            <tr>
                <td class="p-2 border">{{ $department->id }}</td>

                <td class="p-2 border">{{ $department->name }}</td>

                <td class="p-2 border">
                    {{ $department->description }}
                </td>

                @can('departments.edit')
                <td class="p-2 border space-x-2">

                    <a href="{{ route('department.edit',$department->id) }}"
                       class="text-blue-600">
                       Edit
                    </a>
                    @can('departments.delete')
                    |
                    <button
                        wire:click="delete({{ $department->id }})"
                        class="text-red-600">
                        Delete
                    </button>
                    @endcan
                </td>
                @endcan
            </tr>

        @endforeach

        </tbody>

    </table>

</div>



</div>
