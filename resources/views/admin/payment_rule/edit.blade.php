@extends('layouts.admin.master.master',['layout'=>'payment_rule'])
@section('title', 'NEO - Edit Payment Rule')
@section('content')
<div class="content-header payment-rule">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Edit Payment Rule</h3>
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
            <form name="edit_payment_rule" id="edit_payment_rule_frm" method="post" action="{{ route('admin.payment.rule.update',[$paymentrule->id]) }}" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_name">Supplier Name <span class="danger">*</span></label>
                        <select name="supplier_name" id="supplier_name" class="form-select select2">
                           <option value="">SELECT</option>
                           @if($suppliers)
                              @foreach ($suppliers as $supplier)
                                 <option value="{{ $supplier['id'] }}" @if($paymentrule->supplier_name == $supplier['id']) selected @endif>{{ $supplier['supplier_name'] }}</option>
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
                        <label for="payment_date_edit">Payment Date <span class="danger">*</span></label>
                        <input type="text" id="payment_date_edit" disabled name="payment_date" class="form-control" placeholder="SELECT" readonly value="{{ \Carbon\Carbon::parse($paymentrule->payment_date)->format('d-m-Y') }}"/>
                     </div>
                     @if ($errors->has('payment_date'))
                        <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="frequency_payment">Frequency of Payment <span class="danger">*</span></label>
                        <select name="frequency_payment" id="frequency_payment" disabled class="form-select select2">
                            <option value="">SELECT</option>
                            @if($frequency_payments)
                              @foreach ($frequency_payments as $frequency_payment)
                                 <option value="{{ $frequency_payment['id'] }}" @if($paymentrule->frequency_payment == $frequency_payment['id']) selected @endif>{{ $frequency_payment['name'] }}</option>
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
                        <input type="text" id="end_date" disabled name="end_date" class="form-control" placeholder="SELECT" value="{{ \Carbon\Carbon::parse($paymentrule->end_date)->format('d-m-Y') }}" />
                        <!-- <input type="text" id="end_date" readonly name="end_date" class="form-control" placeholder="SELECT" disabled value="{{ \Carbon\Carbon::parse($paymentrule->end_date)->format('d-m-Y') }}" /> -->
                        <!-- <input type="hidden" name="end_date" value="{{ \Carbon\Carbon::parse($paymentrule->end_date)->format('d-m-Y') }}" id="end_date_hidden" /> -->
                     </div>
                     @if ($errors->has('end_date'))
                        <span class="text-danger error">{{ $errors->first('end_date') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="value_inc_gst"> Value (Inc. gst) <span class="danger">*</span></label>
                        <input type="text" id="value_inc_gst" name="value_inc_gst" class="form-control" placeholder="TYPE" step="0.01" value="{{ $paymentrule->value_inc_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                 <option value="{{ $project['id'] }}" data-code="{{ $project['project_code_id'] ?? '' }}" @if($paymentrule->project_number == $project['id']) selected @endif>{{ $project['project_number'] }}</option>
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
                        value="{{ old('project_code', $paymentrule->project_code) }}"
                        id="project_code" placeholder="Project Code" class="form-control" readonly />
                        @if ($errors->has('project_code'))
                           <span class="text-danger error">{{ $errors->first('project_code') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="payment_description">Payment Description <span class="danger">*</span></label>
                        <textarea name="payment_description" id="payment_description" class="form-control" rows="4" placeholder="Enter payment description">{{ old('payment_description', $paymentrule->payment_description ?? '') }}</textarea>
                     </div>
                     @if ($errors->has('payment_description'))
                        <span class="text-danger error">{{ $errors->first('payment_description') }}</span>
                     @endif
                  </div>
               </div>
               @if($paymentrule->documents->count() > 0)
                  <div class="row mt-3 mb-3">
                     <ul class="list list-inline heading">
                        <li class="list-inline-item">File Name</li>
                        <li class="list-inline-item">View</li>
                        <li class="list-inline-item">Action</li>
                     </ul>
                     @foreach ($paymentrule->documents as $document)
                        @php 
                           $fileName   = 'payment_rule/documents/'.$document->file_path;
                           $url        = Storage::url($fileName); 
                        @endphp
                        <ul class="list list-inline" id="document_{{ $document->id }}">
                           <li class="file_name list-inline-item">
                              <span> {{ getFileNameWithoutExtension($document->name) }} </span>
                           </li>
                           <li class="file_download list-inline-item">
                              <a class="btn btn-primary" href="{{ $url }}" target="_blank"> <i class="fa fa-eye"></i> View </a>
                           </li>
                           <li class="file_delete list-inline-item">
                              <a class="btn btn-danger delete-asset-document" data-route="{{ route('admin.payment.rule.document',[$document->id]) }}" href="javascript:void(0)" data-documentID="{{ $document->id }}"> <i class="fa fa-trash"></i> Delete </a>
                           </li>
                        </ul>
                     @endforeach
                  </div>
               @endif
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <label for="supporting_document">Upload Supporting Documents</label>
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
                        <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Update" />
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