@extends('layouts.hr.master.master',['layout'=>'officeAsset'])
@section('title', 'NEO Office Assets List')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Office Assets</h3>
    </div>
    <div class="float-end">
      <a class="btn btn-secondary" href="{{ route('admin.office.assets.download') }}" alt="Asset Export"><i class="fa-solid fa-download"></i> DOWNLOAD OFFICE ASSETS</a>
      <a href="{{ route('hr.office.asset.register.add') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Assets</a>
    </div>
  </div>
</div>

<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="table-responsive mt-3">
              <label for=""><strong>Filters:</strong></label> 
              <form action="{{ route('hr.office.asset.register.list') }}" method="GET">     
                <div class="row mb-3" style="border: solid 1px #d1d3e0; padding: 15px;">                 
                  <div class="col-md-2">
                      <label for="asset_type">Asset Type:</label>
                      <select name="asset_type" class="form-control">
                          <option value="">Select Status</option>
                          @foreach($assetsTypes as $type)
                            <option value="{{ $type->id }}" {{ request('asset_type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                          @endforeach
                      </select>                  
                  </div> 
                  <div class="col-md-2">
                      <label for="asset_id">Asset Id:</label>
                      <input type="text" name="asset_id" id="asset_id" class="form-control" value="{{ request('asset_id') }}">               
                  </div>  
                  <div class="col-md-2">
                      <label for="status">Status:</label>
                      <select name="status" class="form-control">
                          <option value="">Select Type</option>
                          <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                          <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                          <option value="not_in_use" {{ request('status') == 'not_in_use' ? 'selected' : '' }}>Assigned</option>
                          <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Returned</option>
                      </select>                  
                  </div> 
                  <div class="col-md-2">
                      <label for="recieve_date">Date Recieved:</label>
                      <input type="date" name="recieve_date" class="form-control" id="recieve_date" value="{{ request('recieve_date') }}">
                  </div> 
                  <div class="col-md-2">
                      <label for="return_date">Date Returned:</label>
                      <input type="date" name="return_date" class="form-control" id="return_date" value="{{ request('return_date') }}">
                  </div>             
                  
                  <div class="col-md-2">
                      <button type="submit" class="btn btn-primary mt-4">Filter</button>
                      <a href="{{ route('hr.office.asset.register.list') }}"><button type="button" class="btn btn-secondary mt-4">Reset</button></a>
                  </div>
                </div>
              </form>
            <table id="contract_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Asset type</th>
                    <th>Asset id</th>
                    <th>Status</th>
                    <th>Assigned to</th>
                    <th>Date received</th>
                    <th>Date returned</th>
                    <th>Notes</th>
                    <th>Action</th>          
                </tr>
              </thead>
              <tbody> 
                @if($office_assets)
                  @foreach($office_assets as $value)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $value->officeAssetType->name }}</td>
                      <td>{{ $value->asset_id }}</td>
                      <td class="text-center">
                        @if($value->status == 'new')
                          <span class="pending">NEW</span>
                        @elseif($value->status == 'assigned')
                          <span class="assigned">ASSIGNED</span>
                        @elseif($value->status == 'returned')
                          <span class="returned">RETURNED</span>
                        @else
                          <span class="not_in_use">NOT IN USE</span>
                        @endif
                      </td>
                      <td>{{ $value->employee_name }}</td>
                      <td>{{ $value->date_to_employee }}</td>
                      <td>{{ date('d-m-Y',strtotime($value->returned_date)) }}</td> 
                      <!-- <td>{{ $value->date_to_employee }}</td> -->
                      <td>{{ $value->notes }}</td>                  
                      <td class="action">
                            <a href="{{ route('hr.edit.office.asset',[$value->id] ) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Asset" ><i class="fa fa-pencil"></i></a>                           
                      </td> 
                    </tr>
                  @endforeach
                @else
                  <tr> <td colspan="9">No Induction Found!</td></tr>
                @endif 
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
@endsection
<script>
  var getDataUrl="";
</script>