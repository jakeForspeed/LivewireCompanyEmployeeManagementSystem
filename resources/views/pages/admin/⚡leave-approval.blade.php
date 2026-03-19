<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Leave;

new class extends Component
{
    use WithPagination;

    public function approve($id)
    {
        Leave::findOrFail($id)->update(['status' => 'approved']);
    }

    public function reject($id)
    {
        Leave::findOrFail($id)->update(['status' => 'rejected']);
    }

    public function getLeavesProperty()
    {
        return Leave::with('employee.user')
            ->latest()
            ->paginate(10);
    }
};
?>

<div class="p-6">

    <h2 class="text-xl font-bold mb-4">Leave Requests</h2>

    <table class="w-full border">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Employee</th>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Dates</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($this->leaves as $leave)
            <tr>
                <td class="p-2 border">
                    {{ $leave->employee->user->name }}
                </td>

                <td class="p-2 border">{{ $leave->type }}</td>

                <td class="p-2 border">
                    {{ $leave->start_date }} → {{ $leave->end_date }}
                </td>

                <td class="p-2 border">
                    <span class="
                        @if($leave->status === 'approved') text-green-600
                        @elseif($leave->status === 'rejected') text-red-600
                        @else text-yellow-600
                        @endif
                    ">
                        {{ ucfirst($leave->status) }}
                    </span>
                </td>

                <td class="p-2 border">

                    @if($leave->status === 'pending')

                        <button wire:click="approve({{ $leave->id }})"
                            class="bg-green-600 text-white px-2 py-1 rounded">
                            Approve
                        </button>

                        <button wire:click="reject({{ $leave->id }})"
                            class="bg-red-600 text-white px-2 py-1 rounded">
                            Reject
                        </button>

                    @endif

                </td>
            </tr>
        @endforeach

        </tbody>

    </table>

    <div class="mt-4">
        {{ $this->leaves->links() }}
    </div>

</div>
