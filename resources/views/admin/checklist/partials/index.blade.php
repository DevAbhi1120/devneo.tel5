@if($checklists->count())
    @foreach ($checklists as $client)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $client->user->first_name ?? '' }}</td>
            <td>{{ $client->last_name }}</td>
            <td>{{ \Carbon\Carbon::parse($client->emp_date)->format('Y-m-d') }}</td>
            <td>{{ $client->completed_by_first_name }}</td>
            <td>{{ $client->completed_by_last_name }}</td>
            <td>{{ \Carbon\Carbon::parse($client->completed_by_date)->format('Y-m-d') }}</td>
            <td class="action">
                <a href="{{ route('admin.checklist.edit',[$client->id]) }}" title="Edit Checklist"><i class="fa fa-pencil"></i></a>
                <a href="{{ route('admin.checklist.view',[$client->id]) }}" title="View Checklist"><i class="fa fa-eye"></i></a>
            </td>
        </tr>
    @endforeach
@else
    <tr><td colspan="8">No Client Found!</td></tr>
@endif