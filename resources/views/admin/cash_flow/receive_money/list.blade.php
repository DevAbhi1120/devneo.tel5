@extends('layouts.admin.master.master',['layout'=>'receive_money'])
@section('title', 'Cashflow Register - Receive Money')
@section('content')

<style>
    #receive_money_register  tr th {
        text-transform: uppercase;
    }
</style>
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Receive Money</h3>
    </div>
  </div>
</div>
<section class="content project list" id="clearForm">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               @include('admin.cash_flow.my_project_register_nav',['nav'=>'receive_money'])
            </div>
            <div class="row mb-4 filter_box">
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
                        {{-- <span class="input-group-text">to</span> --}}
                        <input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_code"><strong>Code:</strong></label>
                    <select class="form-control" id="filter_code">
                        <option value="">All</option>
                        @foreach ($allCodesCategories as $code)
                            <option value="{{ $code->code_name }}">{{ $code->code_name }}</option>
                        @endforeach
                    </select>
                </div>
				<div class="col-md-3">
                </div>
                <div class="col-md-4 export_csv_button">
					<a href="{{ route('admin.receive.money.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Receive Money </a>
                    <button type="button" class="btn btn-primary" id="export_csv_button">Export Data</button>
					<button type="button" class="btn btn-primary" id="clearButton">Clear</button>
                </div>
            </div>
			<div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="receive_money_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
            <div class="row">
                <table class="table table-striped table-bordered" id="receive_money_register" data-count="" data-action="" >
                  <thead>
                        <tr>
							<th>Transaction Date</th>
                           	{{-- <th>Supplier</th> --}}
                           	<th>From</th>
                           	<th>Details</th>
                           	<th>Value (INC. GST)</th>
                           	<th>Value (EXC. GST)</th>
							<th>Coded To</th>
							<th>Cost Code</th>
							<th>Notes</th>
                           	<th>Action</th>
                        </tr>
                     </thead>
<tbody id="receive_money_body">

@php
    $total_value_inc_gst = 0;
    $total_value_exc_gst = 0;
    $total_amount = 0;
@endphp

@foreach ($receiveMoneyList as $money)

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

@endforeach

</tbody>
                       <tfoot>
  <tr>
    <th colspan="3" class="text-end">Total</th>
    <th>$INC</th>
    <th>$EXC</th>
    <th colspan="2"></th>
    <th>$AMOUNT</th>
    <th></th>
  </tr>
</tfoot>

                  </table>
              	</div>
        	</div>
      	</div>
    </div>
  </div>
</section>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('receive_money_search_input');
    const tableRows = document.querySelectorAll('#receive_money_register tbody tr');

    input.addEventListener('keyup', function () {
      const value = input.value.toLowerCase();

      tableRows.forEach(function (row) {
        const rowText = row.textContent.toLowerCase();
        row.style.display = rowText.includes(value) ? '' : 'none';
      });
    });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const startDate = document.getElementById('filter_start_date');
    const endDate   = document.getElementById('filter_end_date');
    const code      = document.getElementById('filter_code');
    const search    = document.getElementById('receive_money_search_input');
    const tbody = document.querySelector('#receive_money_body');

    function fetchData() {

        fetch(`{{ route('admin.receive.money.ajax.list') }}?` + new URLSearchParams({
            start_date: startDate.value,
            end_date: endDate.value,
            code: code.value,
            search: search.value
        }))
        .then(res => res.json())
        .then(res => {

    tbody.innerHTML = res.html;

    // Update totals safely
    const incEl = document.getElementById('total_inc_gst');
    const excEl = document.getElementById('total_exc_gst');
    const amtEl = document.getElementById('total_amount');

    if (incEl) incEl.innerText = '$' + res.totals.inc;
    if (excEl) excEl.innerText = '$' + res.totals.exc;
    if (amtEl) amtEl.innerText = '$' + res.totals.amt;
});

    }

    // Trigger filters
    startDate.addEventListener('change', fetchData);
    endDate.addEventListener('change', fetchData);
    code.addEventListener('change', fetchData);
    search.addEventListener('keyup', fetchData);

    // Clear Button
    document.getElementById('clearButton').addEventListener('click', function () {
        startDate.value = '';
        endDate.value   = '';
        code.value      = '';
        search.value    = '';
        fetchData();
    });

});
</script>

@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
