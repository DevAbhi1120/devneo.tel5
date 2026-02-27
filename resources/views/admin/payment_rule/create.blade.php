@extends('layouts.admin.master.master',['layout'=>'payment_rule'])
@section('title', 'NEO - Add Payment Rule')
@section('content')
<div class="content-header payment-rule">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Add Payment Rule</h3>
      </div>
      <div class="add-direct-debit-section">
			<div class="form-group">
				<a class="btn btn-primary" href="{{route('admin.payment.rule.list')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
			</div>
		</div>
   </div>
</div>
<section class="content payment-rule">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <form name="payment_rule" id="payment_rule_frm" method="post" action="{{ route('admin.payment.rule.store') }}" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_name">Supplier Name <span class="danger">*</span></label>
                        <select name="supplier_name" id="supplier_name" class="form-select select2">
                           <option value="">SELECT</option>
                           @if($suppliers)
                              @foreach ($suppliers as $supplier)
                                 <option value="{{ $supplier['id'] }}">{{ $supplier['supplier_name'] }}</option>
                              @endforeach
                           @endif
                        </select>
                     </div>
                     @if ($errors->has('supplier_name'))
                        <span class="text-danger error">{{ $errors->first('supplier_name') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="payment_date">Payment Date <span class="danger">*</span></label>
                        <input type="text" id="payment_date" readonly name="payment_date" class="form-control" placeholder="SELECT" />
                     </div>
                     @if ($errors->has('payment_date'))
                        <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="frequency_payment">Frequency of Payment <span class="danger">*</span></label>
                        <select name="frequency_payment" id="frequency_payment" class="form-select select2">
                            <option value="">SELECT</option>
                            @if($frequency_payments)
                              @foreach ($frequency_payments as $frequency_payment)
                                 <option value="{{ $frequency_payment['id'] }}">{{ $frequency_payment['name'] }}</option>
                              @endforeach
                            @endif
                        </select>
                     </div>
                     @if ($errors->has('frequency_payment'))
                        <span class="text-danger error">{{ $errors->first('frequency_payment') }}</span>
                     @endif
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="end_date">End Date <span class="danger">*</span></label>
                        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="SELECT" />
                        {{-- <input type="text" id="end_date" disabled name="end_date" class="form-control" placeholder="SELECT" /> --}}
                        {{-- <input type="hidden" name="end_date" id="end_date_hidden" /> --}}
                     </div>
                     @if ($errors->has('end_date'))
                        <span class="text-danger error">{{ $errors->first('end_date') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="value_inc_gst"> Value (Inc. gst) <span class="danger">*</span></label>
                        <input type="text" id="value_inc_gst" name="value_inc_gst" class="form-control" placeholder="TYPE" value="" step="0.01" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
                     </div>
                     @if ($errors->has('value_inc_gst'))
                        <span class="text-danger error">{{ $errors->first('value_inc_gst') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="project_number">  Project Number <span class="danger">*</span></label>
                        <select name="project_number" id="project_number" class="form-select select2">
                           <option value="">SELECT</option>
                           @if($projects)
                              @foreach ($projects as $project)
                                 <option data-code="{{ $project['project_code_id'] ?? '' }}" value="{{ $project['id'] }}">{{ $project['project_number'] }}</option>
                              @endforeach
                           @endif
                        </select>
                     </div>
                     @if ($errors->has('project_number'))
                        <span class="text-danger error">{{ $errors->first('project_number') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="card_detail">Project Code <span class="danger">*</span></label>
                        <input type="text" name="project_code"
                        value="{{ old('project_code') }}"
                        id="project_code" placeholder="Project Code" class="form-control" readonly />
                        @if ($errors->has('project_code'))
                           <span class="text-danger error">{{ $errors->first('project_code') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="payment_description">Payment Description <span class="danger">*</span></label>
                        <textarea name="payment_description" id="payment_description" class="form-control" rows="4" placeholder="Enter payment description">{{ old('payment_description') }}</textarea>
                     </div>
                     @if ($errors->has('payment_description'))
                        <span class="text-danger error">{{ $errors->first('payment_description') }}</span>
                     @endif
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <label for="supporting_document">Upload Supporting Documents <span class="danger">*</span></label>
                        <input type="file" id="supporting_document" name="supporting_document[]" class="form-control" multiple />
                     </div>
                     @if ($errors->has('supporting_document'))
                        <span class="text-danger error">{{ $errors->first('supporting_document') }}</span>
                     @endif
                  </div>
               </div>
               <div class="row mt-3">
                  <div class="col-12">
                     <div class="form-group submit-btn text-center">
                        <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Submit" />
                     </div>
                  </div>
               </div>
            </form>
         </div>
      </div>
    </div>
  </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection