@extends('layouts.admin.master.master',['layout'=>'timesheet'])
@section('title', 'NEO - Invoice Listing')
@section('content')
<!-- Main content -->
<style>
	span.pending {
		padding: 10px;
		background: #616362;
		border-radius: 5px;
		color: #fff;
	}

	.switch {
		display: inline-block;
		position: relative;
		padding: 0.25rem 0.75rem;
		background-color: #f0f0f0;
		border-radius: 15px;
		font-weight: bold;
		color: #333;
	}

	.switch .slider.round {
		border-radius: 10px;
	}

	.pending { color: orange; font-weight: bold; }
	.approved { color: green; font-weight: bold; }
	.rejected { color: red; font-weight: bold; }
</style>
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      {{-- <h3 class="page-title">INVOICE LIST</h3> --}}
      <h3 class="page-title">CASHFLOW REGISTER</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               @include('admin.cash_flow.my_project_register_nav',['nav'=>'timesheet'])
            </div>
			<form method="GET" action="{{ route('admin.timesheet.listing') }}">
				<div class="row mb-4 filter_box">
					<!-- <div class="col-md-3">
						<label><strong>Search:</strong></label>
						<input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search...">
					</div> -->
					<div class="col-md-3">
						<label><strong>Date Range:</strong></label>
						<div class="input-group">
							<input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
							<input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
						</div>
					</div>
					<div class="col-md-2">
						<label><strong>Status:</strong></label>
						<select class="form-control" name="status">
							<option value="">All</option>
							@foreach(['Pending', 'Approved', 'Rejected'] as $status)
								<option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-2 d-flex align-items-end">
						<button type="submit" class="btn btn-primary">Apply</button>
						<a href="{{ route('admin.timesheet.listing') }}" class="btn btn-secondary ms-2">Clear</a>
					</div>
					<div class="col-md-2 export_csv_button">
						  <a href="{{ route('admin.timesheets.export',['id' => $id]) }}" class="btn btn-primary">
		            <i class="fa fa-file-excel"></i> Export Data
		         </a>
					</div>
				</div>
			</form>
			<!-- <div class="row mb-4 filter_box">
				<div class="col-md-3">
					<label for="filter_supplier"><strong>Search:</strong></label>
					<input type="text" class="form-control" id="filter_supplier" placeholder="Search...">
				</div>
				<div class="col-md-3">
					<label for="filter_date_range"><strong>Date Range:</strong></label>
					<div class="input-group">
						<input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
						<input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
					</div>
				</div>
				<div class="col-md-2">
					<label for="invoice_filter_status"><strong>Status:</strong></label>
					<select class="form-control" id="invoice_filter_status">
						<option value="">All</option>
						@foreach(['Pending', 'Approved', 'Rejected'] as $status)
							<option value="{{ $status }}">{{ $status }}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-2 d-flex align-items-end">
					<button type="button" class="btn btn-secondary" id="clear-filters-btn">Clear Filters</button>
				</div>
			</div> -->
			<div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="invoice_listing_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
			<table class="table table-striped table-bordered" id="invoice_listing_data">
				<thead>
					<tr>
						<th>Timesheet Submitted</th>
						<th>Employee Name</th>
						<th>Timesheet Date</th>
						<th>Status</th>
						<th>Assigned To</th>
						<th>Project Number</th>
						<th>Payment Status</th>
						<th>Comments</th>
						<th>Action</th>            
					</tr>
				</thead>
				<tbody>
					@foreach ($timesheets as $timesheet)
						@php
							$projectNumber = optional($timesheet->daily_summary->first()?->project)->project_number ?? '';
							$statusLabel = match ((int)$timesheet->status) {
								0 => '<span class="pending">PENDING</span>',
								1 => '<span class="approved">APPROVED</span>',
								2 => '<span class="rejected">REJECTED</span>',
								default => '',
							};

							$isPaid = $timesheet->payment_status == 1;
							$labelText = $isPaid ? 'Paid' : 'Unpaid';
							$paymentClass = $isPaid ? 'text-success' : 'text-danger';
							$paymentLabel = "<label class='switch'>
												<span class='slider round {$paymentClass}'>{$labelText}</span>
											</label>";
						@endphp
						<tr>
							<td>{{ \Carbon\Carbon::parse($timesheet->created_at)->format('d-m-Y') }}</td>
							<td>{{ $timesheet->employees->name ?? '' }}</td>
							<td>{{ \Carbon\Carbon::parse($timesheet->timesheet_date)->format('d-m-Y') }}</td>
							<td>{!! $statusLabel !!}</td>
							<td>{{ $timesheet->user->name ?? '' }}</td>
							<td>{{ $projectNumber }}</td>
							<td>{!! $paymentLabel !!}</td>
							<td>{{ $timesheet->reject_reason ?? '' }}</td>
							<td>
								<a href="{{ route('admin.timesheet.cashflow.view',[$timesheet->id]) }}" data-placement="top" title="View Invoice">
									<i class="fa fa-eye"></i>
								</a>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('invoice_listing_search_input');
    const tableRows = document.querySelectorAll('#invoice_listing_data tbody tr');

    input.addEventListener('keyup', function () {
      const value = input.value.toLowerCase();

      tableRows.forEach(function (row) {
        const rowText = row.textContent.toLowerCase();
        row.style.display = rowText.includes(value) ? '' : 'none';
      });
    });
  });
</script>

@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
