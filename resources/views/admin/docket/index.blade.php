@extends('layouts.admin.master.master',['layout'=>'docket'])
@section('title', 'NEO - Manage Docket')
@section('content')
<div class="content-header view Docket">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title text-uppercase">Docket Register</h3>
		</div>
		<div class="float-end d-flex gap-2">
			<a href="{{ route('docket.admin.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Docket </a>
			<a class="btn btn-primary" href="{{ route('docket.admin.export') }}" alt="Checklist Export">
				<i class="fa fa-file-excel"></i> Export Data
			</a>
		</div>
	</div>
</div>
<section class="content docket list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="table-responsive mt-3">
						<table id="docket_list_table" class="table table-striped table-bordered display">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Docket Date</th>
									<th>Docket number</th>
									<th>Supplier</th>
									<th>Cartage Provider</th>
									<th>Category</th>
									<th>Project No.</th>
									<th>Project Name</th>
									<th>Cost Code</th>
									<th>Notes</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@if($dockets->count() > 0)
									@foreach ($dockets as $docket)
										@php
											$job_codes =  getJobNumbers();
											$foundItem =  collect($job_codes)->firstWhere('value', $docket->job_code);
											$code      =  $foundItem->label ?? '';
										@endphp
										<tr>
											<td>{{ $loop->iteration }}</td>
											<td>{{\Carbon\Carbon::parse($docket->docket_date)->format('d-m-Y')}}</td>
											<td>{{ $docket->docket_number ?? ''}}</td>
											<td>{{ $docket->supplier_name->name ?? ''}}</td>
											<td>{{ SubContractorBusinessName($docket->sub_contractor) }}</td>
											<td>{{ $docket->category }}</td>
											<td> {{ $docket->project_number ? getProjectNumber($docket->project_number) : 'Null' }}</td>
											<td> {{ $docket->project_number ? getProjectName($docket->project_number) : 'Null' }}</td>
											<td>{{ $code }}</td>
											<td>
												@if($docket->is_invoice == 1)
													Yes
												@elseif($docket->is_invoice == 0)
													No
												@else
													Invalid Value
												@endif
											</td>
											@if($docket->docket_file != "")
												@php
													$files = json_decode($docket->docket_file, true); 
													$firstFile = is_array($files) ? $files[0] : $docket->docket_file;

													$fileName = 'docket_file/' . $docket->docket_number . '/' . $firstFile;
													$document_url = env('APP_URL') . '/storage/app/public/' . $fileName;
												@endphp

												{{-- <a href="{{ $document_url }}" target="_blank" title="Quick View">
													<i class="fa fa-search"></i>
												</a> --}}
											@endif
											<td class="action">
												<a href="{{ route('docket.admin.edit',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Docket" ><i class="fa fa-pencil"></i></a>
												<a href="{{ route('docket.admin.view',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Docket"><i class="fa fa-eye"></i></a>
												@if($docket->docket_file !="")
												<a href="{{ $document_url }}" target="_blank"  title="Quick View"><i class="fa fa-search"></i></a>
												@endif
											</td>
										</tr>
									@endforeach
								@else
									<tr> 
										<td colspan="9" class="text-center">No Docket Found!</td>
									</tr>
								@endif
							</tbody>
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
