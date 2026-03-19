<?php
use Livewire\Component;
use App\Models\Attendance;
use App\Models\Leave;

new class extends Component
{
    public $attendances;

    public function mount()
    {
        $employee = auth()->user()->employee;

        // Load all attendance for this employee with leaves
        $this->attendances = Attendance::where('employee_id', $employee->id)
            ->with(['employee.leaves' => fn($q) => $q->whereBetween('start_date', [now()->subMonth(), now()])])
            ->orderByDesc('date')
            ->get()
            ->map(function($attendance) use ($employee) {
                // Check if the employee has a leave covering this date
                $leave = Leave::where('employee_id', $employee->id)
                    ->where('start_date', '<=', $attendance->date)
                    ->where('end_date', '>=', $attendance->date)
                    ->first();

                $status = 'Present';

                if ($leave) {
                    $status = ucfirst($leave->type); // Sick, Vacation
                } elseif (!$attendance->time_in) {
                    $status = 'Absent';
                } elseif (strtotime($attendance->time_in) > strtotime('07:00:00')) {
                    $status = 'Late';
                } elseif ($attendance->time_out && strtotime($attendance->time_out) < strtotime('16:00:00')) {
                    $status = 'Undertime';
                }

                $attendance->status = $status;

                return $attendance;
            });
    }


};


?>

<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">My Attendance</h2>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Date</th>
                <th class="p-2 border">Time In</th>
                <th class="p-2 border">Time Out</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
                <tr>
                    <td class="p-2 border">{{ $attendance->date }}</td>
                    <td class="p-2 border">{{ $attendance->time_in ?? '-' }}</td>
                    <td class="p-2 border">{{ $attendance->time_out ?? '-' }}</td>
                    <td class="p-2 border">
                        <span class="
                            @if($attendance->status === 'Present') text-green-600
                            @elseif($attendance->status === 'Absent') text-red-600
                            @elseif($attendance->status === 'Late') text-yellow-600
                            @elseif($attendance->status === 'Undertime') text-orange-600
                            @else text-blue-600
                            @endif
                        ">
                            {{ $attendance->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


