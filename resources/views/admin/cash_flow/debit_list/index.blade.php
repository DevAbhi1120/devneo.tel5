@extends('layouts.admin.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
<div class="content-header project">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">DIRECT DEBIT LIST</h3>
		</div>
	</div>
</div>
<section class="content project list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="row">
						@include('admin.cash_flow.my_project_register_nav',['nav'=>'direct_debit'])
						<div class="add-direct-debit-section">
							<div class="form-group">
								<a class="btn btn-primary" href="{{ route('admin.direct.debit.add') }}" alt="Add Direct Debit"><i class="fa-solid fa-plus-circle"></i> Add New Direct Debit</a>
							</div>
						</div>
					</div>
					<div class="row mb-4 filter_box">
						<div class="col-md-3">
							<label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
							<input type="text" class="form-control" id="filter_supplier_by" placeholder="Search suplier">
						</div>
						<div class="col-md-3">
							<label for="filter_date_range"><strong>Payment Due Date:</strong></label>
							<div class="input-group">
								<input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
								<input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
							</div>
						</div>
						<div class="col-md-3">
							<label for="filter_receipt_type"><strong>Recurring Type:</strong></label>
							<select class="form-control" id="filter_recurring_type">
								<option value="">All</option>
								<option value="Weekly">Weekly</option>
								<option value="Fortnightly">Fortnightly</option>
								<option value="Monthly">Monthly</option>
								<option value="Quarterly">Quarterly</option>
								<option value="Annually">Annually</option>
							</select>
						</div>
						<div class="col-md-3 d-flex align-items-end justify-content-end gap-2 export_csv_button">
							<a class="btn btn-primary" href="{{ route('admin.direct.debit.download') }}" alt="Direct Debit Export">
								<i class="fa fa-file-excel"></i> Export Data
							</a>
							<a class="btn btn-primary" href="{{ route('admin.direct.debit.datatable.list') }}" alt="Direct Debit Export">
								Clear
							</a>
						</div>
					</div>
					<div class="row mt-3 mb-2">
						<div class="col-md-12 d-flex justify-content-end">
							<div style="width: 300px;">
								<input type="text" id="direct_search_input" class="form-control" placeholder="Search...">
							</div>
						</div>
					</div>
					<div class="row">
						<table class="table table-striped table-bordered" id="direct_list" data-count="" data-action="">
							<thead>
								<tr>
									<th>Supplier</th>
									<th>Payment Start Date</th>
									<th>Details</th>
									<th>Recurring</th>
									<th>Payment End Date</th>
									<th>Next Payment Date</th>
									<th>Coded To</th>
									<th>Cost Code</th>
									
									<th>Value (INC. GST)</th>
									<th>Value (EXC. GST)</th>
									<th>Notes</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@if($directDebits)
								@foreach ($directDebits as $debit)
								@php
								$types = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];

								$codeName = DB::table('project_direct_debits')
							    ->join(
							        'project_direct_debit_data_categories',
							        'project_direct_debits.id',
							        '=',
							        'project_direct_debit_data_categories.debit_id'
							    )
							    ->where('project_direct_debits.id', $debit->id)
							    ->orderBy('project_direct_debit_data_categories.id', 'desc') // ✅ DESC
							    ->select(
							        'project_direct_debit_data_categories.code_name',
							        'project_direct_debit_data_categories.job_code'
							    )
							    ->get();

								
								$codeToNames = $codeName->map(function($item) {
								return $item->code_name;
								})->implode(', ');


								$jobCodes = $codeName->map(function($item) {
								return $item->job_code;
								})->implode(', ');

								$endDate = \Carbon\Carbon::parse($debit->end_date);
								$nextDate = '';
								if ($debit->recurring_type == 1) { // Weekly
								$nextDate = $endDate->addWeek()->format('d-m-Y');
								} elseif ($debit->recurring_type == 2) { // Fortnightly
								$nextDate = $endDate->addWeeks(2)->format('d-m-Y');
								} elseif ($debit->recurring_type == 3) { // Monthly
								$nextDate = $endDate->addMonth()->format('d-m-Y');
								} elseif ($debit->recurring_type == 4) { // Quarterly
								$nextDate = $endDate->addMonths(3)->format('d-m-Y');
								} elseif ($debit->recurring_type == 5) { // Annually
								$nextDate = $endDate->addYear()->format('d-m-Y');
								}
								@endphp
								<tr>
									<td>{{ $debit->supplier_name->supplier_name ?? ''; }}</td>
									<td>{{ \Carbon\Carbon::parse($debit->payment_date)->format('d-m-Y') }}</td>
									<td>{{ isset($debit->detail) && $debit->detail ? Str::limit($debit->detail,25) : ''}}</td>
									<td>{{ $types[$debit->recurring_type] ?? ''; }}</td>
									<td>{{ \Carbon\Carbon::parse($debit->end_date)->format('d-m-Y') }}</td>
									<td>{{ $nextDate }}</td>
									<td>{{ isset($codeToNames) && $codeToNames ? $codeToNames : ''}}</td>
									<td>{{ isset($jobCodes) && $jobCodes ? $jobCodes : ''}}</td>

									<td><span class="pending">{{ '$'.$debit->total_amount; }}</span></td>
									<td><span class="pending">{{ '$'.$debit->value_ex_gst; }}</span></td>
									<td>{{ isset($debit->notes) && $debit->notes ? Str::limit($debit->notes,15) : ''}}</td>
									<td><a href='{{route('admin.direct.debit.edit',[$debit->id])}}'> <i class='fa-solid fa-pencil'></i></a>
										<a href='{{route('admin.direct.debit.view',[$debit->id])}}'> <i class='fa-solid fa-eye'></i></a>
									</td>
								</tr>
								@endforeach
								@else
								<tr>
									<td colspan="9" class="text-center">No Debit Fount!</td>
								</tr>
								@endif
							</tbody>
							<tfoot>
								<tr>
									<th colspan="7" style="text-align: center">Total</th>
									<th>${{ $valueIncGst }}</th>
									<th>${{ $valueExcGst }}</th>
									<th colspan="3"></th>
								</tr>
							</tfoot>
						</table>
						{!! $directDebits->links('pagination::bootstrap-5') !!}
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const input = document.getElementById('direct_search_input');
		const tableRows = document.querySelectorAll('#direct_list tbody tr');

		input.addEventListener('keyup', function() {
			const value = input.value.toLowerCase();

			tableRows.forEach(function(row) {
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