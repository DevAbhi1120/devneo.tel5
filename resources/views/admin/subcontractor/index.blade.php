@extends('layouts.admin.master.master',['layout'=>'subcontractor'])
@section('title', 'NEO - Manage Sub Contractor')
@section('content')
<style>
	.dataTables_filter label {
		margin-right: 10px;
		display: inline-flex;
		align-items: center;
		gap: 5px;
	}
	.dataTables_filter select {
		min-width: 120px;
	}
</style>
<div class="content-header view subcontractor">
	<div class="d-flex align-items-center justify-content-between flex-wrap">
		<div class="me-auto">
			<h3 class="page-title mb-0">Subcontractor List</h3>
		</div>
		<div class="d-flex align-items-center flex-wrap gap-2" style="gap: 10px;">
			
			{{-- Filter: Type of Work --}}
			<!-- <div class="form-group mb-0">
				<select id="filter_work_type" class="form-select form-select-sm" style="min-width:180px;">
					<option value="">All Work Types</option>
					@foreach($work_types as $type)
						<option value="{{ $type->name }}">{{ $type->name }}</option>
					@endforeach
				</select>
			</div>

			{{-- Filter: Dockets Required --}}
			<div class="form-group mb-0">
				<select id="filter_is_docket" class="form-select form-select-sm" style="min-width:150px;">
					<option value="">All Dockets</option>
					<option value="Yes">Yes</option>
					<option value="No">No</option>
				</select>
			</div> -->

			{{-- Buttons --}}
			<a href="{{ route('subcontractor.admin.create') }}" class="btn btn-primary btn-sm text-uppercase">
				<i class="fa-solid fa-plus"></i> Add New Subcontractor
			</a>
			<a class="btn btn-success btn-sm text-uppercase" href="{{ route('subcontractor.admin.export') }}">
				<i class="fa fa-file-excel"></i> Export Data
			</a>
		</div>
	</div>
</div>

<section class="content subcontractor list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="table-responsive mt-3">
						<table id="subcontractor_list_table" class="table table-striped table-bordered display">
						<thead>
							<tr>
							<th>S.No.</th>
							<th>Business Name</th>
							<th>Representative Name</th>
							<th>Subcontractor Asset Id</th>
							<th>Type Of Work</th>
							<th>Dockets Required</th>
							<th>Action</th>
							</tr>
						</thead>
						<tbody>
							@if($subcontractors->count() > 0)
								@foreach ($subcontractors as $subcontractor)
								<tr>
									<td>{{ $loop->iteration }}</td>
									@if(isset($subcontractor->business_name) && $subcontractor->business_name == 57)
									<td>{{ Str::title($subcontractor->business_name_other ?? '')}}</td>
									@else
									<td>{{ Str::title($subcontractor->business_name ?? '')}}</td>
									@endif
									<td>{{ $subcontractor->rep_name }}</td>
									<td>{{ Str::title($subcontractor->subcontractor_asset_id) }}</td>
									<td>{{ $subcontractor->sub_work_type->name ?? '' }}</td>
									<td>
										@if($subcontractor->is_docket == 1)
											Yes
										@elseif($subcontractor->is_docket == 0)
											No
										@else
											Invalid Value
										@endif
									</td>
									<td class="action">
										<a href="{{ route('subcontractor.admin.edit',[$subcontractor->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit SubContractor" ><i class="fa fa-pencil"></i></a>
										<a href="{{ route('subcontractor.admin.view',[$subcontractor->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View SubContractor"><i class="fa fa-eye"></i></a>
									</td>
								</tr>
								@endforeach
							@else
								<tr><td colspan="9" class="text-center">No SubContractor Found!</td></tr>
							@endif
						</table>
						{{-- @if($subcontractors->count() > 0)
						{!! $subcontractors->withQueryString()->links('pagination::bootstrap-5') !!}
						@endif --}}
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