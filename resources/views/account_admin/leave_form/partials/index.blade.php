@if($leaves)
    @foreach ($leaves as $leave)
        @php
            $status  = (($leave->status == 0) ? "Pending" :(($leave->status == 1) ? "Approved" :(($leave->status == 2) ? "Reject" :(($leave->status == 3) ? "Pending to manager" : ""))));
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $leave->leave_type == 1 ? 'Annual' : 'Sick' }}</td>
            <td>{{ Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y') }}</td>
            <td>{{ Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') }}</td>
            <td>{{ $leave->no_of_days }}</td>
            <td>{{ App\Http\Traits\LeaveTrait::getMangerName($leave->assigned_to) }}</td>
            <td>
            @if($leave->certificates->count() > 0)
                <a href="javascript:void(0)" data-leaveId="{{ $leave->id }}" data-assignedTo={{ $leave->assigned_to }}  data-action="{{ route('account.admin.leave.user.certificates',[$leave->id]) }}" class="view_certificate">Certificate Attached</a>
            @else 
                {!! Str::limit($leave->message, 50) !!} 
            @endif
            </td>
            <td class="{{ Str::slug($status) }}"><span class="status">{{ $status }} </span></td>
            <td>
            <a href="{{ route('account.admin.leave.user.action',[$leave->id])}}" class="action-tooltip {{ ($leave->status == 0) ? "d-block" : (($leave->status == 3)  ? "d-block" : "d-none") }}" data-toggle="tooltip" data-placement="top" title="Leave Action"><i class="fa-solid fa-list-check"></i></a>
            <a href="{{ route('account.admin.leave.user.show',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave View"><i class="fa fa-eye"></i></a>
            </td>
        </tr>
    @endforeach
@else
    <tr>
    <td colspan="9" class="text-center">No Leave Found!</td>
    </tr>
@endif