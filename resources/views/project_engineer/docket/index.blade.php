@extends('layouts.project_engineer.master.master',['layout'=>'docket'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Docket</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('docket.project.engineer.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Docket </a>
      <a class="btn btn-primary" href="{{ route('docket.project.engineer.export') }}" alt="Checklist Export">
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
                  <th>Docket Number</th>
                  <th>Supplier</th>
                  <th>Job Code</th>
                  <th>Sub Contractor</th>
				          <th>Status</th>
                  <!-- <th>Is Invoice</th> -->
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
                        <td>{{ $code }}</td>
                        <td>{{ SubContractorBusinessName($docket->sub_contractor) }}</td>
                        <td>
                          	@if($docket->status == 0)
								<span class="to_approved">PENDING</span>
							@elseif($docket->status == 1)
								<span class="approved">APPROVED</span>
							{{-- @elseif($docket->status == 2)
								<span class="rejected">REJECTED</span> --}}
							@elseif($docket->status == 3)
								<span class="approved">ASSIGNED</span>
							@endif
                        </td>
                        <!-- <td>
                          @if($docket->is_invoice == 1)
                              Yes
                          @elseif($docket->is_invoice == 0)
                              No
                          @else
                              Invalid Value
                          @endif
                      	</td> -->
						@php
							$fileName = 'docket_file/'.$docket->docket_number.'/'.$docket->docket_file;
							$document_url = env('APP_URL') . '/storage/app/public/' . $fileName;
						@endphp
                        <td class="action">
							@if(isset($docket) && $docket->status == 0)
                            <a href="{{ route('docket.project.engineer.edit',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Docket" ><i class="fa fa-pencil"></i></a>
							@endif
                            <a href="{{ route('docket.project.engineer.view',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Docket"><i class="fa fa-eye"></i></a>
                            <!-- @if($docket->docket_file !="")
                             <a href="{{ $document_url }}" target="_blank"  title="Quick View"><i class="fa fa-search"></i></a>
                            @endif -->
                        </td>

                     </tr>
                 @endforeach
                 @else
                 <tr> <td colspan="9" class="text-center">No Docket Found!</td></tr>
               @endif

            </table>

            @if($dockets->count() > 0)
              {!! $dockets->withQueryString()->links('pagination::bootstrap-5') !!}
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('project_engineer.flash_message.message')
@endsection
