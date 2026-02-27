@extends('layouts.admin.master.master',['layout'=>'docket'])

@section('title', 'NEO - Add Docket')

@section('content')

<div class="content-header create docket">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Docket</h3>
         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.docket.index') }}"><i

                     class="fa fa-file-text"></i> Docket List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Add Docket</li>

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

<section class="content">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

            <form class="form" name="docket-add" method="post" action="{{ route('docket.admin.store') }}" enctype="multipart/form-data" autocomplete="off">

               @csrf

               <div class="box-body">

                  <div class="row">

                      <div class="col-md-6">

                        <div class="form-group">

                           <label for="docket_number">Docket Number <span class="danger">*</span></label>

                           <input type="text" name="docket_number" placeholder="Enter docket number" id="docket_number" class="form-control" />

                        </div>

                     </div>

                     <div class="col-md-6">

                        <div class="form-group">

                           <label for="docket_date">Docket Date <span class="danger">*</span></label>

                           <input type="text" name="docket_date" placeholder="dd-mm-yyyy" id="docket_date" class="form-control" />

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

                        </div>

                     </div>

                     <div class="col-md-6">

                        <div class="form-group">

                           <label for="submitted_date">Submitted Date <span class="danger">*</span></label>

                           <input type="text" name="submitted_date" placeholder="dd-mm-yyyy" id="submitted_date" class="form-control" />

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

                        </div>

                     </div>

                     <div class="col-md-6">

                        <div class="form-group">

                           <label for="sub_contractor">CARTAGE PROVIDER </label>

                           <select name ="sub_contractor" id="sub_contractor" class="form-select">

                              <option value="">Select Cartage Provider</option>

                              @if($subcontractors)
                                 @foreach ($subcontractors as $subcontractor)
                                    @php
                                       $subName = $subcontractor->sub_business_name?->name;
                                    @endphp

                                    @if($subName && ($subName == 'Other' || $subName == 'other'))
                                       <option value="{{ $subcontractor->id }}">{{ $subcontractor->business_name_other ?? '' }}</option>
                                    @else
                                       <option value="{{ $subcontractor->id }}">{{ $subName ?? '' }}</option>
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

                           <select name ="category" id="category" class="form-select" required>

                              <option value="">Select Category</option>

                              <option value="Wet Hire">Wet Hire</option>
                              <option value="Cartage">Cartage</option>
                              <option value="Plant Shift">Plant Shift</option>
                              <option value="Quarry materials">Quarry materials</option>
                              <option value="Other materials">Other materials</option>
                              <option value="Subcontractor">Subcontractor</option>
                              <option value="Delivery Note">Delivery Note</option>                             

                           </select>

                        </div>

                     </div>

                     <div class="col-md-6">

                        <div class="form-group">

                           <label for="docket_file">Upload File <span class="danger">*</span></label>

                           <input type="file" id="docket_file" name="docket_file" required class="form-control" multiple />

                        </div>

                        @if ($errors->has('docket_file'))

                           <span class="text-danger error">{{ $errors->first('docket_file') }}</span>

                        @endif

                     </div>
                  </div>



                  <div class="row">

                     <div class="col-md-12">

                        <div class="form-group">

                           <label for="notes">Notes</label>

                           <textarea rows="4" name="notes" id="notes" class="form-control" placeholder="Notes"></textarea>

                        </div>

                     </div>
                     <!-- <div class="col-md-12">
                        <div class="form-group">
                           <label for="is_invoice">Add Invoice <span class="danger">*</span></label><br>
                           <div class="d-flex align-items-center">
                              <div class="me-4">
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice" value="1" autocomplete="off" />
                                 <label for="is_invoice" style="padding-left: 23px !important;" class="pe-1">YES</label>
                              </div>

                              <div>
                                 <input type="checkbox" class="form-check-input me-1" name="is_invoice" id="is_invoice_2" value="0" autocomplete="off" />
                                 <label for="is_invoice_2" style="padding-left: 23px !important;" class="pe-1">NO</label>
                              </div>
                           </div>
                        </div>
                        <label id="is_invoice-error" class="error" for="is_invoice"></label>
                     </div> -->
                     <!-- <div class="col-md-12">

                        <div class="form-group">

                           <label for="is_invoice">Add Invoice  <span class="danger">*</span></label>

                           <input  type="checkbox" class="form-control ps-2" name="is_invoice" id="is_invoice" value="1" placeholder="Is Docket" autocomplete="no" />

                           <label for="is_invoice" class="pe-1">YES</label>

                           <input  type="checkbox" class="form-control" name="is_invoice" id="is_invoice_2" value="0" placeholder="Is Docket" autocomplete="no" />

                           <label for="is_invoice_2" class="pe-1"> NO</label>

                        </div>

                        <label id="is_invoice-error" class="error" for="is_invoice"> </label>

                     </div> -->

                  </div>

               </div>

               <!-- /.box-body -->

               <div class="box-footer">

                  <input type="submit" class="btn btn-primary" name="submit" value="Submit" />

               </div>

            </form>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection