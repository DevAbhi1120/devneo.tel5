@extends('layouts.supervisor.master.master',['layout'=>'leave'])
@section('title', 'NEO Leave Request Form List')
@section('content')
<div class="content-header">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title text-uppercase">Leave Request Register</h3>
		</div>
		<div class="float-end pb-2">
			<a href="{{ route('supervisor.user.add') }}" class="btn btn-primary text-uppercase">
				<i class="fa-solid fa-plus"></i> Add Leave Request
			</a>
			<a href="{{ route('supervisor.leave.user.export',['id' => $id]) }}" class="btn btn-primary">
				<i class="fa fa-file-excel"></i> Export Data
			</a>
		</div>
	</div>
</div>
<section class="content leave">
  	<div class="row">
		<div class="col-xl-12 col-12">
			<div class="row align-items-start">
				<div class="col-12">
					<div class="box">
						<div class="box-body d-block px-0">
							<div class="row mb-3">
								<div class="col-12 d-flex justify-content-end">
									<input type="text" id="leaveSearch" class="form-control" placeholder="Search..." style="max-width: 300px; width: 100%;">
								</div>
							</div>
							<table class="table table-responsive table-striped table-bordered" id="leave_list_table">
								<thead class="table-light">
									<tr>
										<th>S.No.</th>
										<th>Type of Leave</th>
										<th>Start Date</th>
										<th>Return Date</th>
										<!-- <th>Purpose For Leave</th> -->
										<th>Working Days</th>
										<th>Assigned to</th>
										<th>Comments</th>
										<th>Request</th>
										<!-- <th>Request Status</th> -->
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
								@if($leaves)
									@foreach ($leaves as $leave)
										@php
											$status  = (($leave->status == 0) ? "Pending" :(($leave->status == 1) ? "Approved" :(($leave->status == 2) ? "Reject" :(($leave->status == 3) ? "Pending to manager" : ""))));
										@endphp
										<tr>
											<td>{{ $loop->iteration }}</td>
											@php
												$leaveTypes = [
													1 => "Annual Leave",
													2 => "Personal Leave",
													3 => "Carers Leave",
													4 => "Leave Without Pay",
												];
											@endphp
											<td>{{ $leaveTypes[$leave->leave_type] ?? "" }}</td>
											<td>{{ Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y') }}</td>
											<td>{{ Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') }}</td>
											<td>{{ $leave->no_of_days }}</td>
											<td>{{ App\Http\Traits\LeaveTrait::getMangerName($leave->assigned_to) }}</td>
											<td>
											@if($leave->certificates->count() > 0)
												<a href="javascript:void(0)" data-leaveId="{{ $leave->id }}" data-assignedTo={{ $leave->assigned_to }}  data-action="{{ route('admin.leave.user.certificates',[$leave->id]) }}" class="view_certificate">Certificate Attached</a>
											@else 
												{!! Str::limit($leave->message, 50) !!} 
											@endif
											</td>
											<td class="{{ Str::slug($status) }}">
												<span class="status">{{ $status }} </span>
											</td>
											<td>
												<a href="{{ route('supervisor.leave.user.action',[$leave->id])}}" class="action-tooltip {{ ($leave->status == 0) ? "d-block" : (($leave->status == 3)  ? "d-block" : "d-none") }}" data-toggle="tooltip" data-placement="top" title="Leave Action"><i class="fa-solid fa-list-check"></i></a>
												<a href="{{ route('supervisor.leave.user.show',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave View"><i class="fa fa-eye"></i></a>

												<!-- @if($leave->certificates->count() > 0) <a href="javascript:void(0)" data-leaveId="{{ $leave->id }}" data-assignedTo={{ $leave->assigned_to }}  data-action="{{ route('supervisor.leave.user.certificates',[$leave->id]) }}" class="view_certificate">Certificate Attached</a> @endif -->
											</td>
										</tr>
									@endforeach
								@else
									<tr>
										<td colspan="9" class="text-center">No Leave Found!</td>
									</tr>
								@endif
								</tbody>
							</table>
							@if($leaves->count() > 0)
								{!! $leaves->withQueryString()->links('pagination::bootstrap-5') !!}
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
  	</div>
</section>
@include('supervisor.leave_form.modal.show_certificates_modal')
@endsection
@section('flash')
  @include('supervisor.leave_form.flash_message.message')
@endsection



