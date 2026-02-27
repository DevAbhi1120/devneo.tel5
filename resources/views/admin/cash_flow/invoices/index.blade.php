@extends('layouts.admin.master.master',['layout'=>'invoice'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
<div class="content-header project">
	<div class="d-flex align-items-center">
		<div class="me-auto">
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
					@include('admin.cash_flow.my_project_register_nav',['nav'=>'invoice'])
					</div>
					<!-- Add filter inputs above the table -->
					<div class="row mb-4 filter_box">
						<div class="col-md-3">
							<label for="filter_category"><strong>Project:</strong></label>
							<input type="text" class="form-control" id="filter_category" placeholder="Search Project">
						</div>
						<div class="col-md-3">
							<label for="filter_date_range"><strong>Date Range:</strong></label>
							<div class="input-group">
								<input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
								<!-- <span class="input-group-text">to</span> -->
								<input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
							</div>
						</div>
						<div class="col-md-2">
							<label for="filter_status"><strong>Payment Status:</strong></label>
							<select class="form-control select2" id="filter_status">
								<option value="">All</option>
								<option value="Pending">Pending</option>
								<option value="Approved">Approved</option>
								<option value="Paid">Paid</option>
								<option value="Overdue">Overdue</option>
								<option value="Part-Paid">Part-Paid</option>
							</select>
						</div>
						<div class="col-md-2 export_csv_button">
							<a class="btn btn-primary" href="{{ route('admin.invoice.summary.download') }}" alt="Listing Export"><i class="fa fa-file-excel"></i> Export Data</a>
						</div>
					</div>
					<div class="row mt-3 mb-2">
						<div class="col-md-12 d-flex justify-content-end">
							<div style="width: 300px;">
								<input type="text" id="invoice_summary_search_input" class="form-control" placeholder="Search...">
							</div>
						</div>
					</div>
					<div class="row">
						<table class="table table-striped table-bordered" id="invoice_summary_register">
							<thead>
								<tr>
									<th>Invoice Date</th>
									<th>Project Name</th>
									<th>Work Purchase No.</th>
									<th>Invoice Number</th>
									<th>Costed Invoice To Value</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								@if($invoices)
									@foreach ($invoices as $invoice)                        
										<tr>
											<td>{{  \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
											<td>{{ $invoice->project->project_name }}</td>
											<td>{{ $invoice->work_purchase_no }}</td>
											<td>{{ $invoice->invoice_no }}</td>
											<td>{{ isset($invoice->total) && $invoice->total ? '$'.$invoice->total : '' }}</td>
											<td><span class="pending">{{ $invoice->status }}</span></td>
										</tr>
									@endforeach
									<!-- <tr>
										<th colspan="4" style="text-align: center">
											Total
										</th>
										<th colspan="2">
											{{ isset($total) && $total ? '$' . $total : 0 }}
										</th>
									</tr> -->
								@else
								<tr>
									<td colspan="9" class="text-center">No Invoice Found!</td>
								</tr>
								@endif
							</tbody>
							<tfoot>
								<tr>
									<th colspan="3" style="text-align: center">
										Total
									</th>
									<th colspan="1">
										{{isset($total) && $total ? '$'.$total : 0}}
									</th>
								</tr>
							</tfoot>
						</table>
						@if($invoices->count() > 0)
							{!! $invoices->withQueryString()->links('pagination::bootstrap-5') !!}
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('invoice_summary_search_input');
    const tableRows = document.querySelectorAll('#invoice_summary_register tbody tr');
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
