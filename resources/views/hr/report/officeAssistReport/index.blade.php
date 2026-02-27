@extends('layouts.hr.master.master',['layout'=>'HrReport','type'=>'officeAsset'])
@section('title', 'NEO - Manage Office Asset Register')
@section('content')
<!-- Main content -->
<div class="content-header view Office Asset">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Office Asset Register</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('hr.office.asset.register.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Office Asset </a>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row mb-4 filter_box">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="sort_by">Sort By:</label>
                        <select class="form-control" id="sort_by" name="sort_by">
                            <option value="">Sort By</option>
                            <option value="asset_type_asc">Asset Type (A-Z)</option>
                            <option value="asset_type_desc">Asset Type (Z-A)</option>
                            <option value="asset_id_asc">Asset Id (A-Z)</option>
                            <option value="asset_id_desc">Asset Id (Z-A)</option>
                            <option value="assigned_to_asc">Assigned To (A-Z)</option>
                            <option value="assigned_to_desc">Assigned To (Z-A)</option>
                            <option value="date_to_employee_asc">Date To Employee (A-Z)</option>
                            <option value="date_to_employee_desc">Date To Employee (Z-A)</option>
                            <option value="returned_date_asc">Returned Date (A-Z)</option>
                            <option value="returned_date_desc">Returned Date (Z-A)</option>
                            <option value="notes_asc">Notes (A-Z)</option>
                            <option value="notes_desc">Notes (Z-A)</option>
                            <option value="attachment_asc">Attachment (A-Z)</option>
                            <option value="attachment_desc">Attachment (Z-A)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row ">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="start_date">Start Date:</label>
                                <input type="text" name="start_date" id="filter_date_received" class="form-control" placeholder="START DATE" />
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group text-center">
                                <label for="OR">--OR--</label>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="end_date">End Date:</label>
                                <input type="text" name="end_date" id="filter_returned_date" class="form-control" placeholder="END DATE" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_status"><strong>Status:</strong></label>
                    <select class="form-control" id="filter_status">
                        <option value="">All</option>
                        <option value="assigned">Assigned</option>
                        <option value="returned">Returned</option>
                        <option value="not_in_use">Not In Use</option>
                        <option value="new">New</option>
                    </select>
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-secondary" id="export_csv_button">Download Report</button>
                </div>
                <div class="col-md-2 mt-3">
                  <div class="form-group">
                    <input type="text" name="search" id="data_search" class="form-control" placeholder="Search" />
                </div>
              </div>
            </div>

            <div class="row">
               <table class="table table-striped table-bordered" id="office_asset_register">
                    <thead>
                        <tr>
                          <th>S.No.</th>
                          <th>Asset Type</th>
                          <th>Date Received</th>
                          <th>Returned Date</th>
                          <th>Asset Id</th>
                          <th>Rate</th>
                          <th>Assigned To</th>
                          <th>Status</th>
                          <th>Notes</th>
                          <th>Attachment</th>
                          <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($officeAssets->count() > 0)
                        @foreach ($officeAssets as $officeAsset)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $officeAsset->office_asset_name ?? ''}}</td>
                                <td>{{\Carbon\Carbon::parse($officeAsset->date_to_employee)->format('d-m-Y')}}</td>
                                <td>{{\Carbon\Carbon::parse($officeAsset->returned_date)->format('d-m-Y')}}</td>
                                <td>{{ $officeAsset->assist_code.''.$officeAsset->asset_id ?? ''}}</td>
                                <td>{{ $officeAsset->rate }}</td>
                                <td>{{ $officeAsset->user_name }}</td>
                                <td>{{ $officeAsset->status }}</td>
                                <td>{{ Str::limit($officeAsset->notes,10) }}</td>
                                <td><a href="{{ asset('storage/app/public/officeAssist/' . $officeAsset->attachment) }}" target="_blank">{{ $officeAsset->attachment }}</a></td>
                                <td class="action">
                                    <a href="{{ route('hr.office.asset.register.edit',[$officeAsset->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Office Asset" ><i class="fa fa-pencil"></i></a>
                                    <a href="{{ route('hr.office.asset.register.view',[$officeAsset->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Office Asset"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('hr.office.asset.register.delete',[$officeAsset->id]) }}" class="action-tooltip" onclick="return confirm('Are you sure you want to remove this office asset?');" data-toggle="tooltip" data-placement="top" title="View Office Asset"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                      @else
                          <tr> 
                              <td colspan="9" class="text-center">No office asset Found!</td>
                          </tr>
                      @endif
                    </tbody>
                </table>
                @if($officeAssets->count() > 0)
                  {!! $officeAssets->withQueryString()->links('pagination::bootstrap-5') !!}
                @endif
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
