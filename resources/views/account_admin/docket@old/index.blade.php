@extends('layouts.account_admin.master.master',['layout'=>'docket'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Docket</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('docket.account.admin.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Docket </a>
      <a href="{{ route('docket.account.admin.export',['id' => $id]) }}" class="btn btn-primary">
          <i class="fa fa-file-excel"></i> Export Data
      </a>
    </div>
  </div>
</div>
<section class="content docket list">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="row align-items-start">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-block px-0">
              <table class="table table-responsive" id="docket_list_table">
                 <thead class="table-light">
                  <tr>
                     <th>S.No.</th>
                    <th>Docket Date</th>
                    <th>Docket number</th>
                    <th>Supplier</th>
                    <th>Job Code</th>
                    <th>Sub Contractor</th>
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
                                <a href="{{ route('docket.account.admin.edit',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Docket" ><i class="fa fa-pencil"></i></a>
                                <a href="{{ route('docket.account.admin.view',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Docket"><i class="fa fa-eye"></i></a>
                                @if($docket->docket_file !="")
                                <a href="{{ $document_url }}" target="_blank"  title="Quick View"><i class="fa fa-search"></i></a>
                                @endif
                            </td>


                        </tr>
                    @endforeach
                    @else
                    <tr> <td colspan="9" class="text-center">No Docket Found!</td></tr>
                  @endif
                 </tbody>
              </table>
              @if($dockets->count() > 0)
                {!! $dockets->withQueryString()->links('pagination::bootstrap-5') !!}
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
