@extends('layouts.project_manager.master.master',['layout'=>'expenseClaim'])
@section('title', 'NEO Edit Expense Claim')
@section('content')
<style>
   .form-check-label {
      font-size: 12px;
      margin-left: 4px;
   }

   thead th {
      font-size: 14px;
      padding: 10px 8px;
   }
</style>
@php
   $isOwner = Auth::id() == $expenseClaim->user_id;
   $isAssignedTo = Auth::id() == $expenseClaim->assigned_to;
@endphp

<section class="content expense claim">
   <div class="content-header create expense claim">
   </div>

   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <form name="expense_claim" class="expense_claim_approved" id="expense_claim" method="post" action="{{ route('project.manager.expense.claim.update', $expenseClaim->id) }}" enctype="multipart/form-data">
                     @csrf
                     <div class="box-body d-flex px-0">
                        <div class="col-lg-12">
                           <div class="row">
                              <div class="card">
                                 <div class="card-header">
                                    <h4 class="card-title">Expense Claim Details</h4>
                                 </div>
                                 <div class="card-body">
                                    <div class="row">
                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Date of Purchase <span class="danger">*</span></label>
                                             <input type="text" name="date_of_purchase"
                                                value="{{ old('date_of_purchase', \Carbon\Carbon::parse($expenseClaim->date_of_purchase)->format('d-m-Y')) }}"
                                                id="date_of_purchase_edit"
                                                class="form-control"
                                                placeholder="Date of Purchase"
                                                {{ !$isOwner ? 'disabled' : '' }} required />
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Submitted By<span class="danger">*</span></label>
                                             <input type="text" class="form-control" value="{{ $expenseClaim->submited_by->name }}" disabled>
                                             <!-- <input type="hidden" name="submitted_by" value="{{ $expenseClaim->user_id }}"> -->
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Name <span class="danger">*</span></label>
                                             <select name="supplier_id" class="form-select select2" {{ !$isOwner ? 'disabled' : '' }} required>
                                                <option value="">Select Supplier</option>
                                                @foreach ($suppliers as $supplier)
                                                   <option value="{{ $supplier->id }}"
                                                      {{ old('supplier_id', $expenseClaim->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                      {{ $supplier->supplier_name }}
                                                   </option>
                                                @endforeach
                                             </select>
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Value (Inc GST) <span class="danger">*</span></label>
                                             <input type="text" name="value_inc_gst"
                                                value="{{ old('value_inc_gst', $expenseClaim->value_inc_gst) }}"
                                                id="value_inc_gst" class="form-control"
                                                {{ !$isOwner ? 'readonly' : '' }} required oninput="calculateExGST()" />
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Value (Exc GST) <span class="danger">*</span></label>
                                             <input type="text" name="value_exc_gst"
                                                value="{{ old('value_exc_gst', $expenseClaim->value_exc_gst) }}"
                                                id="value_exc_gst" class="form-control"
                                                readonly />
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Assigned To <span class="danger">*</span></label>
                                             <select name="assigned_to" class="form-select select2" {{ !$isOwner ? 'disabled' : '' }} required>
                                                <option value="">Select Assigned To</option>
                                                @foreach ($managers as $manager)
                                                   <option value="{{ $manager->id }}"
                                                      {{ old('assigned_to', $expenseClaim->assigned_to) == $manager->id ? 'selected' : '' }}>
                                                      {{ $manager->name }}
                                                   </option>
                                                @endforeach
                                             </select>
                                          </div>
                                       </div>

                                       <div class="col-lg-4 upload_photo">
                                          <div class="form-group">
                                             <label>Upload Photo (jpg, jpeg, png, webp, gif) <span class="danger">*</span></label>
                                             @if($isOwner)
                                                <input type="file" name="upload_photo" id="upload_photo" class="form-control" accept="image/*" />
                                             @endif
                                             @if (!empty($expenseClaim->upload_photo))
                                                <div class="mt-2">
                                                   <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->upload_photo) }}" target="_blank">
                                                      <img src="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->upload_photo) }}"
                                                         style="max-height: 100px; border: 1px solid #ccc;" />
                                                   </a>
                                                </div>
                                             @endif
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>E-Signature Upload <span class="danger">*</span></label>
                                             @if($isOwner)
                                                <input type="file" name="e_signature_upload" class="form-control" id="e_signature_upload" />
                                             @endif
                                             @if (!empty($expenseClaim->e_signature_upload))
                                                <div class="mt-2">
                                                   <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->e_signature_upload) }}" target="_blank">
                                                      @if(Str::endsWith($expenseClaim->e_signature_upload, ['.jpg', '.jpeg', '.png']))
                                                         <img src="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->e_signature_upload) }}" style="max-height: 100px; border: 1px solid #ccc;" />
                                                      @else
                                                         <span>📄 View File</span>
                                                      @endif
                                                   </a>
                                                </div>
                                             @endif
                                          </div>
                                       </div>

                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label>Description of Purchase <span class="danger">*</span></label>
                                             <textarea name="description" class="form-control" placeholder="Description"
                                                {{ !$isOwner ? 'readonly' : '' }}>{{ old('description', $expenseClaim->description) }}</textarea>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              @if($isAssignedTo)
                                 <div class="card-header">
                                    <h4 class="card-title">Expense Claim Approval Section</h4>
                                 </div>
                                 <div class="card-body">
                                    <div class="row">
                                       <!-- Existing Project Number -->
                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label for="card_detail">Project Number <span class="danger">*</span></label>
                                             <select class="form-select select2" name="project_id" id="project_id" required>
                                                <option value="">Select Project Number</option>
                                                @foreach ($projects as $project)
                                                   <option 
                                                      value="{{ $project['id'] }}" 
                                                      data-code="{{ $project['project_code_id'] ?? '' }}"
                                                      {{ old("project_id", $expenseClaim->project_id) == $project['id'] ? 'selected' : '' }}>
                                                      {{ $project['project_number'] }}
                                                   </option>
                                                @endforeach
                                             </select>
                                             @if ($errors->has('project_id'))
                                                <span class="text-danger error">{{ $errors->first('project_id') }}</span>
                                             @endif
                                          </div>
                                       </div>

                                       <!-- Existing Project Code -->
                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label for="card_detail">Project Code</label>
                                             <input type="text" name="project_code"
                                                value="{{ old('project_code', $expenseClaim->project_code) }}"
                                                id="project_code" placeholder="Project Code" class="form-control" readonly />
                                             @if ($errors->has('project_code'))
                                                <span class="text-danger error">{{ $errors->first('project_code') }}</span>
                                             @endif
                                          </div>
                                       </div>

                                       <!-- Existing Asset Number -->
                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label for="card_detail">Asset Number/Office Code <span class="danger">*</span></label>
                                             <select class="form-select select2" name="asset_number" id="asset_number" required>
                                                <option value="">Select Asset Number</option>
                                                @if($assets)
                                                   @foreach ($assets as $asset)
                                                      @if (!empty($asset['asset_number']))
                                                         <option value="{{ $asset['id'] }}" {{ old("asset_number", $expenseClaim->asset_number) == $asset['id'] ? 'selected' : '' }}>
                                                            {{ $asset['asset_number'] }}
                                                         </option>
                                                      @endif
                                                   @endforeach
                                                @endif
                                             </select>
                                             @if ($errors->has('asset_number'))
                                                <span class="text-danger error">{{ $errors->first('asset_number') }}</span>
                                             @endif
                                          </div>
                                       </div>

                                       <!-- Existing Approved E-Signature Upload -->
                                       <div class="col-lg-4 approved_e_signature_upload">
                                          <div class="form-group">
                                             <label for="approved_e_signature_upload">Approved E-Signature Upload <span class="danger">*</span></label>
                                             <input type="file" 
                                                name="approved_e_signature_upload" 
                                                id="approved_e_signature_upload" 
                                                class="form-control" {{ empty($expenseClaim->approved_e_signature_upload) ? 'required' : '' }} />
                                             <label id="approved_e_signature_upload-error" class="error" for="approved_e_signature_upload"></label>
                                             @if ($errors->has('approved_e_signature_upload'))
                                                <span class="text-danger error">{{ $errors->first('approved_e_signature_upload') }}</span>
                                             @endif
                                             @if (!empty($expenseClaim->approved_e_signature_upload))
                                                <div class="mt-2">
                                                   <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->approved_e_signature_upload) }}" target="_blank">
                                                      @if(Str::endsWith($expenseClaim->approved_e_signature_upload, ['.jpg', '.jpeg', '.png']))
                                                         <img src="{{ asset('storage/expanse_claim_file/'.$expenseClaim->approved_e_signature_upload) }}" style="max-height: 100px; border: 1px solid #ccc;" />
                                                      @else
                                                         📄 View File
                                                      @endif
                                                   </a>
                                                </div>
                                             @endif
                                          </div>
                                       </div>

                                       <!-- ✅ New Status Select -->
                                       <div class="col-lg-4">
                                          <div class="form-group">
                                             <label for="status">Status <span class="danger">*</span></label>
                                             <select name="status" id="status" class="form-select" required>
                                                <option value="">Select Status</option>
                                                <option value="4" {{ old("status", $expenseClaim->status) == 4 ? 'selected' : '' }}>Approved</option>
                                                <option value="5" {{ old("status", $expenseClaim->status) == 5 ? 'selected' : '' }}>Rejected</option>
                                             </select>
                                             @if ($errors->has('status'))
                                                <span class="text-danger error">{{ $errors->first('status') }}</span>
                                             @endif
                                          </div>
                                       </div>
                                    </div>
                                 </div>

                              @endif
                              </div>
                              @if(!$isOwner)
                              <div class="col-12 text-center mt-3">
                                 <input type="submit" id="statusButton" name="submit" value="APPROVED FOR PAYMENT" class="btn btn-primary" />
                              </div>
                              @else
                              <div class="col-12 text-center mt-3">
                                 <input type="submit" name="submit" value="UPDATE" class="btn btn-primary" />
                              </div>
                              @endif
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
   document.addEventListener("DOMContentLoaded", function () {
      const statusSelect = document.getElementById("status");
      const statusButton = document.getElementById("statusButton");

      function updateButton() {
         if (statusSelect.value === "4") {
            statusButton.value = "APPROVED FOR PAYMENT";
            statusButton.classList.remove("btn-danger");
            statusButton.classList.add("btn-primary");
         } else if (statusSelect.value === "5") {
            statusButton.value = "REJECTED";
            statusButton.classList.remove("btn-primary");
            statusButton.classList.add("btn-danger");
         } else {
            statusButton.value = "SUBMIT";
            statusButton.classList.remove("btn-danger", "btn-primary");
            statusButton.classList.add("btn-secondary");
         }
      }

      // Initial load
      updateButton();

      // On change
      statusSelect.addEventListener("change", updateButton);
   });
</script>
@endsection