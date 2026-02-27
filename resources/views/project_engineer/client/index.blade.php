@extends('layouts.project_engineer.master.master',['layout'=>'client'])
@section('title', 'NEO - Manage Clients')
@section('content')
<!-- Main content -->
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Manage Clients</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('project.engineer.client.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i>Add New Client</a>
    </div>
  </div>
</div>
<section class="content client list">
  <div class="row">

    <div class="col-12">
      <div class="box">
       
        <div class="box-body">
         
          
          <div class="table-responsive mt-3">
            <table id="client_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Client</th>
                  <th>ABN</th>
                  <th>Phone</th>
                  <th>Rep Name</th>
                  <th>Rep Email</th>
                  <th>Account Email</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
               @if($clients)
                 @foreach ($clients as $client)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ Str::title($client->client_name) }}</td>
                        <td>{{ $client->client_abn }}</td>
                        <td>{{ $client->client_phone }}</td>
                        <td>{{ Str::title($client->client_representative) }}</td>
                        <td>{{ $client->client_rep_email }}</td>
                        <td>{{ $client->client_account_email }}</td>
                        <td>
                          <input class="active status" disabled type="checkbox" data-toggle="switchbutton" data-status="{{ $client->status === 0 ? 1 : 0 }}" @if($client->status == 1) checked @endif data-action="{{ route('project.engineer.client.status.update',[$client->id]) }}" data-onlabel="Active" data-offlabel="Deactive" data-onstyle="success" data-offstyle="danger">
                        </td>
                        <td class="action">
                            <a href="{{ route('project.engineer.client.edit',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Client" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('project.engineer.client.view',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Client"><i class="fa fa-eye"></i></a>
                            @if($client->project->count() ==0)
                              <a href="{{ route('project.engineer.client.delete',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Client" onclick="confirm('Are you sure delete this client?')"><i class="fa fa-trash"></i></a>
                            @endif
                        </td>
                       
                     </tr>
                 @endforeach
                 @else
                 <tr> <td colspan="9">No Client Found!</td></tr>
               @endif
             
            </table>

            @if($clients->count() > 0)
              {!! $clients->withQueryString()->links('pagination::bootstrap-5') !!}
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('project_engineer.flash_message.message')
@endsection