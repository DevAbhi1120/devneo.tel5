@extends('layouts.supervisor.master.master',['layout'=>'supplier'])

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

    </div>

  </div>

</div>

<section class="content supplier">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <form name="edit_supplier" id="edit_supplier_frm" method="post" action="{{ route('supervisor.supplier.update',$supplier->id) }}" enctype="multipart/form-data">

               @csrf

               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_category">Category <span class="danger">*</span></label>
                        <select name="supplier_category" id="supplier_category" class="form-select">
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
                        <label for="supplier_name">Name <span class="danger">*</span></label>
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
                        <input type="text" id="supplier_bsb_no" maxlength="6" name="supplier_bsb_no" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ $supplier->supplier_bsb_no }}" placeholder="Enter BSB number" />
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
                        <label for="supplier_branch">Branch Name <span class="danger">*</span></label>
                        <input type="text" id="supplier_branch" name="supplier_branch" class="form-control" value="{{ $supplier->supplier_branch }}" placeholder="Enter branch name" />
                     </div>
                     @if ($errors->has('supplier_branch'))
                        <span class="text-danger error">{{ $errors->first('supplier_branch') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_account_name">Account Holders Name <span class="danger">*</span></label>
                        <input type="text" id="supplier_account_name" name="supplier_account_name" class="form-control" value="{{ $supplier->supplier_account_name }}" placeholder="Enter account holder name" />
                     </div>
                     @if ($errors->has('supplier_account_name'))
                        <span class="text-danger error">{{ $errors->first('supplier_account_name') }}</span>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="supplier_bank_email">Email Address</label>
                        <input type="text" id="supplier_bank_email" name="supplier_bank_email" class="form-control" value="{{ $supplier->supplier_bank_email ?? '' }}" placeholder="Enter email address" />
                     </div>
                     @if ($errors->has('supplier_bank_email'))
                        <span class="text-danger error">{{ $errors->first('supplier_bank_email') }}</span>
                     @endif
                  </div>
               </div>

               <hr>
               <div class="row">
                  <div class="col-12">
                     <div class="form-group">
                        <label for="payment_terms">Payment Terms <span class="danger">*</span></label>
                        <textarea class="form-control" name="payment_terms" id="payment_terms" rows="10">{{ $supplier->payment_terms }}</textarea>
                     </div>
                     <label id="payment_terms-error" class="error" for="payment_terms"></label>
                     @if ($errors->has('payment_terms'))
                        <span class="text-danger error">{{ $errors->first('payment_terms') }}</span>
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