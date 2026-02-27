@extends('layouts.hr.master.master',['layout'=>'officeAsset'])
@section('title', 'NEO Office Assets List')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Office Assignment</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('hr.asset.assignment.add') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Assets</a>
    </div>
  </div>
</div>

<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="table-responsive mt-3">
            <table id="contract_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>ASSET TYPE</th>
                  <th>ASSET ID</th>
                  <th>STATUS</th>
                  <th>ASSIGNED TO</th>
                  <th>EFFECTIVE DATE</th>
                  <th>NOTES</th>
                  <th>ACTION</th>                 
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