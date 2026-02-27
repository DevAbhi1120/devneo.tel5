@extends('layouts.project_manager.master.master',['layout'=>'expenseClaim'])
@section('title', 'NEO View Expense Claim')
@section('content')
<section class="content expense claim">
   <div class="content-header create expense claim">
      <div class="d-block">
         <div class="float-start pb-2">
            <h3 class="page-title">View Expense Claim</h3>
            <div class="d-inline-block align-items-center">
               <nav>
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                     <li class="breadcrumb-item" aria-current="page"><a href="{{ route('project.manager.expense.claim.list') }}"><i class="fa fa-file-text"></i> Expense Claim List </a></li>
                     <li class="breadcrumb-item active" aria-current="page"></i> View Expense Claim</li>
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
                     <div class="box-body d-flex">
                        <div class="col-lg-12">
                           <div class="row">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="date_of_purchase_edit">Date of Purchase </label>
                                    <input type="text" disabled value="{{ old('date_of_purchase', \Carbon\Carbon::parse($expenseClaim->date_of_purchase)->format('d-m-Y')) }}" id="date_of_purchase_edit" class="form-control" />
                                    @error('date_of_purchase') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label>Submitted By</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                                    <input type="hidden" name="submitted_by" value="{{ auth()->user()->id }}">
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="supplier_id">Supplier Name </label>
                                    <select disabled class="form-select select2 required">
                                          <option value="">Select Supplier</option>
                                          @foreach ($suppliers as $supplier)
                                             <option value="{{ $supplier['id'] }}" {{ old("supplier_id", $expenseClaim['supplier_id']) == $supplier['id'] ? 'selected' : '' }}>{{ $supplier['supplier_name'] }}</option>
                                          @endforeach
                                    </select>
                                    @error('supplier_id') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>
                              @if(isset($expenseClaim['project_id']) && $expenseClaim['project_id'])
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="project_id">Project Number </label>
                                    <select disabled class="form-select select2" required>
                                          <option value="">Select Project Number</option>
                                          @foreach ($projects as $project)
                                             <option value="{{ $project['id'] }}" {{ old("project_id", $expenseClaim['project_id']) == $project['id'] ? 'selected' : '' }}>{{ $project['project_number'] }}</option>
                                          @endforeach
                                    </select>
                                    @error('project_id') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>
                              @endif
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="value_inc_gst">Value (Inc GST) </label>
                                    <input type="text" disabled value="{{ old('value_inc_gst', $expenseClaim->value_inc_gst) }}" id="value_inc_gst" class="form-control" required oninput="calculateExGST()" />
                                    @error('value_inc_gst') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="value_exc_gst">Value (Exc GST) </label>
                                    <input type="text" disabled value="{{ old('value_exc_gst', $expenseClaim->value_exc_gst) }}" id="value_exc_gst" class="form-control" required readonly />
                                    @error('value_exc_gst') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="assigned_to">Assigned To </label>
                                    <select disabled class="form-select select2" required>
                                          <option value="">Select Assigned To</option>
                                          @foreach ($managers as $manager)
                                             <option value="{{ $manager->id }}" {{ old("assigned_to", $expenseClaim->assigned_to) == $manager->id ? 'selected' : '' }}>{{ $manager->name }}</option>
                                          @endforeach
                                    </select>
                                    @error('assigned_to') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4 upload_photo">
                                 <div class="form-group">
                                    <label for="upload_photo">Upload Photo</label>
                                    @if ($expenseClaim->upload_photo)
                                          <div class="mt-2">
                                             <a href="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->upload_photo) }}" target="_blank">
                                                <img src="{{ asset('storage/expanse_claim_file/'.$expenseClaim->user_id.'/'.$expenseClaim->upload_photo) }}" style="max-height: 100px; border: 1px solid #ccc;" />
                                             </a>
                                          </div>
                                    @endif
                                    @error('upload_photo') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="e_signature_upload">E-Signature Upload </label>
                                    @if ($expenseClaim->e_signature_upload)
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
                                    @error('e_signature_upload') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="description">Description of Purchase</label>
                                    <textarea disabled id="description" class="form-control" placeholder="Describe Purchase">{{ old('description', $expenseClaim->description) }}</textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                 </div>
                              </div>
                           </div>
                           @if($expenseClaim->project_id || $expenseClaim->asset_number || $expenseClaim->approved_e_signature_upload)
                           <div class="card-header">
                              <h4 class="card-title">Expense Claim Approval Section</h4>
                           </div>
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="card_detail">Project Number </label>
                                       <select class="form-select select2" disabled id="project_id" required>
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
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="card_detail">Project Code</label>
                                       <input type="text" name="project_code" disabled value="{{ old('project_code', $expenseClaim->project_code) }}"
                                       id="project_code" class="form-control"
                                       readonly />
                                       @if ($errors->has('project_code'))
                                          <span class="text-danger error">{{ $errors->first('project_code') }}</span>
                                       @endif
                                    </div>
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="card_detail">Asset Number </label>
                                       <select class="form-select select2" disabled id="asset_number" required>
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

                                 <div class="col-lg-4 approved_e_signature_upload">
                                    <div class="form-group">
                                       <label for="approved_e_signature_upload">Approved E-Signature Upload</label>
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
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="status">Status </label>
                                       <select disabled id="status" class="form-select" required>
                                          <option value="">Select Status</option>
                                          <option value="0" {{ old("status", $expenseClaim->status) == 0 ? 'selected' : '' }}>Draft</option>
                                          <option value="1" {{ old("status", $expenseClaim->status) == 1 ? 'selected' : '' }}>Pending</option>
                                          <option value="2" {{ old("status", $expenseClaim->status) == 2 ? 'selected' : '' }}>Approved</option>
                                          <option value="3" {{ old("status", $expenseClaim->status) == 3 ? 'selected' : '' }}>To Be Reviewed</option>
                                          <option value="4" {{ old("status", $expenseClaim->status) == 4 ? 'selected' : '' }}>Processed</option>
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
                     </div>
                     <div class="row mt-3 mb-3">
                        <div class="col-lg-12">
                           <div class="text-center">
                              <a class="btn btn-primary" href="{{ route('project.manager.expense.claim.list') }}">Back</a>
                           </div>
                        </div>
                     </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection