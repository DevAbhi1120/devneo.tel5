@extends('layouts.admin.master.master',['layout'=>'HrReport','type'=>'officeAsset'])
@section('title', 'NEO - Show Office Asset Register')
@section('content')
<div class="content-header create office asset register">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title">Show Office Asset Register</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.hr.report.office.index') }}"><i
                     class="fa fa-file-text"></i> Office Asset Register List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Show Asset</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="edit-direct-debit-section">
         <div class="form-group">
               <a class="btn btn-primary" href="{{route('admin.hr.report.office.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content asset">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <div class="box-body">
                <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="asset_type">Asset Type <span class="danger">*</span></label>
                        <select name ="asset_type" id="asset_type" disabled class="form-select">
                            <option value="">Select Asset Type</option>
                            @if($assistTypes)
                                @foreach ($assistTypes as $assistType)
                                    <option value="{{ $assistType['id'] }}" data-assist-code="{{$assistType['asset_code']}}" {{ (isset($officeAssist->asset_type) && $officeAssist->asset_type == $assistType['id']) ? 'selected' : '' }} >{{  $assistType['name'] ?? '' }}</option>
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
                                <div class="col-md-12">
                                    <input type="text" name="asset_id" readonly id="asset_id" placeholder="XXXX XXXX XXXX XXXX XXX" value="{{ $officeAssist->assist_code.''.$officeAssist->asset_id ?? '' }}" maxlength="23" oninput="formatCardNumber(this)" class="form-control" />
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
                        <select name="status" id="status" disabled class="form-select">
                            <option value="">Status</option>
                            <option value="assigned" {{ (isset($officeAssist->status) && $officeAssist->status == 'assigned') ? 'selected' : '' }}>Assigned</option>
                            <option value="returned" {{ (isset($officeAssist->status) && $officeAssist->status == 'returned') ? 'selected' : '' }}>Returned</option>
                            <option value="not_in_use" {{ (isset($officeAssist->status) && $officeAssist->status == 'not_in_use') ? 'selected' : '' }}>Not in Use</option>
                            <option value="new" {{ (isset($officeAssist->status) && $officeAssist->status == 'new') ? 'selected' : '' }}>New</option>
                        </select>
                    </div>
                    @if ($errors->has('status'))
                        <span class="text-danger error">{{ $errors->first('status') }}</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="assigned_to">Assigned To <span class="danger">*</span></label>
                        <select name ="assigned_to" id="assigned_to" disabled class="form-select">
                            <option value="">Assigned To</option>
                            @if($assignedToUsers)
                                @foreach ($assignedToUsers as $assignedToUser)
                                    <option value="{{ $assignedToUser['id'] }}" {{ (isset($officeAssist['assigned_to']) && $officeAssist['assigned_to'] == $assignedToUser['id']) ? 'selected' : '' }}>{{  $assignedToUser['name'] ?? '' }}</option>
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
                        <label for="date_to_employee">Date to Employee <span class="danger">*</span></label>
                        <input type="text" disabled name="date_to_employee" placeholder="dd-mm-yyyy" id="date_to_employee" value="{{ old('date_to_employee', isset($officeAssist->date_to_employee) ? $officeAssist->date_to_employee : '') }}" class="form-control" />
                    </div>
                    @if ($errors->has('date_to_employee'))
                        <span class="text-danger error">{{ $errors->first('date_to_employee') }}</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="rate">Rate</label>
                        <input type="number" name="rate" disabled value="{{ old('date_to_employee', isset($officeAssist->rate) ? $officeAssist->rate : '') }}" placeholder="Rate" id="rate" class="form-control" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                            <label for="supporting_attachment">Attachment </label>
                            @if (isset($officeAssist->attachment) && $officeAssist->attachment)
                            <div class="mt-3">
                                <a href="{{ asset('storage/app/public/officeAssist/' . $officeAssist->attachment) }}" target="_blank">View Attachment</a>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea rows="4" name="notes" disabled id="notes" class="form-control" placeholder="Type... ">{{isset($officeAssist->notes) && $officeAssist->notes ? $officeAssist->notes : ''}}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<script>
    $dateToEmployee = \Carbon\Carbon::parse($officeAssist->date_to_employee)->format('d-m-Y');
</script>
@endsection