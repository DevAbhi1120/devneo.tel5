@extends('layouts.account_admin.master.master',['layout'=>'invoice'])
@section('title', 'NEO Upload New Invoice')
@section('content')
<!-- <style>
	.select2-container {
		display: block !important;
	}
</style> -->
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
	<div id="toastMessage"></div>
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="row align-items-start">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-flex px-0">
              <div class="box-body wizard-content">
                <form  name="upload-invoice" class="upload-invoice tab-wizard vertical wizard-circle" action="{{ route('account.admin.invoice.store.upload') }}" enctype="multipart/form-data">
                  <input type="hidden" name="form_step" id="form_step" value="{{ (!empty($invoice)) ? $invoice->step : 1 }}" />
                  <input type="hidden" name="invoice_id" id="invoice_id" value="{{ (!empty($invoice)) ? $invoice->id : 0 }}" />
                  <input type="hidden" name="final_step" id="final_step" value="{{ route('account.admin.invoice.upload.list') }}" />
                  <input type="hidden" name="step_mode" id="step_mode" value="{{ $step_mode }}" />
                  <input type="hidden" name="upload_path" id="upload_path" value="{{ $upload_path }}" />
                  <input type="hidden" name="total_invoice_amount" id="total_invoice_amount" value="" />
                    <h6>Upload Invoice</h6>
                    <section>
					<div class="row">
                          @if(isset($invoice) && $invoice)

                            <div class="col-lg-6 {{ $cls }}">
                              @php
                                  $fileName            = 'invoice/'.$invoice->created_by.'/entering_process'.'/'.$invoice->invoice_path;
                                  $invoice_url         = Storage::url($fileName);
                              @endphp
                              <!-- <img src="{{ $invoice_url }}" id="invoice_img" class="img-fluid" /> -->
                             <a href="{{ $invoice_url }}" download="">Download</a>
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label for="upload_invoice">Upload Invoice <span class="danger">*</span></label>
                                <input type="file" name="upload_invoice" id="upload_invoice" class="form-control dropify" data-default-file="{{ $invoice_url }}" />
                              </div>
                              <label id="upload_invoice-error" class="text-danger" for="upload_invoice"></label>
                            </div>
                            @else
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label for="upload_invoice">Upload Invoice <span class="danger">*</span></label>
                                <input type="file" name="upload_invoice" id="upload_invoice" class="form-control dropify" value="" />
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
								@if(isset($invoice) && $invoice)
                                    @php
                                        $fileName            = 'invoice/'.$invoice->created_by.'/entering_process'.'/'.$invoice->invoice_path;

                                        $invoice_url         = Storage::url($fileName);
                                    @endphp
									<a href="{{ $invoice_url }}" download="" >Download</a>
                                    {{-- <img src="{{ $invoice_url }}" id="invoice_img" class="img-fluid"> --}}
                                {{-- @else
                                    <img src="" id="invoice_img" class="img-fluid"> --}}
                                @endif

                                {{-- @if($invoice_url)
                                    <input type="hidden" name ="invoice_url" id="invoice_url" value="{{ $invoice_url }}" />
                                @else
                                    <input type="hidden" name ="invoice_url" id="invoice_url" value="" />
                                @endif --}}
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
                                  <input type="text" class="form-control" name="entered_by" readonly id="entered_by" value="{{ empty($invoice->entered_by) ? Auth::user()->name : $invoice->entered_by }}" placeholder="TYPE.."/>
                               </div>
                              </div>
                            </div>
                            <div class="row">
                              <!--<div class="col-lg-6">-->
                              <!--  <div class="form-group">-->
                              <!--    <label for="received_via">Received Via <span class="danger">*</span></label>-->
                              <!--    <input type="text" class="form-control" name="received_via" id="received_via" value="{{ (!empty($invoice)) ? $invoice->received_via : '' }}" placeholder="CORRESPONDENCE"/>-->
                              <!-- </div>-->
                              <!--</div>-->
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
										<select name="supplier_name" id="supplier_name" class="form-select ">
											<option value="">SELECT</option>
											@if(isset($suppliers) && $suppliers)
												@foreach ($suppliers as $supplier)
												<option value="{{ $supplier['id'] }}" 
													{{ isset($invoice) && $supplier['id'] == $invoice->supplier_name ? 'selected' : '' }}>
													{{ isset($supplier['supplier_name']) ? $supplier['supplier_name'] : '' }}
												</option>
												@endforeach
											@endif
										</select>                                
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label for="invoice_number">Invoice Number<span class="danger">*</span></label>
										<input type="text" class="form-control" name="invoice_number" id="invoice_number" value="{{ (!empty($invoice)) ? $invoice->invoice_number : '' }}" placeholder="TYPE.."/>
									</div>
								</div>
                            </div>
                            <div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label for="invoice_value">Invoice Value Inc. Gst <span class="danger">*</span></label>
										{{-- <input type="text" class="form-control invoice_inc_gst" name="invoice_value" id="invoice_value" value="{{ (!empty($invoice)) ? $invoice->invoice_value : '' }}" placeholder="TYPE.."/> --}}
										<input type="text"
											name="invoice_value"
											id="invoice_value"
											class="form-control invoice_inc_gst"
											value="{{ (!empty($invoice)) ? $invoice->invoice_value : '' }}"
											placeholder="TYPE.."
											inputmode="decimal"
											oninput="this.value = this.value
												.replace(/[^0-9.]/g, '')         // remove non-numeric/non-dot
												.replace(/^(\d*\.\d{0,2}).*$/, '$1') // allow only 2 decimals
												.replace(/(\..*)\./g, '$1');     // prevent more than 1 dot"
										/>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label for="invoice_ex_gst">Invoice Value Exc. Gst <span class="danger">*</span></label>
										<input type="text" class="form-control invoice_exc_gst" name="invoice_ex_gst" id="invoice_ex_gst" value="{{ (!empty($invoice)) ? $invoice->invoice_ex_gst : '' }}" placeholder="TYPE.."/>
									</div>
								</div>
								{{-- <div class="col-lg-6">
									<div class="form-group">
										<label for="due_date">Due Date<span class="danger">*</span></label>
										<input type="date" class="form-control" id="due_date" name="due_date" id="due_date" value="{{ (!empty($invoice)) ? $invoice->due_date : '' }}" placeholder="SELECT"/>
									</div>
								</div> --}}
                            </div>
                            <div class="row">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="terms">Terms <span class="danger">*</span></label>
                                    <select name="term" id="term" class="form-select ">
                                      <option value="">SELECT</option>
                                      @if(isset($terms) && count($terms) > 0)
                                          @foreach ($terms as $term)
                                              <option value="{{ $term['id'] }}" 
                                                  {{ isset($invoice) && $term['id'] == $invoice->term ? 'selected' : '' }}>
                                                  {{ $term['value'] }}
                                              </option>
                                          @endforeach
                                      @else
                                          <option disabled>No terms available</option>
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
                                    <select name="assigned_to" id="assigned_to" class="form-select ">
                                      <option value="">SELECT</option>
                                      @if(isset($project_managers) && count($project_managers) > 0)
                                          @foreach ($project_managers as $manager)
                                              <option value="{{ $manager['id'] }}" 
                                                  {{ isset($invoice) && $manager['id'] == $invoice->assigned_to ? 'selected' : '' }}>
                                                  {{ $manager['name'] }}
                                              </option>
                                          @endforeach
                                      @else
                                          <option disabled>No project managers available</option>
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
											<th>Value</th>
											<th></th>
										</tr>
									</thead>
									<tbody id="invoice_table_list">
										@if(isset($invoice_category) && $invoice_category)
										@foreach($invoice_category as $key => $invCat)
										<tr>
											<td>
												<select name="invoice[{{$key}}][category]" id="category_{{$key}}" data-item={{$invCat['category_id']}} data-route="{{ route('account.admin.invoice.item.by.category.id') }}" class="form-select invoice_category required">
												<option value="">SELECT CATEGORY</option>
												@if($categories)
													@foreach ($categories as $category)
														<option value="{{ $category['id'] }}" {{isset($category['id']) && $category['id'] == $invCat['type'] ? 'selected' : ''}}>{{ $category['name'] }}</option>
													@endforeach
												@endif
												</select>
											</td>
											<td>
												<select name="invoice[{{$key}}][item]" id="item_{{$key}}" class="form-select required" disabled>
													<option value="">SELECT ITEM</option>
												</select>
											</td>
											<td>
												<input type="text" name="invoice[{{$key}}][value]" id="value_{{$key}}" value="{{isset($invCat['price']) && $invCat['price'] ? $invCat['price'] : ''}}" class="form-control required invoice_value" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
											</td>
											<td class="text-center">
												<a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i> More</a>
											</td>
										</tr>
										@endforeach
										@else
										<tr>
											<td>
												<select name="invoice[0][category]" id="category_0" data-route="{{ route('account.admin.invoice.item.by.category.id') }}" class="form-select invoice_category required">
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
										@endif
										<tr id="invoice_total_row">
											<td colspan="2" class="text-center text-uppercase">Total Invoice Value</td><td id="invoice_total_val">{{isset($invoice->total_invoice_amount) && $invoice->total_invoice_amount ? '$ '.$invoice->total_invoice_amount : ''}}</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</section>

				<input type="hidden" name="is_submit" value="{{ $step_mode === 'edit' && empty($invoice->approved_status) ? 1:0}}" />
				@if($step_mode === 'edit' && !empty($invoice->approved_status))
					{{-- @if(isset($invoice) && $invoice->approved_status === 'approved' || $invoice->approved_status === 'disputed') --}}
					<h6>Approval or Dispute</h6>
					<section>
					@if(isset($invoice) && $invoice->approved_status === 'approved' || $invoice->approved_status === 'disputed')
						@if(isset($invoice) && $invoice->approved_status === 'disputed')
						<div class="row">
							<div class="col-lg-6 mb-3">
								<div class="form-group">
									<label for="new_claim_value">New Claim Value</label>
									<input type="text" id="new_claim_value" 
										name="new_claim_value"
										value="{{ isset($invoice) ? $invoice->new_claim_value : '' }}" 
										class="form-control" 
										inputmode="decimal"
										oninput="this.value = this.value
											.replace(/[^0-9.]/g, '')         // allow only numbers and decimal
											.replace(/^(\d*\.\d{0,2}).*$/, '$1') // limit to 2 decimal places
											.replace(/(\..*)\./g, '$1');" />
								</div>
							</div>

							<div class="col-lg-6 mb-3">
								<div class="form-group">
									<label for="new_approved_amount">New Approved Amount</label>
									<input type="text" id="new_approved_amount" name="new_approved_amount" 
										value="{{ isset($invoice) ? $invoice->new_approved_amount : '' }}" 
										class="form-control" readonly />
								</div>
							</div>
						</div>

						@endif
						<div class="row">
							<div class="col-lg-12 mb-3">
								<div class="form-group">
									<label for="approved_status">Approval Status</label>
									<select id="approved_status" class="form-select required" disabled>
										<option value="">SELECT</option>
										<option value="approved" {{ isset($invoice) && $invoice->approved_status == 'approved' ? 'selected' : '' }}>Approved</option>
										<option value="disputed" {{ isset($invoice) && $invoice->approved_status == 'disputed' ? 'selected' : '' }}>Disputed</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-6 mb-3" id="approve_fields" style="display: none;">
								<div class="form-group">
									<label for="status">Payment Status</label>
									<select class="form-select required" disabled>
										<option value="">SELECT</option>
										<option value="0" {{ isset($invoice) && $invoice->status == 0 ? 'selected' : '' }}>Unpaid</option>
										<option value="1" {{ isset($invoice) && $invoice->status == 1 ? 'selected' : '' }}>Paid</option>
									</select>
								</div>
							</div>
							<div class="col-lg-6 mb-3">
								<div class="form-group">
									<label for="project_number">Project Number</label>
									<select class="form-select required" disabled>
										<option value="">SELECT</option>
										@if(isset($projects) && $projects)
											@foreach ($projects as $project)
											<option value="{{ $project['id'] }}" {{isset($invoice->project_number) && $project->id == $invoice->project_number ? 'selected' : ''}}>{{ $project['project_number'] }}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-lg-6 mb-3" id="e_signature_fields" style="display: block;">
								<label for="invoice_e_signature">E-Signature</label>
								{{-- <input
									type="file"
									name="invoice_e_signature"
									id="invoice_e_signature"
									class="form-control"
									accept="image/*"
									@if(!isset($invoice) || !$invoice->invoice_e_signature) required @endif
								/>
								<small class="text-muted">Drag & drop or click to upload related documents</small> --}}
								<p class="mb-1">Preview:</p>
								@if(isset($invoice) && $invoice && $invoice->invoice_e_signature)
									<img src="{{ asset('storage/invoice_signatures/' . basename($invoice->invoice_e_signature)) }}" id="invoice_img" style="max-width: 200px; max-height: 200px;" class="img-fluid">
								@endif
							</div>
							<div class="col-lg-6 mb-3" id="dispute_fields" style="display: none;">
								<label for="dispute_files">Disputed Correspondence<span class="text-danger">*</span></label>
								{{-- <input type="file" name="dispute_files" id="dispute_files" class="form-control" accept="image/*" />
								<small class="text-muted">Drag & drop or click to upload related documents</small> --}}
								<p class="mb-1">Preview:</p>
								@if(isset($invoice) && $invoice && $invoice->dispute_files)
									<img src="{{ asset('storage/invoice_signatures/' . basename($invoice->dispute_files)) }}" id="invoice_img" style="max-width: 200px; max-height: 200px;" class="img-fluid">
								@endif
							</div>
							<div class="col-lg-6 mb-3">
								<div class="form-group">
									<label for="comment">Comment</label>
									<textarea id="comment" readonly class="form-control" rows="4" placeholder="Enter your comment">{{ isset($invoice) ? $invoice->comment : '' }}</textarea>
								</div>
							</div>
						</div>
						@if(isset($invoice) && $invoice->approved_status === 'disputed')
						<div class="row" id="dispute_payment_type_update">
							<div class="col-lg-12 mb-3">
								<div class="form-group">
									<label for="payment_type">Approval Status</label>
									<select name="dispute_payment_type" id="payment_type" class="form-select" disabled>
										<option value="">SELECT</option>
										<option value="approved_for_payment" data-invoice-id="{{ isset($invoice->id) && $invoice->id ? $invoice->id : '' }}" data-value="{{ isset($invoice->invoice_value) && $invoice->invoice_value ? $invoice->invoice_value : 0 }}" {{ isset($invoice) && $invoice->dispute_payment_type == 'approved_for_payment' ? 'selected' : '' }}>Approve For Payment</option>
										<option value="approved_for_part_payment" data-invoice-id="{{ isset($invoice->id) && $invoice->id ? $invoice->id : '' }}" data-value="{{ isset($invoice->invoice_value) && $invoice->invoice_value ? $invoice->invoice_value : 0 }}" {{ isset($invoice) && $invoice->dispute_payment_type == 'approved_for_part_payment' ? 'selected' : '' }}>Approve For Part Payment</option>
										<option value="approved_for_void" {{ isset($invoice) && $invoice->dispute_payment_type == 'approved_for_void' ? 'selected' : '' }}>Void</option>
									</select>
								</div>
							</div>
							
							<div class="col-lg-6 mb-3" id="approved_value_group" style="display: none;">
								<div class="form-group">
									<label for="approved_value">Approved Amount </label>
									<input type="text" id="approved_value" value="{{ isset($invoice) ? $invoice->approved_value : '' }}" class="form-control" disabled />
								</div>
							</div>

							<div class="col-lg-6 mb-3" id="due_value_group" style="display: none;">
								<div class="form-group">
									<label for="due_value">Due Amount </label>
									<input type="text" id="due_value" value="{{ isset($invoice) ? $invoice->due_value : '' }}" readonly class="form-control required" required />
								</div>
							</div>

							<div class="col-lg-6 mb-3" id="approved_e_signature_group" style="display: none;">
								<div class="form-group">
									<label for="approved_e_signature">Approved E-Signature</label>
									{{-- <input type="file" id="approved_e_signature" name="approved_e_signature" class="form-control" accept="image/*" />
									<small class="text-muted">Drag & drop or click to upload related documents</small> --}}
									<p class="mb-1">Preview:</p>
									@if(isset($invoice) && $invoice && $invoice->approved_e_signature)
										<img src="{{ asset('storage/invoice_signatures/' . basename($invoice->approved_e_signature)) }}" id="invoice_img" style="max-width: 200px; max-height: 200px;" class="img-fluid">
									@endif
								</div>
							</div>
							<div class="col-lg-6 mb-3" id="part_payment_note_group" style="display: none;">
								<div class="form-group">
									<label for="payment_note">Note for Payment</label>
									<textarea id="payment_note" readonly class="form-control required" required>{{ isset($invoice) ? $invoice->payment_note : '' }}</textarea>
								</div>
							</div>
						</div>
						@endif
						@endif
					</section>
					{{-- @endif --}}
				@endif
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
