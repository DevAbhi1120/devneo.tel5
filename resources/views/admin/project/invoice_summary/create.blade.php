@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Add Invoice')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Add Invoice</h3>

    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
    </div>

  </div>

</div>

<section class="content project plant">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row">

               @include('admin.project.my_project_register_inner_calculation',['nav'=>'invoice','id'=>$project->id])

               @include('admin.project.my_project_register_nav',['nav'=>'invoice','id'=>$project->id])

            </div>

            <form name="invoice_frm" id="invoice_frm" method="post" action="{{ route('admin.project.store.invoice.summary',[$project->id]) }}" class="needs-validation" enctype="multipart/form-data" novalidate>

               @csrf

               <input type="hidden" id="sub_total" name="sub_total" value="" />

               <input type="hidden" id="grand_total" name="grand_total" value="" />

               <input type="hidden" id="invoice_number" name="invoice_number" value="{{ $invoice_no }}" />

               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="invoice_date">Date <span class="danger">*</span></label>

                        <input type="text" name="invoice_date" id="invoice_date" class="form-select" />

                     </div>

                     @if ($errors->has('invoice_date'))

                        <span class="text-danger error">{{ $errors->first('invoice_date') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="invoice_no">Invoice No. <span class="danger">*</span></label>

                        <input type="text" id="invoice_no" name="invoice_no" class="form-control" disabled value="{{ $invoice_no }}" />

                     </div>

                     @if ($errors->has('invoice_no'))

                        <span class="text-danger error">{{ $errors->first('invoice_no') }}</span>

                     @endif

                  </div>

               </div>

               <div class="row">

                  <div class="client-heading">

                     <h3 class="text-uppercase">Client Details</h3>

                  </div>

                  <div class="col-lg-3">
                     <div class="form-group">
                           <label for="supplier_id">Supplier <span class="danger">*</span></label>
                           <select name="supplier_id" id="supplier_id" class="form-select">
                              <option value="">Select</option>
                              @if(isset($suppliers) && $suppliers)
                                 @foreach ($suppliers as $supplier)
                                       <option value="{{ $supplier['id'] }}">{{ $supplier['supplier_name'] }}</option>
                                 @endforeach
                              @endif
                           </select>
                     </div>
                     @if ($errors->has('supplier_id'))
                           <span class="text-danger error">{{ $errors->first('supplier_id') }}</span>
                     @endif
                  </div>

                  <div class="col-lg-3">

                     <div class="form-group">

                        <label for="client_address">Address</label>

                        <p class="info">{!! $project->client->client_address ?? '' !!}</p>

                     </div>

                  </div>

                  <div class="col-lg-3">

                     <div class="form-group">

                        <label for="client_repersentive">Client Repersentive </label>

                        <p class="info">{{ $project->client->client_representative }}</p>

                     </div>

                  </div>

                  <div class="col-lg-3">

                     <div class="form-group">

                        <label for="client_abn">Client ABN</label>

                        <p class="info">{{ $project->client->client_abn }}</p>

                     </div>

                  </div>

                  <div class="col-lg-3">

                     <div class="form-group">

                        <label for="work_purchase_no">Contract No. <span class="danger">*</span></label>

                        <input type="text" id="work_purchase_no" name="work_purchase_no" class="form-control" placeholder="TYPE" value="{{$project->contract_number}}" />

                     </div>

                     @if ($errors->has('work_purchase_no'))

                        <span class="text-danger error">{{ $errors->first('work_purchase_no') }}</span>

                     @endif

                  </div>

               </div>

               <div id="job-detail" class="shadow p-3 mb-5 bg-body rounded">

                  <div class="row">

                     <div class="col-lg-3">

                        <div class="form-group">

                           <label for="job_no">Project No.</label>

                           <select name="job_no[0]" id="job_no_0" class="form-select required">

                              <option value="">Job Select</option>

                              @if($jobs)

                                 @foreach ($jobs as $job)

                                    <option value="{{ $job->value }}">{{ $job->label }}</option>

                                 @endforeach

                              @endif

                           </select>

                        </div>

                     </div>

                     <div class="col-lg-3">

                        <div class="form-group">

                           <label for="payment_term">Payment Terms</label>

                           <select name="payment_term[0]" id="payment_term_invoice_0" class="form-select required payment_term_invoice">

                              <option value="">Select Payment Term</option>

                              @if($terms)

                                 @foreach ($terms as $term)

                                    <option value="{{ $term['id'] }}">{{ $term['value'] }}</option>

                                 @endforeach

                              @endif

                           </select>

                        </div>

                     </div>

                     <div class="col-lg-3 d-none payment_other_term">

                        <div class="form-group">

                           <label for="payment_other_term">Payment Term Other</label>

                           <input type="text" name="payment_term_other[0]" id="payment_term_other_0" class="form-control" />

                        </div>

                     </div>
 
                     <div class="col-lg-3">

                        <div class="form-group d-flex justify-content-center align-items-center">

                           <a class="btn btn-primary add-new-job-detail" data-jobcount="{{ count($jobs) }}"> <i class="fa fa-plus-circle"></i> Add New </a>

                        </div>

                     </div>

                  </div>

               </div>

               <div class="row">

                  <div class="invoice_table_list">

                     <table class="table table-bordered">

                        <thead>

                           <tr>

                              <th>Qty</th>

                              <th>Description</th>

                              <th>Unit</th>

                              <th>Rate</th>

                              <th>Value Exc. GST</th>

                              <th></th>

                           </tr>

                        </thead>

                        <tbody id="invoice_table_list" data-gstrate="{{ $gst->rate }}">

                              <tr>

                                 <td>

                                    <input type="text" name="invoice[0][qty]" id="qty_0" class="form-control required invoice_qty" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  value="" />

                                 </td>

                                 <td>

                                    <input type="text" name="invoice[0][description]" id="description_0" class="form-control required" value="" />

                                 </td>

                                 <td>

                                    <select name="invoice[0][unit]" id="unit_0" class="form-select required">

                                       <option value="">Select Unit</option>

                                       @if($units)

                                          @foreach ($units as $unit)

                                             <option value="{{ $unit->id }}">{{ $unit->name }}</option>

                                          @endforeach

                                       @endif

                                    </select>

                                 </td>

                                 <td>

                                    <input type="text" name="invoice[0][rate]" id="rate_0"  class="form-control required invoice_rate" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

                                 </td>

                                 <td>

                                    <input type="text" name="invoice[0][value]" id="value_0"  class="form-control required invoice_value" readonly onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

                                 </td>

                                 <td>

                                    <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i> More</a>

                                 </td>

                              </tr>

                              <tr id="total_invoice_row">

                                 <td></td>

                                 <td colspan="3" class="text-center sub_total">Sub Total</td><td id="invoice_subtotal_val"></td><td></td>

                              </tr>

                              <tr id="invoice_gst_row">

                                 <td></td>

                                 <td colspan="3" class="text-center gst">Gst</td><td id="invoice_gst_val"> {{ $gst->rate }} %</td><td></td>

                              </tr>

                              <tr id="invoice_total_row">

                                 <td></td>

                                 <td colspan="3" class="text-center">Total</td><td id="invoice_total_val"></td><td></td>

                              </tr>

                           </tbody>

                     </table>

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