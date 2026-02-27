@extends('layouts.manager.master.master',['layout'=>'receipt'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<div class="content-header project">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">Recepits</h3>
		</div>
	</div>
</div>
<section class="content project list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="row">
						@include('manager.cash_flow.my_project_register_nav',['nav'=>'recipits'])
					</div>
					<div class="row mb-4 filter_box">
						<div class="col-md-3">
							<label for="filter_date"><strong>Date:</strong></label>
							<input type="date" class="form-control datepicker" id="filter_date" placeholder="Select date">
						</div>
						<div class="col-md-3">
							<label for="filter_receipt_type"><strong>Receipt Type:</strong></label>
							<select class="form-control" id="filter_receipt_type">
								<option value="">All</option>
								<option value="Credit Card">Credit Card</option>
								<option value="Fuel Card">Fuel Card</option>
								<option value="Expense Claim">Expense Claim</option>
								<option value="Merchant Card">Merchant Card</option>
							</select>
						</div>
						<div class="col-md-3">
							<label for="filter_submitted_by"><strong>Submitted By:</strong></label>
							<input type="text" class="form-control" id="filter_submitted_by" placeholder="Search Submitted By">
						</div>
						<div class="col-md-3">
							<label for="filter_status"><strong>Status:</strong></label>
							<select class="form-control" id="filter_status">
								<option value="">All</option>
								<option value="APPROVED">APPROVED</option>
								<option value="TO BE APPROVED">TO BE APPROVED</option>
								<option value="REJECTED">REJECTED</option>
							</select>
						</div>
					</div>
					<div class="row">
						<table class="table table-striped table-bordered" id="reciept_summary_list" data-count="" data-action="">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Date</th>
									<th>Receipt Type</th>
									<th>Value Inc GST</th>
									<th>Value Exc GST</th>
									<th>Submitted By</th>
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
											<td>{{ $receipt->claimed_value }}</td>
											<td>{{ $receipt->value_ex_gst }}</td>
											<td>{{ getUserName($receipt->user_id) }}</td>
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
									<th colspan="3" style="text-align: center">Total</th>
									<th>${{ $totalClaimedValue }}</th>
									<th>${{ $totalValueExGst }}</th>
									<th colspan="2"></th>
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
  	@include('manager.flash_message.message')
@endsection
