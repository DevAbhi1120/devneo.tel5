@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Claim Payment Summary')
@section('content')
	<div class="content-header project">
		<div class="payment-summary">
			<div class="float-start">
				<h3 class="page-title">Claims Payment Summary</h3>
			</div>
			<div class="float-end">
				<a class="btn btn-secondary project-claim" href="{{ route('admin.project.create.claim.summary',[$project->id]) }}" alt="Add New">
				<i class="fa fa-plus-circle" aria-hidden="true"></i>Add New Claim Invoice
			</a>
			</div>
		</div>
	</div>
	<section class="content project list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="row">
					@include('admin.project.my_project_register_inner_calculation',['nav'=>'claim_payment_summary','id'=>$project->id])
					@include('admin.project.my_project_register_nav',['nav'=>'claim_payment_summary','id'=>$project->id])
					</div>
					<div class="row filter_box">
						{{-- <div class="col-lg-4">
							<div class="form-group">
							<select name="eot_sort" id="eot_sort" class="form-select">
								<option value="">SORT</option>
								<option value="id_asc">ETO NO. ASC</option>
								<option value="id_desc">ETO NO. DESC</option>
							</select>
							</div>
						</div> --}}
						<div class="col-lg-4">
							<div class="form-group">
							<p class="claim-payment-summary-filter form-select"> FILTER </p>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="add-eot-section">
								<div class="form-group">
									{{-- <button type="button" class="btn btn-secondary" id="downlaod_claim_payment_summary_report_button"><i class="fa-solid fa-download"></i> Download Claims Payment Summary</button> --}}
									<a class="btn btn-primary" href="{{ route('admin.project.download.claim.summary',['id' => $project->id]) }}" alt="Checklist Export">
										<i class="fa fa-file-excel"></i> Export Data
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
					<?php
						$loginUser = auth()->user();
					?>
						<table class="table" id="claim_payment_summary" data-login-user="{{$loginUser}}" data-count={{ $claim_count }} data-action="{{ route('admin.project.claim.payment.summary.datatable',[$id]) }}">
							<thead>
								<tr>
									<th>Date</th>
									<th>Claim No.</th>
									<th>Claim Period</th>
									<th>Value Inc Gst</th>
									<th>Value Ex Gst</th>
									<th>Value of GST ($)</th>
									<th>Status</th>
									<th>Invoice No.</th>
									<th>Due Date</th>
									<th>Amount Paid</th>
									<th>Overdue</th> 
								</tr>
							</thead>
							<tfoot>
								<tr>
									<th></th>
									<th></th>
									<th>Total</th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
								</tr>						
							</tfoot>
						</table>
					</div>
					<div class="row">
						<div class="form-group d-flex align-items-center justify-content-center">
							<a class="btn btn-primary" href="{{ route('admin.project.claim.summary',[$project->id]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@include('admin.project.claim_summary.modal.claim_payment_summary_filter_modal')
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
