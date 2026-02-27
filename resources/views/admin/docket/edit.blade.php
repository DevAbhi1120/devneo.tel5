@extends('layouts.admin.master.master',['layout'=>'docket'])
@section('title', 'NEO - Edit Docket')
@section('content')
<div class="content-header edit docket">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Docket</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.docket.index') }}"><i class="fa fa-file-text"></i> Docket List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Docket</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="add-direct-debit-section">
         <div class="form-group">
               <a class="btn btn-primary" href="{{route('admin.docket.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content edit">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <form class="form" name="docket-edit" method="post" action="{{ route('docket.admin.update',[$docket->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_number">Docket Number <span class="danger">*</span></label>
                           <input type="text" name="docket_number" id="docket_number" placeholder="Enter docket number" class="form-control" value="{{ $docket->docket_number }}"/>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_date">Docket Date <span class="danger">*</span></label>
                           <input type="text" class="form-control" placeholder="dd-mm-yyyy" name="docket_date" id="docket_date"  value="{{  \Carbon\Carbon::parse($docket->docket_date)->format('d-m-Y')  }}" placeholder="Docket Date" readonly/>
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
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="submitted_date">Submitted Date <span class="danger">*</span></label>
                           <input type="text" name="submitted_date" id="submitted_date" placeholder="dd-mm-yyyy" class="form-control" value="{{ $docket->submitted_date }}" />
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
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="sub_contractor">CARTAGE PROVIDER</label>
                           <select name ="sub_contractor" id="sub_contractor" class="form-select">
                              <option value="">Select Cartage Provider</option>
                              @if($subcontractors)
                                 @foreach ($subcontractors as $subcontractor)
                                    @php
                                       $subName = $subcontractor->sub_business_name?->name; // null-safe access
                                    @endphp

                                    @if($subName && ($subName == 'Other' || $subName == 'other'))
                                       <option value="{{ $subcontractor->id }}" 
                                       @if($subcontractor->id == ($docket->sub_contractor ?? '')) selected @endif>
                                       {{ $subcontractor->business_name_other ?? '' }}
                                       </option>
                                    @else
                                       <option value="{{ $subcontractor->id }}" 
                                       @if($subcontractor->id == ($docket->sub_contractor ?? '')) selected @endif>
                                       {{ $subName ?? '' }}
                                       </option>
                                    @endif
                                 @endforeach
                              @endif
                           </select>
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
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="docket_file">Upload File <span class="danger">*</span></label>
                           <input type="file" id="docket_file" name="docket_file" class="form-control" multiple />
                        </div>
                         @php
                             $fileName = 'docket_file/'.$docket->docket_number.'/'.$docket->docket_file;
                             $document_url = env('APP_URL') . '/storage/app/public/' . $fileName;
                          @endphp
                          @if($docket->docket_file !="")
                           <img src="{{$document_url}}" style="height: 100px; width: 100px;">
                          @endif
                        @if ($errors->has('docket_file'))
                           <span class="text-danger error">{{ $errors->first('docket_file') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="notes">Notes</label>
                           <textarea rows="4" name="notes" id="notes" class="form-control" placeholder="Notes">{{ $docket->notes }}</textarea>
                        </div>
                     </div>
                     <!-- <div class="col-md-12">
                        <div class="form-group">
                           <label for="is_invoice">Add Invoice <span class="danger">*</span></label><br>

                           <div class="d-flex align-items-center">
                              <div class="me-4">
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice" @if($docket->is_invoice ==1)  checked @endif value="1" autocomplete="off" />
                                 <label for="is_invoice" style="padding-left: 23px !important;" class="pe-1">YES</label>
                              </div>

                              <div>
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice_2" value="0" @if($docket->is_invoice ==0)  checked @endif autocomplete="off" />
                                 <label for="is_invoice_2" style="padding-left: 23px !important;" class="pe-1">NO</label>
                              </div>
                           </div>
                        </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"></label>
                     </div> -->
                     <!-- <div class="col-md-12">
                        <div class="form-group">
                           <label for="is_invoice"> Add Invoice  <span class="danger">*</span></label>
                           <input  type="checkbox" class="form-control ps-2" name="is_invoice" @if($docket->is_invoice ==1)  checked @endif id="is_invoice" value="1" placeholder="Is invoice" autocomplete="no" />
                           <label for="is_invoice" class="pe-1">YES</label>
                           <input  type="checkbox" class="form-control" name="is_invoice" id="is_invoice_2" @if($docket->is_invoice ==0)  checked @endif  value="0" placeholder="Is invoice" autocomplete="no" />
                           <label for="is_invoice_2" class="pe-1"> NO</label>
                        </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"> </label>
                     </div> -->
                  </div>
               </div>
               <div class="box-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
               </div>
            </form>
         </div>
      </div>
   </div>
</section>
@endsection