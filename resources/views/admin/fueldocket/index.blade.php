@extends('layouts.admin.master.master',['layout'=>'fueldocket'])
@section('title', 'NEO - Manage Fuel Docket')
@section('content')
<div class="content-header view Docket">
  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <div class="me-auto">
      <h3 class="page-title text-uppercase mb-0">Fuel Docket Register</h3>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <!-- <button type="button" class="btn btn-secondary" onclick="window.history.back();">
         Back
      </button> -->

      <a class="btn btn-success" href="{{ route('admin.fuel.download') }}" title="Export Fuel Docket Data">
        <i class="fa fa-file-excel me-1"></i> Export Data
      </a>

      @if(!$id)
        <a href="{{ route('fueldocket.admin.create') }}" class="btn btn-primary">
          <i class="fa-solid fa-plus me-1"></i> Add New Fuel Docket
        </a>
      @endif
    </div>
  </div>
</div>

<section class="content docket list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div id="top-scroll" class="table-responsive" style="overflow-x: auto; overflow-y: hidden; height: 20px;">
              <div id="top-scroll-inner" style="height: 1px;"></div>
            </div>

          <div class="table-responsive mt-3" id="bottom-scroll">
            <table id="fuel_docket_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Date Of Purchase</th>
                  <th>Time Of Purchase</th>
                  <th>Name On Card</th>
                  <th>Last Card Digits</th>
                  <th>Suppliers</th>
                  <th>Service Station Location</th>
                  <!-- <th>Project Number</th>
                  <th>Asset Filled</th>
                  <th>Asset Number</th>
                  <th>Registration Number</th> -->
                  @if(!$id)
                    <th>Action</th>
                  @endif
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
                        <td>{{ $docket->name ?? ''}}</td>
                        <td>{{ $docket->email ?? ''}}</td>
                        <td>{{\Carbon\Carbon::parse($docket->date_of_purchase)->format('d-m-Y')}}</td>
                        <td>{{\Carbon\Carbon::parse($docket->time_of_purchase)->format('h:i A')}}</td>
                        <td>{{ $docket->name_on_card }}</td>
                        <td>{{ $docket->card_last_digit }}</td>
                        <td>{{ $docket->supplier_name->supplier_name ?? ''}}</td>
                        <td>{{ $docket->service_station_location }}</td>
                        <!-- <td>{{ $docket->project_number->project_number ?? '' }}</td>
                        <td>{{ $docket->asset_filled }}</td>
                        <td>{{ $docket->asset_number }}</td>
                        <td>{{ $docket->registration_number }}</td> -->
                        @php
                            $fileName = 'docket_file/'.$docket->docket_number.'/'.$docket->docket_file;
                            $document_url = env('APP_URL') . '/storage/app/public/' . $fileName;
                        @endphp
                        @if(!$id)
                          <td class="action">
                              <a href="{{ route('fueldocket.admin.edit',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Docket" ><i class="fa fa-pencil"></i></a>
                              <a href="{{ route('fueldocket.admin.view',[$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Docket"><i class="fa fa-eye"></i></a>
                              <a href="{{ route('fueldocket.admin.destroy', [$docket->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Docket" onclick="return confirm('Are you sure you want to delete this docket?');"><i class="fa fa-trash" style="color: red;"></i></a>
                              @if($docket->docket_file !="")
                              <a href="{{ $document_url }}" target="_blank"  title="Quick View"><i class="fa fa-search"></i></a>
                              @endif
                          </td>
                        @endif
                     </tr>
                 @endforeach
                 @else
                 <tr> <td colspan="13" class="text-center">No Fuel Docket Found!</td></tr>
               @endif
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
