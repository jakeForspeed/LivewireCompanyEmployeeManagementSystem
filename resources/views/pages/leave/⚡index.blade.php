<?php

use Livewire\Component;
use App\Models\Leave;

new class extends Component
{
    public $leaves;

    public function mount()
    {
        $employee = auth()->user()->employee;

        $this->leaves = Leave::where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();
    }

};

?>
<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">My Leave Requests</h2>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Start Date</th>
                <th class="p-2 border">End Date</th>
                <th class="p-2 border">Reason</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
                <tr>
                    <td class="p-2 border">{{ $leave->type }}</td>
                    <td class="p-2 border">{{ $leave->start_date }}</td>
                    <td class="p-2 border">{{ $leave->end_date }}</td>
                    <td class="p-2 border">{{ $leave->reason ?? '-' }}</td>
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
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
