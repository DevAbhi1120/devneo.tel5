@extends('layouts.admin.master.master',['layout'=>'receipt'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<div class="content-header project">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">Receipts</h3>
		</div>
		<div class="float-end">
			<button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
		</div>
	</div>
</div>
<section class="content project list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="row">
						@if($data === 0)
						@include('admin.cash_flow.my_project_register_nav',['nav'=>'recipits'])
						@endif
					</div>
					<div class="row mb-4 filter_box">
						<div class="col-md-2">
							<label for="filter_date"><strong>Receipt Date:</strong></label>
							<input type="date" class="form-control datepicker" id="filter_date" placeholder="Select date">
						</div>
						<div class="col-md-2">
							<label for="filter_receipt_type"><strong>Receipt Type:</strong></label>
							<select class="form-control select2" id="filter_receipt_type">
								<option value="">All</option>
								<option value="Credit Card">Credit Card</option>
								<option value="Bunnings"> Bunnings</option>
								<option value="Fuel Card">Fuel Card</option>
								<option value="Expense Claim">Expense Claim</option>
							</select>
						</div>
						<div class="col-md-2">
							<label for="filter_submitted_by"><strong>Submitted By:</strong></label>
							<input type="text" class="form-control" id="filter_submitted_by" placeholder="Search Submitted By">
						</div>
						@if($data === 0)
						<div class="col-md-2">
							<label for="filter_status"><strong>Status:</strong></label>
							<select class="form-control select2" id="filter_status">
								<option value="">All</option>
								<option value="PROCESSED">PROCESSED</option>
								<option value="UNPROCESSED">UNPROCESSED</option>
							</select>
						</div>
						@endif
						<div class="col-md-2 export_csv_button">
							<a href="{{ route('admin.receipt.export',['id' => $id]) }}" class="btn btn-primary">
								<i class="fa fa-file-excel"></i> Export Data
							</a>
						</div>
						<div class="col-md-2 d-flex align-items-end">
							<a href="{{ route('admin.recipet.summary') }}" class="btn btn-secondary ms-2">Clear</a>
							<a href="{{ route('admin.receipt.user.add') }}" class="btn ms-2" style="background: #799B3E !important; color: white; text-wrap-mode: nowrap;">Add New Receipt</a>
						</div>
					</div>
					<div class="row">
						<table class="table table-striped table-bordered" id="reciept_summary_list" data-count="" data-action="">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Receipt Date</th>
									<th>Receipt Type</th>
									<th>Supplier Name</th>
									<th>Value (Inc. GST)</th>
									<th>Value (Exc. GST)</th>
									<th>RECEIPT</th>
									<th>Submitted By</th>
									<th>Coded To</th>
									<th>Cost Code</th>
									<th>Assigned To</th>
									<th>Notes</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								@if($receipts->count() > 0)
								@foreach ($receipts as $receipt)

								<tr>
									<td>{{ $loop->iteration }}</td>
									<td>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</td>
									<td>{{ getReceptType($receipt->recept_type) }}</td>
									<td>{{ getSupplierName($receipt->supplier_id) ?? 'N/A' }}</td>
									<td>{{ '$'.$receipt->claimed_value }}</td>
									<td>{{ '$'.$receipt->value_ex_gst }}</td>
									<td style="text-align: center;">
										@if($receipt->card_photo)
										@php
										$extension = strtoupper(pathinfo($receipt->card_photo, PATHINFO_EXTENSION));
										@endphp
										<a href="{{ asset('storage/receipts/' . $receipt->user_id . '/' . $receipt->card_photo) }}" target="_blank" data-toggle="tooltip" style="margin:0 5px 0 0;" title="View Full Image">
											{{ $extension }}
										</a>
										@else
										<span>No Photo</span>
										@endif
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2f579a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
											<path d="m21 21-4.34-4.34" />
											<circle cx="11" cy="11" r="8" />
										</svg>
									</td>

									<td>{{ getUserName($receipt->user_id) }}</td>

									@php
									$jobNumberMap = [
									1 => 'Job 1',
									2 => 'Job 2',
									3 => 'Job 3',
									];

									$jobNumber = $jobNumberMap[$receipt->job_number] ?? '';
									@endphp

									<td>{{ $jobNumber }}</td>

									@php
									$jobCodeMap = [
									1 => 'PSV001',
									2 => 'PSV002',
									3 => 'PSV003',
									];

									$jobCode = $jobCodeMap[$receipt->job_code] ?? '';
									@endphp

									<td>{{ $jobCode }}</td>
									<td>{{ getUserName($receipt->assigned_to) ?? 'N/A' }}</td>
									<td>{{$receipt->notes}}</td>
									<td>
										@if($receipt->status == 2)
										<span class="unprocess">UNPROCESSED</span>
										@elseif ($receipt->status == 3)
										<span class="process">PROCESSED</span>
										@endif
									</td>
								</tr>
								@endforeach
								@endif
							</tbody>
							<tfoot>
								<tr>
									<th colspan="4" style="text-align: center">Total</th>
									<th>${{ $totalClaimedValue }}</th>
									<th>${{ $totalValueExGst }}</th>
									<th colspan="4"></th>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection