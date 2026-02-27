@extends('layouts.supervisor.master.master',['layout'=>'docket'])
@section('title', 'NEO - Add Docket')
@section('content')
<div class="content-header create docket">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Docket</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('supervisor.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('supervisor.docket.index') }}"><i class="fa fa-file-text"></i> Docket List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Docket</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <form class="form" name="docket-add" method="post" action="{{ route('docket.supervisor.store') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_number">Docket Number <span class="danger">*</span></label>
                           <input type="text" name="docket_number" id="docket_number" placeholder="Enter docket number" class="form-control" value="{{ old('docket_number') }}" />
                           @if ($errors->has('docket_number'))
                              <span class="text-danger error">{{ $errors->first('docket_number') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_date">Docket Date <span class="danger">*</span></label>
                           <input type="text" name="docket_date" id="docket_date" placeholder="dd-mm-yyyy" class="form-control"  value="{{ old('docket_date') }}" />
                           @if ($errors->has('docket_date'))
                              <span class="text-danger error">{{ $errors->first('docket_date') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                           <label for="supplier">Supplier <span class="danger">*</span></label>
                           <select name ="supplier" id="supplier" class="form-select">
                              <option value="">Select Supplier</option>
                              @if($suppliers)
                                 @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier['id'] }}">{{  $supplier['name'] ?? '' }}</option>
                                 @endforeach
                              @endif
                           </select>
                           @if ($errors->has('supplier'))
                              <span class="text-danger error">{{ $errors->first('supplier') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="submitted_date">Submitted Date <span class="danger">*</span></label>
                           <input type="text" name="submitted_date" id="submitted_date" placeholder="dd-mm-yyyy" class="form-control" value="{{ old('submitted_date') }}" />
                           @if ($errors->has('submitted_date'))
                              <span class="text-danger error">{{ $errors->first('submitted_date') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="job_code">COST CODE <span class="danger">*</span></label>
                           <select name ="job_code" id="job_code" class="form-select">
                              <option value="">Select Cost Code</option>
                              @if($job_codes)
                                 @foreach ($job_codes as $code)
                                    <option value="{{ $code->value }}">{{  $code->label ?? '' }}</option>
                                 @endforeach
                              @endif
                           </select>
                           @if ($errors->has('job_code'))
                              <span class="text-danger error">{{ $errors->first('job_code') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="sub_contractor">CARTAGE PROVIDER  <span class="danger">*</span></label>
                           <select name ="sub_contractor" id="sub_contractor" class="form-select">
                              <option value="">Select Cartage Provider</option>
                              @if($subcontractors)
                                 @foreach ($subcontractors as $subcontractor)
                                    @if($subcontractor->sub_business_name->name == 'Other' || $subcontractor->sub_business_name->name == 'other')
                                       <option value="{{ $subcontractor->id }}">{{ $subcontractor->business_name_other ?? '' }}</option>
                                    @else
                                       <option value="{{ $subcontractor->id }}">{{ $subcontractor->sub_business_name->name ?? '' }}</option>
                                    @endif
                                 @endforeach
                              @endif
                           </select>
                           @if ($errors->has('sub_contractor'))
                              <span class="text-danger error">{{ $errors->first('sub_contractor') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="category">Category<span class="danger">*</span></label>
                           <select name ="category" id="category" class="form-select">
                              <option value="">Select Category</option>
                              <option value="Wet Hire">Wet Hire</option>
                              <option value="Cartage">Cartage</option>
                              <option value="Plant Shift">Plant Shift</option>
                              <option value="Quarry materials">Quarry materials</option>
                              <option value="Other materials">Other materials</option>
                              <option value="Subcontractor">Subcontractor</option>
                              <option value="Delivery Note">Delivery Note</option>                             
                           </select>
                           @if ($errors->has('category'))
                              <span class="text-danger error">{{ $errors->first('category') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="manager">Assigned To<span class="danger">*</span></label>
                           <select name ="manager_id" id="manager" class="form-select">
                              <option value="">Select Manager</option>
                              @if($managers)
                                 @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}">{{  $manager->name ?? '' }}</option>
                                 @endforeach
                              @endif
                           </select>
                           @if ($errors->has('manager_id'))
                              <span class="text-danger error">{{ $errors->first('manager_id') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_file">Upload Photo (Png,Jpg,Jpeg) <span class="danger">*</span></label>
                           <input type="file" id="docket_file" name="docket_file[]" class="form-control dropify" multiple accept="image/*" />
                        </div>
                        @if ($errors->has('docket_file'))
                           <span class="text-danger error">{{ $errors->first('docket_file') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="e_signature_file">E-Signature File (Png,Jpg,Jpeg,Pdf) <span class="danger">*</span></label>
                           <input type="file" id="e_signature_file" name="e_signature_file" class="form-control dropify"
                                 accept="image/jpg, image/jpeg, image/png, application/pdf" />
                        </div>
                        @if ($errors->has('e_signature_file'))
                           <span class="text-danger error">{{ $errors->first('e_signature_file') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="notes">Notes</label>
                           <textarea rows="4" name="notes" id="notes" class="form-control" placeholder="Type... ">{{ old('notes') }}</textarea>
                        </div>
                     </div>
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="is_invoice">Add Invoice <span class="danger">*</span></label><br>

                           <div class="d-flex align-items-center">
                              <div class="me-2">
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice" value="1" {{ old('is_invoice') == '1' ? 'checked' : '' }} autocomplete="off" />
                                 <label for="is_invoice" style="padding-left: 23px !important;" class="pe-1">YES</label>
                              </div>

                              <div>
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice_2" value="0" {{ old('is_invoice') == '0' ? 'checked' : '' }} autocomplete="off" />
                                 <label for="is_invoice_2" style="padding-left: 23px !important;" class="pe-1">NO</label>
                              </div>
                           </div>
                        </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"></label>
                     </div>
                     <!-- <div class="col-md-12">
                        <div class="form-group">
                           <label for="is_invoice">Add Invoice  <span class="danger">*</span></label>

                           <input  type="checkbox" class="form-control ps-2" name="is_invoice" id="is_invoice" value="1" {{ old('is_invoice') == '1' ? 'checked' : '' }} />
                           <label for="is_invoice" class="pe-1">YES</label>
                           <input  type="checkbox" class="form-control" name="is_invoice" id="is_invoice_2" value="0" {{ old('is_invoice') == '0' ? 'checked' : '' }} />
                           <label for="is_invoice_2" class="pe-1"> NO</label>
                        </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"> </label>
                     </div> -->
                  </div>
               </div>
               <div class="box-footer d-flex justify-content-center">
                  <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT FOR APPROVAL" />
               </div>
            </form>
         </div>
      </div>
   </div>
</section>
@endsection