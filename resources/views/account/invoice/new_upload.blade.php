@extends('layouts.account.master.master',['layout'=>'invoice'])
@section('title', 'NEO Upload New Invoice')
@section('content')
<div class="content-header create invoice">
    @if($step_mode == 'edit')
        @php
          $title = 'Edit';
          $cls   = 'edit_upload';
        @endphp
    @else
        @php
          $title = 'New';
          $cls   = 'add_upload';
        @endphp
    @endif
  <div class="d-block">
    <div class="float-start pb-2">
      <h3 class="page-title">Upload {{ $title }} Invoice</h3>
      <div class="d-inline-block align-items-center">
      </div>
    </div>
  </div>
</div>
<section class="content">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="row align-items-start">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-flex px-0">
              <div class="box-body wizard-content">
                <form  name="upload-invoice" class="upload-invoice tab-wizard vertical wizard-circle" action="{{ route('account.invoice.store.upload') }}" enctype="multipart/form-data">
                  <input type="hidden" name="form_step" id="form_step" value="{{ (!empty($invoice)) ? $invoice->step : 1 }}" />
                  <input type="hidden" name="invoice_id" id="invoice_id" value="{{ (!empty($invoice)) ? $invoice->id : 0 }}" />
                  <input type="hidden" name="final_step" id="final_step" value="{{ route('account.invoice.upload.list') }}" />
                  <input type="hidden" name="step_mode" id="step_mode" value="{{ $step_mode }}" />
                  <input type="hidden" name="upload_path" id="upload_path" value="{{ $upload_path }}" />
                    <h6>Upload Invoice</h6>
                    <section>
                      <div class="row">
                          @if($invoice)
                            <div class="col-lg-6 {{ $cls }}">
                              @php
                                  $fileName            = 'invoice/'.$invoice->created_by.'/entering_process'.'/'.$invoice->invoice_path;
                                  $invoice_url         = Storage::url($fileName);
                              @endphp
                              <img src="{{ $invoice_url }}" id="invoice_img" class="img-fluid" />
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label for="upload_invoice">Upload Invoice</label>
                                <input type="file" name="upload_invoice" id="upload_invoice" class="form-control" value="" />
                              </div>
                              <label id="upload_invoice-error" class="text-danger" for="upload_invoice"></label>
                            </div>
                            @else
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label for="upload_invoice">Upload Invoice</label>
                                <input type="file" name="upload_invoice" id="upload_invoice" class="form-control" value="" />
                              </div>
                              <label id="upload_invoice-error" class="text-danger" for="upload_invoice"></label>
                            </div>
                          @endif
                      </div>
                    </section>
                    <h6>The Entering Process</h6>
                    <section>
                      <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 ol-12 text-center">
                            <div class="invoice_img_column mb-2">
                                @if($invoice)
                                    @php
                                        $fileName            = 'invoice/'.$invoice->created_by.'/entering_process'.'/'.$invoice->invoice_path;
                                        $invoice_url         = Storage::url($fileName);
                                    @endphp
                                    <img src="{{ $invoice_url }}" id="invoice_img" class="img-fluid">
                                @else
                                    <img src="" id="invoice_img" class="img-fluid">
                                @endif

                                @if($invoice_url)
                                    <input type="hidden" name ="invoice_url" id="invoice_url" value="{{ $invoice_url }}" />
                                @else
                                    <input type="hidden" name ="invoice_url" id="invoice_url" value="" />
                                @endif
                            </div>
                          <a href="javascript:void(0)" class="click-enlarge text-color d-none">CLICK TO ENLARGE</a>
                        </div>
                        <div class="col-xl-8 col-lg-4 col-md-4 col-sm-12 ol-12">
                          <div class="invoice-title mb-3">
                            <p class="text-uppercase">Version History</p>
                          </div>
                            <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="date_entered">Date Entered <span class="danger">*</span></label>
                                    <input type="text" class="form-select" name="date_entered" id="date_entered" value="{{ (!empty($invoice)) ? \Carbon\Carbon::parse($invoice->date_entered)->format('d-m-Y') : '' }}" placeholder="SELECT"/>
                                </div>
                              </div>
                              <div class="col-lg-6">


                                <div class="form-group">

                                  <label for="entered_by">Entered By <span class="danger">*</span></label>
                                  <input type="text" class="form-control" name="entered_by" id="entered_by" value="{{ (!empty($invoice)) ? getUserName($invoice->entered_by) : '' }}" placeholder="TYPE.."/>
                               </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="received_via">Received Via <span class="danger">*</span></label>
                                  <input type="text" class="form-control" name="received_via" id="received_via" value="{{ (!empty($invoice)) ? $invoice->received_via : '' }}" placeholder="CORRESPONDENCE"/>
                               </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="invoice_date">Invoice Date <span class="danger">*</span></label>
                                    <input type="text" class="form-select" name="invoice_date" id="invoice_date" value="{{ (!empty($invoice)) ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '' }}" placeholder="SELECT"/>
                                </div>
                              </div>
                           </div>

                            <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="supplier_name">Supplier Name <span class="danger">*</span></label>
                                  <select name="supplier_name" id="supplier_name" class="form-select">
                                      <option value="">SELECT</option>
                                      @if($suppliers)
                                        @foreach ($suppliers as $supplier)
                                          <option value="{{ $supplier['id'] }}" @if($invoice->supplier_name == $supplier['id']) selected @endif>{{ $supplier['supplier_name'] }}</option>
                                        @endforeach
                                      @endif
                                  </select>
                                </div>

                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="invoice_number">Invoice Number <span class="danger">*</span></label>
                                    <input type="text" class="form-control" name="invoice_number" id="invoice_number" value="{{ (!empty($invoice)) ? $invoice->invoice_number : '' }}" placeholder="TYPE.."/>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="invoice_value">Invoice Value <span class="danger">*</span></label>
                                  <input type="text" class="form-control" name="invoice_value" id="invoice_value" value="{{ (!empty($invoice)) ? $invoice->invoice_value : '' }}" placeholder="TYPE.."/>
                              </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="invoice_ex_gst">Invoice Ex. Gst <span class="danger">*</span></label>
                                    <input type="text" class="form-control" name="invoice_ex_gst" id="invoice_ex_gst" value="{{ (!empty($invoice)) ? $invoice->invoice_ex_gst : '' }}" placeholder="TYPE.."/>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="terms">Terms <span class="danger">*</span></label>
                                    <select name="term" id="term" class="form-select">
                                      <option value="">SELECT</option>
                                      @if($terms)
                                        @foreach ($terms as $term)
                                            <option value="{{ $term['id'] }}" @if($invoice->term == $term['id']) selected @endif>{{ $term['value'] }}</option>
                                        @endforeach
                                      @endif
                                  </select>
                                </div>
                              </div>
                              <div class="col-lg-4 d-none other_term">
                                    <div class="form-group">
                                        <label for="other_term">Other Term <span class="danger">*</span></label>
                                        <input type="text" name="other_term" id="other_term" class="form-control" placeholder="Other Term" />
                                    </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="assigned_to">Assigned To <span class="danger">*</span></label>
                                    <select name="assigned_to" id="assigned_to" class="form-select">
                                      <option value="">SELECT</option>
                                      @if($project_managers)
                                        @foreach ($project_managers as $manager)
                                            <option value="{{ $manager['id'] }}" @if($invoice->assigned_to == $manager['id']) selected @endif >{{ $manager['name'] }}</option>
                                        @endforeach
                                      @endif
                                  </select>
                                </div>
                              </div>
                            </div>

                        </div>
                      </div>

                      <div class="row">
                            <div class="col-lg-12">
                                <div class="invoice_table_list">
                                    <table class="table table-bordered">
                                       <thead>
                                          <tr>
                                             <th>Category</th>
                                             <th>Item</th>
                                             <th>Vaule</th>
                                             <th></th>
                                          </tr>
                                       </thead>
                                       <tbody id="invoice_table_list">
                                            <tr>
                                                <td>
                                                    <select name="invoice[0][category]" id="category_0" data-route="{{ route('account.invoice.item.by.category.id') }}" class="form-select invoice_category required">
                                                        <option value="">SELECT CATEGORY</option>
                                                        @if($categories)
                                                           @foreach ($categories as $category)
                                                              <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                           @endforeach
                                                        @endif
                                                     </select>
                                                </td>
                                                <td>
                                                    <select name="invoice[0][item]" id="item_0" class="form-select required" disabled>
                                                        <option value="">SELECT ITEM</option>
                                                    </select>
                                                </td>
                                                <td>
                                                   <input type="text" name="invoice[0][value]" id="value_0"  class="form-control required invoice_value" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i> More</a>
                                                </td>
                                            </tr>
                                            <tr id="invoice_total_row">
                                                <td colspan="2" class="text-center text-uppercase">Total Invoice Value</td><td id="invoice_total_val"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                 </div>
                            </div>
                      </div>
                    </section>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
</section>
@endsection
