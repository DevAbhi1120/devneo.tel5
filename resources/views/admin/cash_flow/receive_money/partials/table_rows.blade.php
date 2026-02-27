@forelse ($records as $money)

@php
    $jobCode  = $money->getCategoryData->pluck('code_name')->implode(',');
    $costCode = $money->getCategoryData->pluck('job_code')->implode(',');
@endphp

<tr>
    <td>{{ \Carbon\Carbon::parse($money->transaction_date)->format('d-m-Y') }}</td>
    <td>{{ $money->from }}</td>
    <td>{{ $money->detail }}</td>
    <td>${{ number_format((float)$money->value, 2) }}</td>
    <td>${{ number_format((float)$money->value_ex_gst, 2) }}</td>
    <td>{{ $jobCode }}</td>
    <td>{{ $costCode }}</td>
    <td>{{ $money->notes }}</td>
    <td>
        <a href="{{ route('admin.receive.money.edit',$money->id) }}">
            <i class="fa-solid fa-pencil"></i>
        </a>
        <a href="{{ route('admin.receive.money.view',$money->id) }}">
            <i class="fa-solid fa-eye"></i>
        </a>
    </td>
</tr>

@empty
<tr>
    <td colspan="9" class="text-center text-muted">
        No records found
    </td>
</tr>
@endforelse
