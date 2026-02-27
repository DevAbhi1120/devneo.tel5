@extends('layouts.admin.master.master',['layout'=>'supplier'])
@section('title', 'NEO - Edit Supplier')
@section('content')

<style>
   #supplier_phone-error{
      width: 100%;
   }
</style>
<!-- Main content -->
<div class="content-header supplier">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Edit Supplier</h3>
      <div class="d-inline-block align-items-center">
        <nav>
           <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
              <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.supplier.list') }}"><i
                 class="fa fa-file-text"></i> Supplier List </a></li>
              <li class="breadcrumb-item active" aria-current="page"></i> Edit Supplier</li>
           </ol>
        </nav>
     </div>
    </div>
    <div class="float-end">
		 <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
	  </div>
  </div>
</div>
<section class="content supplier">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <form name="edit_supplier" id="edit_supplier_frm" method="post" action="{{ route('admin.supplier.update',$supplier->id) }}" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_category">Category <span class="danger">*</span></label>
                        <select name="supplier_category" id="supplier_category" class="form-select select2">
                           <option value="">Select</option>
                           @if($categories)
                             @foreach ($categories as $category)
                              <option value="{{ $category['id'] }}" @if($supplier->supplier_category == $category['id']) selected @endif>{{ $category['name'] }}</option>
                             @endforeach
                           @endif
                        </select>
                     </div>
                     @if ($errors->has('supplier_category'))
                        <span class="text-danger error">{{ $errors->first('supplier_category') }}</span>
                     @endif
                  </div>

                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_name">Business Name <span class="danger">*</span></label>
                        <input type="text" id="supplier_name" name="supplier_name" class="form-control" value="{{ $supplier->supplier_name }}" placeholder="Enter supplier name" />
                     </div>
                     @if ($errors->has('supplier_name'))
                        <span class="text-danger error">{{ $errors->first('supplier_name') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_email">Email <span class="danger">*</span></label>
                        <input type="email" id="supplier_email" name="supplier_email" class="form-control" value="{{ $supplier->supplier_email }}" placeholder="Enter supplier email" />
                     </div>
                     @if ($errors->has('supplier_email'))
                        <span class="text-danger error">{{ $errors->first('supplier_email') }}</span>
                     @endif
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-4">

                     <div class="form-group m-0">
                        <label for="supplier_phone">Phone <span class="danger">*</span></label>
                     </div>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" id="supplier_phone" maxlength="9" name="supplier_phone" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ $supplier->supplier_phone }}" class="form-control" placeholder="Enter phone number" />
                     </div>
                     @if ($errors->has('supplier_phone'))
                        <span class="text-danger error">{{ $errors->first('supplier_phone') }}</span>
                     @endif
                  </div>

                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_abn">ABN <span class="danger">*</span></label>
                        <input type="text" id="supplier_abn" maxlength="11" name="supplier_abn" value="{{ $supplier->supplier_abn }}"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Enter ABN number" />
                     </div>
                     @if ($errors->has('supplier_abn'))
                        <span class="text-danger error">{{ $errors->first('supplier_abn') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_address">Address <span class="danger">*</span></label>
                        <textarea class="form-control" name="supplier_address" id="supplier_address" rows="3" placeholder="Enter supplier address">{{ $supplier->supplier_address }}</textarea>
                     </div>
                     @if ($errors->has('supplier_address'))
                        <span class="text-danger error">{{ $errors->first('supplier_address') }}</span>
                     @endif
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_bank_email">Account Email Address</label>
                        <input type="text" id="supplier_bank_email" name="supplier_bank_email" class="form-control" value="{{ $supplier->supplier_bank_email ?? '' }}" placeholder="Enter email address" />
                     </div>
                     @if ($errors->has('supplier_bank_email'))
                        <span class="text-danger error">{{ $errors->first('supplier_bank_email') }}</span>
                     @endif
                  </div>
               </div>
               <hr/>
               <div class="row mt-2">
                  <div class="box">
                     <div class="bank-heading">
                         <h5>Bank Details</h5>
                     </div>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_bank_name">Bank Name <span class="danger">*</span></label>
                        <input type="text" id="supplier_bank_name" name="supplier_bank_name" class="form-control" value="{{ $supplier->supplier_bank_name }}" placeholder="Enter bank name" />
                     </div>
                     @if ($errors->has('supplier_bank_name'))
                        <span class="text-danger error">{{ $errors->first('supplier_bank_name') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_bsb_no">BSB No. <span class="danger">*</span></label>
                        <input type="text" id="supplier_bsb_no" name="supplier_bsb_no" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ $supplier->supplier_bsb_no }}" placeholder="Enter BSB number" />
                     </div>
                     @if ($errors->has('supplier_bsb_no'))
                        <span class="text-danger error">{{ $errors->first('supplier_bsb_no') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_account_number">Account Number <span class="danger">*</span></label>
                        <input type="text" id="supplier_account_number" name="supplier_account_number" class="form-control" value="{{ $supplier->supplier_account_number }}"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" placeholder="Enter account number" />
                        <code class="hit">Check with bank on correct details - card numbers are not account numbers</code>
                        <label id="supplier_account_number-error" class="error" for="supplier_account_number"></label>
                     </div>
                     @if ($errors->has('supplier_account_number'))
                        <span class="text-danger error">{{ $errors->first('supplier_account_number') }}</span>
                     @endif
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_account_name">Account Name <span class="danger">*</span></label>
                        <input type="text" id="supplier_account_name" name="supplier_account_name" class="form-control" value="{{ $supplier->supplier_account_name }}" placeholder="Enter account holder name" />
                     </div>
                     @if ($errors->has('supplier_account_name'))
                        <span class="text-danger error">{{ $errors->first('supplier_account_name') }}</span>
                     @endif
                  </div>
                  
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="payment_term">Payment Term <span class="danger">*</span></label>
                        <select name="payment_term" id="payment_term" class="form-select select2">
                           <option value="">Select Payment Term</option>
                           {{-- @if($paymentTerms)
                              @foreach ($paymentTerms as $paymentTerm)
                                  <option value="{{ $paymentTerm['id'] }}" @if($supplier->payment_term == $paymentTerm['id']) selected @endif>{{ $paymentTerm['name'] }}</option>
                              @endforeach
                           @endif --}}
                           {{-- <option value="">Select Payment Terms</option> --}}
										@if($payment_terms)
											@foreach ($payment_terms as $term)
												@if (str_contains($term->value, 'EOM')) 
													<option value="{{ $term->id }}" @if(!empty($supplier) && $supplier->payment_term == $term->id) selected @endif>{{ $term->value }}</option>
												@elseif((int) $term->value > 0)
													<option value="{{ $term->id }}" @if(!empty($supplier) && $supplier->payment_term == $term->id) selected @endif>{{ $term->value }} Days</option>
												@else
													<option value="{{ $term->id }}" @if(!empty($supplier) && $supplier->payment_term == $term->id) selected @endif>{{ $term->value }} Day</option>
												@endif
											@endforeach
											<option value="other" @if(!empty($supplier) && $supplier->payment_term == 'other') selected @endif>Other</option>
										@endif
                        </select>
                     </div>
                     @if ($errors->has('payment_term'))
                        <span class="text-danger error">{{ $errors->first('payment_term') }}</span>
                     @endif
                  </div>
               </div>
               <hr>
               <div class="row">
                  <div class="col-12">
                     <div class="form-group">
                        <label for="supplier_notes">Notes</label>
                        <textarea class="form-control" name="supplier_notes" id="payment_terms" rows="10">{{ $supplier->supplier_notes }}</textarea>
                     </div>
                     <label id="supplier_notes-error" class="error" for="supplier_notes"></label>
                     @if ($errors->has('supplier_notes'))
                        <span class="text-danger error">{{ $errors->first('supplier_notes') }}</span>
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

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
