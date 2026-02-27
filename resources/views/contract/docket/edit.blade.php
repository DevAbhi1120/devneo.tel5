@extends('layouts.contract.master.master',['layout'=>'docket'])
@section('title', 'NEO - Edit Docket')
@section('content')
<div class="content-header edit docket">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Docket</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('contract.docket.index') }}"><i class="fa fa-file-text"></i> Docket List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Docket</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<section class="content edit">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <form class="form" name="docket-edit" method="post" action="{{ route('docket.contract.update',[$docket->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_number">Docket Number <span class="danger">*</span></label>
                           <input type="text" name="docket_number" id="docket_number" placeholder="Enter docket number" class="form-control" value="{{ $docket->docket_number }}"/>
                           @if ($errors->has('docket_number'))
                              <span class="text-danger error">{{ $errors->first('docket_number') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_date">Docket Date <span class="danger">*</span></label>
                           <input type="text" class="form-control"  name="docket_date" placeholder="dd-mm-yyyy" id="docket_date"  value="{{  \Carbon\Carbon::parse($docket->docket_date)->format('d-m-Y')  }}" placeholder="Docket Date" readonly/>
                        </div>
                        @if ($errors->has('docket_date'))
                           <span class="text-danger error">{{ $errors->first('docket_date') }}</span>
                        @endif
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
                                    <option value="{{ $supplier['id'] }}" @if($supplier['id'] == $docket->supplier) selected @endif> {{ $supplier['name'] ?? '' }} </option> 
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
                           <input type="text" name="submitted_date" id="submitted_date" placeholder="dd-mm-yyyy" class="form-control" value="{{ $docket->submitted_date }}" />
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
                                    <option value="{{ $code->value }}" @if($code->value == $docket->job_code) selected @endif>{{  $code->label ?? '' }}</option>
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
                           <label for="sub_contractor">CARTAGE PROVIDER <span class="danger">*</span></label>
                           <select name ="sub_contractor" id="sub_contractor" class="form-select">
                              <option value="">Select Cartage Provider</option>
                              @if($subcontractors)
                                 @foreach ($subcontractors as $subcontractor)
                                    @if($subcontractor->sub_business_name->name == 'Other' || $subcontractor->sub_business_name->name == 'other')
                                       <option value="{{ $subcontractor->id }}"@if($subcontractor->id == $docket->sub_contractor) selected @endif>{{ $subcontractor->business_name_other ?? '' }}</option>
                                    @else
                                       <option value="{{ $subcontractor->id }}"@if($subcontractor->id == $docket->sub_contractor) selected @endif>{{ $subcontractor->sub_business_name->name ?? '' }}</option>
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
                              <option value="Wet Hire" {{ $docket->category == 'Wet Hire' ? 'selected' : '' }}>Wet Hire</option>
                              <option value="Cartage" {{ $docket->category == 'Cartage' ? 'selected' : '' }}>Cartage</option>
                              <option value="Plant Shift" {{ $docket->category == 'Plant Shift' ? 'selected' : '' }}>Plant Shift</option>
                              <option value="Quarry materials" {{ $docket->category == 'Quarry materials' ? 'selected' : '' }}>Quarry materials</option>
                              <option value="Other materials" {{ $docket->category == 'Other materials' ? 'selected' : '' }}>Other materials</option>
                              <option value="Subcontractor" {{ $docket->category == 'Subcontractor' ? 'selected' : '' }}>Subcontractor</option>
                              <option value="Delivery Note" {{ $docket->category == 'Delivery Note' ? 'selected' : '' }}>Delivery Note</option>  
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
                              <option value="">Select Assigned To</option>
                              @if($managers)
                                 @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}" {{ intval($manager->id) === intval($docket->manager_id) ? 'selected' : '' }}>
                                       {{ $manager->name ?? '' }}
                                    </option>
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
                           <label for="docket_file">Upload File<span class="danger">*</span></label>
                           <input type="file" id="docket_file" name="docket_file[]" class="form-control dropify" accept="image/*" multiple />
                        </div>
                        @php
                           $files = [];
                           if (!empty($docket->docket_file)) {
                              $decoded = json_decode($docket->docket_file, true);
                              if (is_array($decoded)) {
                                 $files = $decoded;
                              } else {
                                 $files = explode(',', $docket->docket_file);
                              }
                           }
                        @endphp
                        @if (!empty($files))
                           <div class="row">
                              @foreach ($files as $file)
                                 @php
                                    $filePath = 'storage/docket_file/' . $docket->docket_number . '/' . $file;
                                    $extension = pathinfo($file, PATHINFO_EXTENSION);
                                 @endphp
                                 <div class="col-md-3 text-center mb-3">
                                    @if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                                       <img src="{{ asset($filePath) }}" style="height:100px; width:100px; object-fit:cover;" alt="Preview">
                                    @endif
                                 </div>
                              @endforeach
                           </div>
                        @endif
                        @if ($errors->has('docket_file.*'))
                           <span class="text-danger">{{ $errors->first('docket_file.*') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="e_signature_file">E-Signature File</label>
                           <input type="file" id="e_signature_file" name="e_signature_file" class="form-control dropify"
                                 accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                           />
                           @if ($errors->has('e_signature_file'))
                              <span class="text-danger error">{{ $errors->first('e_signature_file') }}</span>
                           @endif
                           @if ($docket->e_signature_file)
                              @php
                                 $filePath = 'storage/docket_file/' . $docket->docket_number . '/' . $docket->e_signature_file;
                                 $fileUrl = asset($filePath);
                                 $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                              @endphp
                              <div class="mt-3">
                                 @if (in_array($extension, ['jpg', 'jpeg', 'png']))
                                    <a href="{{ $fileUrl }}" target="_blank" title="View Full Image">
                                       <img src="{{ $fileUrl }}" style="height:100px; width:100px; object-fit:cover;" alt="Image Preview">
                                    </a>
                                 @elseif ($extension === 'pdf')
                                    <iframe src="{{ $fileUrl }}" width="100%" height="150" style="border:none;"></iframe>
                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-primary mt-2">Open Full Page</a>
                                 @elseif (in_array($extension, ['doc', 'docx']))
                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-secondary mt-2">
                                       <img src="{{ asset('assets/icons/doc-icon.png') }}" style="height:50px; width:50px;" alt="DOC File">
                                          Open Document
                                    </a>
                                 @else
                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-info mt-2">Open File</a>
                                 @endif
                              </div>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="notes">Notes</label>
                           <textarea rows="4" name="notes" id="notes" class="form-control" placeholder="Type... ">{{ $docket->notes }}</textarea>
                           </div>
                        </div>
                        <div class="col-md-12">
                           <div class="form-group">
                              <label for="is_invoice"> Add Invoice  <span class="danger">*</span></label>
                              <input  type="checkbox" class="form-control ps-2" name="is_invoice" @if($docket->is_invoice ==1)  checked @endif id="is_invoice" value="1" placeholder="Is invoice" autocomplete="no" />
                              <label for="is_invoice" class="pe-1">YES</label>
                              <input  type="checkbox" class="form-control" name="is_invoice" id="is_invoice_2" @if($docket->is_invoice ==0)  checked @endif  value="0" placeholder="Is invoice" autocomplete="no" />
                              <label for="is_invoice_2" class="pe-1"> NO</label>
                           </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"> </label>
                     </div>
                  </div>
               </div>
               @if(isset($docket) && $docket->manager_id == Auth::id())
               <hr>
               <div class="card shadow-sm mb-4">
                  <div class="card-header bg-secondary" style="text-transform: uppercase; color:#172b4c">
                     <h5 class="mb-0">Approval Section</h5>
                  </div>
                  <div class="card-body">
                     <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label for="project_number">Project Number <span class="danger">*</span></label>
                              <select name ="project_number" id="project_number" class="form-select">
                                 <option value="">Select Project Number</option>
                                 @if($project_codes)
                                    @foreach ($project_codes as $projectCode)
                                       <option value="{{ $projectCode['id'] }}" @if($projectCode['id'] == $docket->project_number) selected @endif> {{ $projectCode['project_number'] ?? '' }} </option> 
                                    @endforeach
                                 @endif
                              </select>
                              @if ($errors->has('project_number'))
                                 <span class="text-danger error">{{ $errors->first('supplier') }}</span>
                              @endif
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label for="approval_e_signature_file">Approval E-Signature File</label>
                              <input type="file" id="approval_e_signature_file" name="approval_e_signature_file" class="form-control dropify"
                                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                              />
                              @if ($errors->has('approval_e_signature_file'))
                                 <span class="text-danger error">{{ $errors->first('approval_e_signature_file') }}</span>
                              @endif
                              @if ($docket->approval_e_signature_file)
                                 @php
                                    $filePath = 'storage/docket_file/' . $docket->docket_number . '/' . $docket->approval_e_signature_file;
                                    $fileUrl = asset($filePath);
                                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                 @endphp
                                 <div class="mt-3">
                                    @if (in_array($extension, ['jpg', 'jpeg', 'png']))
                                       <a href="{{ $fileUrl }}" target="_blank" title="View Full Image">
                                          <img src="{{ $fileUrl }}" style="height:100px; width:100px; object-fit:cover;" alt="Image Preview">
                                       </a>
                                    @elseif ($extension === 'pdf')
                                       <iframe src="{{ $fileUrl }}" width="100%" height="150" style="border:none;"></iframe>
                                       <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-primary mt-2">Open Full Page</a>
                                    @elseif (in_array($extension, ['doc', 'docx']))
                                       <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-secondary mt-2">
                                          <img src="{{ asset('assets/icons/doc-icon.png') }}" style="height:50px; width:50px;" alt="DOC File">
                                             Open Document
                                       </a>
                                    @else
                                       <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-info mt-2">Open File</a>
                                    @endif
                                 </div>
                              @endif
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               @endif
               @if(isset($docket) && $docket->created_by == Auth::id())
               <div class="box-footer d-flex justify-content-center">
                  <input type="submit" class="btn btn-primary" name="submit" value="Update" />
               </div>
               @else
               <div class="box-footer d-flex justify-content-center">
                  <input type="submit" class="btn btn-primary" name="submit" value="Submit by Approval" />
               </div>
               @endif
            </form>
         </div>
      </div>
   </div>
</section>
@endsection