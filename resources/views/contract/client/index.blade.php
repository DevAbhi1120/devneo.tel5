@extends('layouts.contract.master.master',['layout'=>'client'])
@section('title', 'NEO - Manage Clients')
@section('content')
<!-- Main content -->
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Manage Clients</h3>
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
  @include('contract.flash_message.message')
@endsection