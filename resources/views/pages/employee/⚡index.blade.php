<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Employee;
use App\Models\Department;

new class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // 🔍 Filters
    public $search = '';
    public $department = '';

    // 🔃 Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // 🏢 Departments
    public $departments = [];

    public function mount()
    {
        $this->departments = Department::all();
    }

    // 🔄 Reset page when filtering
    public function updatedSearch() { $this->resetPage(); }
    public function updatedDepartment() { $this->resetPage(); }

    // 🔃 Sorting
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    // 📄 Computed employees (VERY IMPORTANT)
    public function getEmployeesProperty()
    {
        $query = Employee::with(['user','position.department','manager.user']);

        // 🔍 Search
        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        // 🏢 Department filter
        if ($this->department) {
            $query->whereHas('position.department', function ($q) {
                $q->where('id', $this->department);
            });
        }

        // 🔃 Sorting
        if ($this->sortField === 'name') {
            $query->join('users', 'employees.user_id', '=', 'users.id')
                  ->orderBy('users.name', $this->sortDirection)
                  ->select('employees.*');
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        return $query->paginate(10);
    }
};
?>

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Employees</h2>

        @role(['Admin','Manager'])
        <a href="{{ route('employee.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
           Create Employee
        </a>
        @endrole
    </div>

    <!-- FILTERS -->
    <div class="flex flex-col md:flex-row gap-3 mb-4">

        <!-- 🔍 Search -->
        <input type="text"
               wire:model.live="search"
               placeholder="Search name or email..."
               class="border rounded px-3 py-2 w-full md:w-1/3">

        <!-- 🏢 Department -->
        <select wire:model.live="department"
                class="border rounded px-3 py-2 w-full md:w-1/4">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>

    </div>

    <!-- TABLE -->
    <table class="w-full border">

        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">ID</th>

                <th class="border p-2 cursor-pointer"
                    wire:click="sortBy('name')">
                    Name
                    @if($sortField === 'name')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <th class="border p-2">Department</th>
                <th class="border p-2">Manager</th>
                <th class="border p-2">Position</th>

                <th class="border p-2 cursor-pointer"
                    wire:click="sortBy('created_at')">
                    Date
                    @if($sortField === 'created_at')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <th class="border p-2">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($this->employees as $employee)
            <tr>
                <td class="border p-2">{{ $employee->id }}</td>

                <td class="border p-2">
                    {{ $employee->user->name }}
                </td>

                <td class="border p-2">
                    {{ $employee->position?->department?->name ?? '-' }}
                </td>

                <td class="border p-2">
                    {{ $employee->manager?->user?->name ?? '-' }}
                </td>

                <td class="border p-2">
                    {{ $employee->position?->name ?? '-' }}
                </td>

                <td class="border p-2">
                    {{ $employee->created_at->format('Y-m-d') }}
                </td>

                <td class="border p-2">
                    <a href="{{ route('employee.edit',$employee->id) }}"
                       class="text-blue-600">
                       Edit
                    </a>

                    @can('employee.delete')
                    |
                    <button wire:click="delete({{ $employee->id }})"
                            class="text-red-600">
                        Delete
                    </button>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center p-4 text-gray-500">
                    No employees found.
                </td>
            </tr>
        @endforelse

        </tbody>

    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $this->employees->links() }}
    </div>

</div>
