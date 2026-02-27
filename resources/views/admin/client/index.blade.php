@extends('layouts.admin.master.master',['layout'=>'client'])
@section('title', 'NEO - Manage Clients')
@section('content')
<!-- Main content -->
<div class="content-header view client">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
      <h3 class="page-title text-uppercase mb-0">Manage Clients</h3>
    </div>
    
    <div class="d-flex align-items-center gap-2">
      <div>
        <a href="{{ route('admin.client.create') }}" class="btn btn-primary text-uppercase">
          <i class="fa-solid fa-plus"></i> Add New Client
        </a>
      </div>

      <div>
        <a class="btn btn-primary" href="{{ route('admin.client.export') }}" alt="Checklist Export"><i class="fa fa-file-excel"></i> Export Data</a>
      </div>
    </div>
  </div>
</div>
<section class="content client list">
  <div class="row">

    <div class="col-12">
      <div class="box">

        <div class="box-body">
            

          <div class="table-responsive mt-3">
          <!--   <div class="row mb-3">
              <div class="col-md-2 ms-auto">
                <input type="text" id="client_search" class="form-control" placeholder="Search">
              </div>
            </div> -->
            <table id="client_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Client</th>
                  <th>ABN</th>
                  <th>Phone</th>
                  <th>Rep. Name</th>
                  <th>Rep. Email</th>                 
                  {{-- <th>Account Email</th>                  --}}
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
                        <td>
                          <select class="form-select status-dropdown"
                                  data-action="{{ route('admin.client.status.update', [$client->id]) }}">
                            <option value="1" {{ $client->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $client->status == 0 ? 'selected' : '' }}>Deactive</option>
                            <!-- <option value="2" {{ $client->status == 2 ? 'selected' : '' }}>Blocked</option> -->
                          </select>
                        </td>                    
                        <!-- <td>
                          <input class="active status" disabled type="checkbox" data-toggle="switchbutton" data-status="{{ $client->status === 0 ? 1 : 0 }}" @if($client->status == 1) checked @endif data-action="{{ route('admin.client.status.update',[$client->id]) }}" data-onlabel="Active" data-offlabel="Inactive" data-onstyle="success" data-offstyle="danger">
                        </td> -->
                        <td class="action">
                            <a href="{{ route('admin.client.edit',[$client->id]) }}" data-placement="top" title="Edit Client" >
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="{{ route('admin.client.view',[$client->id]) }}" data-placement="top" title="View Client">
                                <i class="fa fa-eye"></i>
                            </a>
                            <!-- @if($client->project->count() ==0)
                              <a href="{{ route('admin.client.delete',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Client">
                                  <i class="fa fa-trash"></i>
                              </a>
                            @endif -->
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
  @include('admin.flash_message.message')
@endsection
