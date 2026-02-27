<?php
    use Illuminate\Support\Carbon;
?>
@extends('layouts.field.master.master',['layout'=>'expenseClaim'])
@section('title', 'NEO Edit Expense Claim')
@section('content')
<style>
   .form-check-label {
      font-size: 12px;
      margin-left: 4px;
   },

   thead th {
      font-size: 14px;
      padding: 10px 8px;
   }
</style>
<section class="content expense claim">
   <div class="content-header create expense claim">
      <div class="d-block">
         <div class="float-start pb-2">
            <h3 class="page-title">Update Expense Claim</h3>
            <div class="d-inline-block align-items-center">
               <nav>
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                     <li class="breadcrumb-item" aria-current="page"><a href="{{ route('dashboard') }}"><i class="mdi mdi-view-dashboard"></i> Dashboard</a></li>
                     <li class="breadcrumb-item" aria-current="page"><a href="{{ route('expense.claim.user.list') }}"><i class="fa fa-file-text"></i> Expense Claim List </a></li>
                     <li class="breadcrumb-item active" aria-current="page"></i>Update Expense Claim</li>
                  </ol>
               </nav>
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <form name="expense_claim" class="expense_claim_edit" id="expense_claim" method="post" action="{{ route('expense.claim.user.update', $expenseClaim->id) }}" enctype="multipart/form-data">
                     @csrf
                     <div class="box-body d-flex px-0">
                        <div class="col-lg-12">
                           <div class="row">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="date_of_purchase_edit">Date of Purchase <span class="danger">*</span></label>
                                    <input type="text" name="date_of_purchase" value="{{old('date_of_purchase',\Carbon\Carbon::parse($expenseClaim->date_of_purchase)->format('d-m-Y'))}}" id="date_of_purchase_edit" class="form-control" required placeholder="Date of Purchase" />
                                 </div>
                                 @if ($errors->has('date_of_purchase'))
                                    <span class="text-danger error">{{ $errors->first('date_of_purchase') }}</span>
                                 @endif
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Submitted By<span class="danger">*</span></label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                                    <input type="hidden" name="submitted_by" value="{{ auth()->user()->id }}">
                                </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="supplier_id">Supplier Name <span class="danger">*</span></label>
                                    <select name="supplier_id" id="supplier_id" class="form-select select2 required">
                                       <option value="">Select Supplier</option>
                                        @if($suppliers)
                                          @foreach ($suppliers as $supplier)
                                             <option value="{{ $supplier->id }}" {{ old("supplier_id",$expenseClaim->supplier_id) == $supplier['id'] ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                                          @endforeach
                                        @endif
                                    </select>
                                 </div>
                                 @if ($errors->has('supplier_id'))
                                    <span class="text-danger error">{{ $errors->first('supplier_id') }}</span>
                                 @endif
                              </div>
                              
                              {{-- <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="card_detail">Project Number <span class="danger">*</span></label>
                                    <select class="form-select select2" name="project_id" id="project_id"  required>
                                       <option value="">Select Project Number</option>
                                       @if($projects)
                                         @foreach ($projects as $project)
                                             <option value="{{ $project['id'] }}" {{ old("project_id",$expenseClaim->project_id) == $project['id'] ? 'selected' : '' }}>{{ $project['project_number'] }}</option>
                                         @endforeach
                                       @endif
                                    </select>
                                    @if ($errors->has('project_id'))
                                       <span class="text-danger error">{{ $errors->first('project_id') }}</span>
                                    @endif
                              </div>
                           </div> --}}
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="value_inc_gst">Value (Inc GST) <span class="danger">*</span></label>
                                 <input type="text" name="value_inc_gst" value="{{ old('value_inc_gst', isset($expenseClaim->value_inc_gst) && $expenseClaim->value_inc_gst ? $expenseClaim->value_inc_gst : '') }}" id="value_inc_gst" class="form-control" required placeholder="Value Inc GST" oninput="calculateExGST()" />
                              </div>
                              @if ($errors->has('value_inc_gst'))
                                 <span class="text-danger error">{{ $errors->first('value_inc_gst') }}</span>
                              @endif
                           </div>

                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="value_exc_gst">Value (Exc GST) <span class="danger">*</span></label>
                                 <input type="text" name="value_exc_gst" value="{{ old('value_exc_gst', isset($expenseClaim->value_exc_gst) && $expenseClaim->value_exc_gst ? $expenseClaim->value_exc_gst : '') }}" id="value_exc_gst" class="form-control" required readonly placeholder="Excluding GST" />
                              </div>
                              @if ($errors->has('value_exc_gst'))
                                 <span class="text-danger error">{{ $errors->first('value_exc_gst') }}</span>
                              @endif
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="assigned_to">Assigned To <span class="danger">*</span></label>
                                 <select name="assigned_to" id="assigned_to" class="form-select select2" required>
                                    <option value="">Select Assigned To</option>
                                       @if($managers)
                                       @foreach ($managers as $manager)
                                          <option value="{{ $manager->id }}" {{ old("assigned_to",$expenseClaim->assigned_to) == $manager['id'] ? 'selected' : '' }}>{{ $manager->name }}</option>
                                       @endforeach
                                       @endif
                                 </select>
                              </div>
                              @if ($errors->has('assigned_to'))
                                 <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>
                              @endif
                           </div>
                           
                           {{-- <div class="col-lg-4 upload_photo">
                              <div class="form-group">
                                 <label for="upload_photo">Upload Photo <span class="danger">*</span></label>
                                 <input type="file" name="upload_photo" id="upload_photo" class="form-control" accept="image/*" />
                                 <label id="upload_photo-error" class="error" for="upload_photo"></label>
                                 @if (!empty($expenseClaim->upload_photo))
                                       <div class="mt-2">
                                          <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'. $expenseClaim->upload_photo) }}" target="_blank">
                                             <img src="{{ asset('storage/expanse_claim_file/' . $expenseClaim->user_id . '/' . $expenseClaim->upload_photo) }}"
                                             style="max-height: 100px; border: 1px solid #ccc;" />
                                          </a>
                                       </div>
                                 @endif
                              </div>
                              @if ($errors->has('upload_photo'))
                                 <span class="text-danger error">{{ $errors->first('upload_photo') }}</span>
                              @endif
                           </div> --}}
                           <div class="col-lg-4 upload_photo">
                              <div class="form-group">
                                 <label for="upload_photo">Upload Photo  (jpg, jpeg, png, webp, gif) <span class="danger">*</span></label>
                                 <input type="file" name="upload_photo" id="upload_photo" class="form-control dropify" accept="image/*" data-default-file="{{ !empty($expenseClaim->upload_photo) ? asset('storage/expanse_claim_file/' . $expenseClaim->user_id . '/' . $expenseClaim->upload_photo) : '' }}">

                                 @if (!empty($expenseClaim->upload_photo))
                                       <div class="mt-2">
                                          <a href="{{ asset('storage/expanse_claim_file/' . $expenseClaim->user_id . '/' . $expenseClaim->upload_photo) }}" target="_blank">
                                             <img src="{{ asset('storage/expanse_claim_file/' . $expenseClaim->user_id . '/' . $expenseClaim->upload_photo) }}"
                                                   style="max-height: 100px; border: 1px solid #ccc;" />
                                          </a>
                                       </div>
                                 @endif
                              </div>
                           </div>   
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="e_signature_upload">E-Signature Upload <span class="danger">*</span></label>
                                 <input type="file" name="e_signature_upload" id="e_signature_upload" class="form-control dropify" data-default-file="{{ !empty($expenseClaim->e_signature_upload) ? asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->e_signature_upload) : '' }}" />
                                 <label id="e_signature_upload-error" class="error" for="e_signature_upload"></label>

                                 @if (!empty($expenseClaim->e_signature_upload))
                                    <div class="mt-2">
                                       <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'. $expenseClaim->e_signature_upload) }}" target="_blank">
                                          @if(Str::endsWith($expenseClaim->e_signature_upload, ['.jpg', '.jpeg', '.png']))
                                                <img src="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id . '/'.$expenseClaim->e_signature_upload) }}" style="max-height: 100px; border: 1px solid #ccc;" />
                                          @else
                                                <span>📄 View File</span>
                                          @endif
                                       </a>
                                    </div>
                                 @endif
                              </div>
                              @if ($errors->has('e_signature_upload'))
                                 <span class="text-danger error">{{ $errors->first('e_signature_upload') }}</span>
                              @endif
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="description">Description of Purchase <span class="danger">*</span></label>
                                 <textarea type="text" name="description" id="description" class="form-control" placeholder="Description of Purchase">{{isset($expenseClaim->description) && $expenseClaim->description ? $expenseClaim->description : ''}}</textarea>
                              </div>
                              @if ($errors->has('description'))
                                 <span class="text-danger error">{{ $errors->first('description') }}</span>
                              @endif
                           </div>
                           <div class="row mb-1">
                              <div class="form-group text-center">
                                 <input type="submit" name="submit" id="submit" value="UPDATE" class="btn btn-primary" />
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<script>
   const hasESignature = {{ !empty($expenseClaim->e_signature_upload) ? 'true' : 'false' }};
   const hasUploadPhoto = {{ !empty($expenseClaim->upload_photo) ? 'true' : 'false' }};
</script>
@endsection