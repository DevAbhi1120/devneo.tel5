@extends('layouts.construction_manager.master.master',['layout'=>'client'])
@section('title', 'NEO - Manage Clients')
@section('content')
<!-- Main content -->
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Manage Clients</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('construction.manager.client.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i>Add New Client</a>
      <a class="btn btn-primary" href="{{ route('construction.manager.client.export') }}" alt="Checklist Export"><i class="fa fa-file-excel"></i> Export Data</a>
    </div>
  </div>
</div>
<section class="content client list">
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="statusToast" 
        class="toast align-items-center text-bg-success border-0" 
        role="alert" 
        data-bs-delay="2000"   
        data-bs-autohide="true">
      <div class="d-flex">
        <div class="toast-body">
          Status updated successfully!
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="row mb-3">
            <div class="col-12 d-flex justify-content-end">
              <div class="col-3">
                <input type="text" id="clientSearch" class="form-control" placeholder="Search Client...">
              </div>
            </div>
          </div>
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
                        <!-- <td>
                          <input class="active status" disabled type="checkbox" data-toggle="switchbutton" data-status="{{ $client->status === 0 ? 1 : 0 }}" @if($client->status == 1) checked @endif data-action="{{ route('construction.manager.client.status.update',[$client->id]) }}" data-onlabel="Active" data-offlabel="Deactive" data-onstyle="success" data-offstyle="danger">
                        </td> -->
                        <td>
                          <select class="form-select status-dropdown"
                                  data-action="{{ route('construction.manager.client.status.update', [$client->id]) }}">
                            <option value="1" {{ $client->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $client->status == 0 ? 'selected' : '' }}>Deactive</option>
                            <option value="2" {{ $client->status == 2 ? 'selected' : '' }}>Blocked</option>
                          </select>
                        </td>
                        <td class="action">
                            <a href="{{ route('construction.manager.client.edit',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Client" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('construction.manager.client.view',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Client"><i class="fa fa-eye"></i></a>
                            @if($client->project->count() ==0)
                              <a href="{{ route('construction.manager.client.delete',[$client->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Client" onclick="confirm('Are you sure delete this client?')"><i class="fa fa-trash"></i></a>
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
  </div>
</section>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("clientSearch");
    const table = document.getElementById("client_list_table");
    const rows = table.getElementsByTagName("tr");
    searchInput.addEventListener("keyup", function() {
        let filter = searchInput.value.toLowerCase();
        for (let i = 1; i < rows.length; i++) {  // skip header row
            let cells = rows[i].getElementsByTagName("td");
            let match = false;
            for (let j = 0; j < cells.length; j++) {
                if (cells[j]) {
                    let textValue = cells[j].textContent || cells[j].innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        match = true;
                        break;
                    }
                }
            }
            rows[i].style.display = match ? "" : "none";
        }
    });
});

document.querySelectorAll(".status-dropdown").forEach(function(select) {
    select.addEventListener("change", function() {
        let url = this.dataset.action;
        let value = this.value;

        fetch(url, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ status: value })
        }).then(res => res.json())
          .then(data => {
            let toastEl = document.getElementById('statusToast');
            let body = toastEl.querySelector('.toast-body');

            if (value == 1) {
                toastEl.className = "toast align-items-center text-bg-success border-0";
                body.innerText = "Client Activated!";
            } else if (value == 0) {
                toastEl.className = "toast align-items-center text-bg-danger border-0";
                body.innerText = "Client Deactivated!";
            } else if (value == 2) {
                toastEl.className = "toast align-items-center text-bg-warning border-0";
                body.innerText = "Client Blocked!";
            }

            let toast = new bootstrap.Toast(toastEl);
            toast.show(); // Ye 2 sec baad automatically hide ho jayega
        });
    });
});

</script>

@endsection
@section('flash')
  @include('construction_manager.flash_message.message')
@endsection