@if($clients->count() > 0)
  @foreach ($clients as $client)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ Str::title($client->client_name) }}</td>
      <td>{{ $client->client_abn }}</td>
      <td>{{ $client->client_phone }}</td>
      <td>{{ Str::title($client->client_representative) }}</td>
      <td>{{ $client->client_rep_email }}</td>
      <td>
        <input class="active status" disabled type="checkbox" data-toggle="switchbutton" data-status="{{ $client->status === 0 ? 1 : 0 }}" @if($client->status == 1) checked @endif data-action="{{ route('admin.client.status.update',[$client->id]) }}" data-onlabel="Inative" data-offlabel="Deactive" data-onstyle="success" data-offstyle="danger">
      </td>
      <td class="action">
        <a href="{{ route('admin.client.edit',[$client->id]) }}" title="Edit Client"><i class="fa fa-pencil"></i></a>
        <a href="{{ route('admin.client.view',[$client->id]) }}" title="View Client"><i class="fa fa-eye"></i></a>
      </td>
    </tr>
  @endforeach
@else
  <tr><td colspan="8">No Client Found!</td></tr>
@endif