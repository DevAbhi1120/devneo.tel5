@extends('layouts.project_manager.master.master',['layout'=>'invoice'])
@section('title', 'NEO - Invoice Entering Process')
@section('content')
<style>
	.badge-pill-orange {
		background-color: #FFA500;
		color: white;
		padding: 6px 12px;
		font-size: 14px;
		font-weight: 500;
		border-radius: 6px;
		display: inline-block;
	}
</style>
<div class="content-header">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">Invoice Entering Process</h3>
		</div>
		<div class="float-end pb-2">
			<a href="{{ route('project.manager.invoice.new.upload') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-upload"></i> Upload Invoice</a>
			<a href="{{ route('project.manager.invoice.user.export',['id' => $id]) }}" class="btn btn-primary">
				<i class="fa fa-file-excel"></i> Export Data
			</a>
		</div>
	</div>
</div>
<section class="content invoice list">
	<div class="row">
		<table class="table" id="invoice_entering_process" data-count="{{ $count }}" data-action="{{ route('project.manager.invoice.entering.process.datatable.list') }}">
			<thead>
				<tr>
					<th>Date Entered</th>
					<th>Invoice Date</th>
					<th>Invoice Number</th>
					<th>Invoice Amount</th>
					<th>Supplier Name</th>
					<th>Work Purchase No.</th>
					<th>Notes</th>
					<th>Approval Status</th>
					<th>Comment</th>
					<th>Status</th>
					<th>Action</th>
				</tr>
			</thead>
		</table>
	</div>
</section>
@endsection
@section('flash')
@include('project_manager.flash_message.message')
@endsection