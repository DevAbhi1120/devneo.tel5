@extends('layouts.hr.master.master',['layout'=>'officeAsset'])
@section('title', 'NEO Create Office Asset')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="content-header create office asset register">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Office Asset Register</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.hr.report.office.index') }}"><i
                     class="fa fa-file-text"></i> Office Asset Register List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Office Asset</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="add-direct-debit-section">
         <div class="form-group">
               <a class="btn btn-primary" href="{{route('admin.hr.report.office.index')}}" alt="Back">Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content asset">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <form class="form" name="office-asset" id="office-asset" method="post" action="{{ route('admin.hr.report.office.store') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="asset_type">Asset Type <span class="danger">*</span></label>
                            <select name ="asset_type" id="asset_type" class="form-select">
                              <option value="">Select Asset Type</option>
                                @if($assistTypes)
                                    @foreach ($assistTypes as $assistType)
                                        <option value="{{ $assistType['id'] }}" data-assist-code="{{$assistType['asset_code']}}">{{  $assistType['name'] ?? '' }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if ($errors->has('asset_type'))
                            <span class="text-danger error">{{ $errors->first('asset_type') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="asset_id">Asset Id <span class="danger">*</span></label>
                            <div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <input type="text" name="assist_code" id="assist_code" class="form-control d-none" style="width: 150px;" />
                                    </div>
                                    <div class="col-md-12">
                                        <input type="text" name="asset_id" id="asset_id" placeholder="XXXX XXXX XXXX XXXX XXX" maxlength="23" oninput="formatCardNumber(this)" class="form-control" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($errors->has('asset_id'))
                            <span class="text-danger error">{{ $errors->first('asset_id') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                           <label for="status">Status <span class="danger">*</span></label>
                           <select name ="status" id="status" class="form-select">
                                <option value="">Status</option>
                                <option value="assigned">Assigned</option>
                                <option value="returned">Returned</option>
                                <option value="not_in_use">Not in Use</option>
                                <option value="new">New</option>
                          </select>
                        </div>
                        @if ($errors->has('status'))
                            <span class="text-danger error">{{ $errors->first('status') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="assigned_to">Assigned To <span class="danger">*</span></label>
                            <select name ="assigned_to" id="assigned_to" class="form-select">
                              <option value="">Assigned To</option>
                                @if($assignedToUsers)
                                    @foreach ($assignedToUsers as $assignedToUser)
                                        <option value="{{ $assignedToUser['id'] }}">{{  $assignedToUser['name'] ?? '' }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if ($errors->has('assigned_to'))
                            <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                           <label for="date_to_employee">Date Received <span class="danger">*</span></label>
                           <input type="text" name="date_to_employee" placeholder="dd-mm-yyyy" id="date_to_employee" class="form-control" />
                        </div>
                        @if ($errors->has('date_to_employee'))
                            <span class="text-danger error">{{ $errors->first('date_to_employee') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                           <label for="returned_date">Date Returned <span class="danger">*</span></label>
                           <input type="text" name="returned_date" placeholder="dd-mm-yyyy" id="returned_date" class="form-control" />
                        </div>
                        @if ($errors->has('returned_date'))
                            <span class="text-danger error">{{ $errors->first('returned_date') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                           <label for="rate">Rate</label>
                           <input type="number" name="rate" placeholder="Rate" id="rate" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                              <div class="form-group">
                                 <label for="supporting_attachment">Upload Attachment </label>
                                 <input type="file" id="supporting_attachment" name="supporting_attachment" class="form-control" multiple />
                              </div>
                              @if ($errors->has('supporting_attachment'))
                                 <span class="text-danger error">{{ $errors->first('supporting_attachment') }}</span>
                              @endif
                        </div>
                     </div>
                    <div class="col-md-12">
                        <div class="form-group">
                           <label for="notes">Notes</label>
                           <textarea rows="4" name="notes" id="notes" class="form-control" placeholder="Type... "></textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <input type="submit" class="btn btn-primary" value="Add Office Asset"/>
                </div>
            </form>
        </div>
    </div>
</div>
</section>
@include('hr.assetAssignment.modal.show_confimation')
@endsection

<script>
	var url="{{ route('hr.get.all.employees') }}";
   var checkEmployeeAssign="{{ route('hr.check.asset.assignment') }}";
   
</script>