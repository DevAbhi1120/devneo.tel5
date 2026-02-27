@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - '.ucfirst($step_mode).' Variation')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">{{ ucfirst($step_mode) }} Variation</h3>
    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
    </div>
  </div>
</div>
<section class="content project variation">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body wizard-content">
            <div class="row">
               @include('admin.project.my_project_register_inner_calculation',['nav'=>'variation_register','id'=>$project->id])
               @include('admin.project.my_project_register_nav',['nav'=>'variation_register','id'=>$project->id])
            </div>
            <form action="{{ route('admin.project.variation.save',[$project->id]) }}" method="post" class="validation-wizard wizard-circle" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="project_id" id="project_id" value="{{ (!empty($project)) ? $project->id : 0 }}" />
                  <input type="hidden" name="form_step" id="form_step" value="{{ (!empty($variation)) ? $variation->step : 0 }}" />
                  <input type="hidden" name="final_step" id="final_step" value="{{ route('admin.project.variation.list',[$project->id]) }}" />
                  <input type="hidden" name="step_mode" id="step_mode" value="{{ $step_mode }}" />
                  <input type="hidden" name="flag" id="flag" value="0" />
                  <input type="hidden" name="variation_id" id="variation_id" value="{{ (!empty($variation)) ? $variation->id : 0 }}" />
               <!-- Step 1 -->
               <h6>Variation Step </h6>
               <section>
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="project_name">Project <span class="danger">*</span></label>
                           @php
                                if($project->project_region == 1){
                                    $project_region = 'Metro & Hills';
                                 } else if($project->project_region == 2){
                                    $project_region = 'North';
                                 }else if($project->project_region == 3){
                                    $project_region = 'South';
                                 }else if($project->project_region == 4){
                                    $project_region = 'Regional';
                                 }
                           @endphp
                           <input type="text" name="project_name" id="project_name" class="form-control readonly" value="{{ $project_region }}" readonly />
                        </div>
                        @if ($errors->has('project_name'))
                           <span class="text-danger error">{{ $errors->first('project_name') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="project_no">Project No. <span class="danger">*</span></label>
                           <input type="text" name="project_no" id="project_no" class="form-control readonly" value="{{ $project->project_number }}" readonly />
                        </div>
                        @if ($errors->has('project_no'))
                           <span class="text-danger error">{{ $errors->first('project_no') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="principal">Client <span class="danger">*</span></label>
                           <input type="text" name="principal" id="principal" class="form-control" value="{{ $project->client->client_name ?? '' }}" readonly />
                        </div>
                        @if ($errors->has('principal'))
                           <span class="text-danger error">{{ $errors->first('principal') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="client_representative">Client Representative <span class="danger">*</span></label>
                           <input type="text" name="client_representative" id="client_representative" value="{{ $project->client_representative }}" class="form-control readonly" readonly />
                        </div>
                        @if ($errors->has('client_representative'))
                           <span class="text-danger error">{{ $errors->first('client_representative') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="neo_var_no">Neo var no. <span class="danger">*</span></label>
                           <input type="text" name="neo_var_no" id="neo_var_no" class="form-control readonly" value="{{ getNeoVarNumber($project->project_number) }}" readonly />
                        </div>
                        @if ($errors->has('neo_var_no'))
                           <span class="text-danger error">{{ $errors->first('neo_var_no') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="client_var_no">Client var no.</label>
                           <input type="text" name="client_var_no" id="client_var_no" class="form-control readonly" value="{{ (!empty($variation)) ? $variation->client_var_no : '' }}" />
                        </div>
                        @if ($errors->has('client_var_no'))
                           <span class="text-danger error">{{ $errors->first('client_var_no') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="sep_portion">Sep. Portion</label>
                           <input type="text" name="sep_portion" id="sep_portion" class="form-control" value="{{ (!empty($variation)) ? $variation->sep_portion : '' }}" />
                        </div>
                        @if ($errors->has('sep_portion'))
                           <span class="text-danger error">{{ $errors->first('sep_portion') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="contract_no">Contract no. <span class="danger">*</span></label>
                           <input type="text" name="contract_no" id="contract_no" class="form-control readonly" readonly value="{{ $project->contract_number }}" />
                        </div>
                        @if ($errors->has('contract_no'))
                           <span class="text-danger error">{{ $errors->first('contract_no') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="rfi_ref_no">Rfi ref no.</label>
                           <input type="text" name="rfi_ref_no" id="rfi_ref_no" class="form-control" value="{{ (!empty($variation)) ? $variation->rfi_ref_no : '' }}" />
                        </div>
                        @if ($errors->has('rfi_ref_no'))
                           <span class="text-danger error">{{ $errors->first('rfi_ref_no') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label for="variation_description_location">Variation Description and Location <span class="danger">*</span></label>
                           <textarea class="textarea form-control" name="description" id="variation_description_location" rows="10" required>{{ (!empty($variation)) ? $variation->variation_description_location : '' }}</textarea>
                        </div>
                        @if ($errors->has('description'))
                           <span class="text-danger error">{{ $errors->first('description') }}</span>
                        @endif
                     </div>
                  </div>
               </section>
               <!-- Step 2 -->
               <h6>Variation Step </h6>
               <section>
                  <div class="row">
                     <div class="variation_table_list">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>Item Description</th>
                                 <th>Qty</th>
                                 <th>Unit</th>
                                 <th>Rate</th>
                                 <th>Amount ( Ex. Gst )</th>
                                 <th></th>
                              </tr>
                           </thead>
                           <tbody id="variation_table_list">
                              @if(isset($variation->variation_value) && $variation->variation_value->count() > 0)
                                 @foreach ($variation->variation_value as $key => $row)
                                 <tr>
                                    <td>
                                       <input
                                          type="text"
                                          class="form-control required"
                                          name="variation[{{$row->id}}][value_detail]"
                                          id="value_detail_{{$row->id}}"
                                          value="{{ $row->variation_detail ?? '' }}"
                                          placeholder="Enter description"
                                          required
                                       >
                                       <input
                                          type="hidden"
                                          name="variation[{{$row->id}}][variation_value_id]"
                                          id="variation_value_id_{{$row->id}}"
                                          value="{{ $row->id }}"
                                       />
                                    </td>
                                    <td>
                                       <input type="text" name="variation[{{$row->id}}][qty]" id="qty_{{$row->id}}" class="variation_qty form-control required" value="{{ $row->qty ?? '' }}" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode == 46" />
                                    </td>
                                    <td>
                                       <select class="form-control required" name="variation[{{$row->id}}][unit]" id="unit_{{$row->id}}" required>
                                          <option value="">Please select</option>
                                          @foreach ($units as $pricing_row)
                                          <option value="{{$pricing_row->id}}" {{ $row->unit == $pricing_row->id ? 'selected' : '' }}>
                                             {{$pricing_row->name}}
                                          </option>
                                          @endforeach
                                       </select>
                                    </td>
                                    <td>
                                       <input type="text" name="variation[{{$row->id}}][rate]" id="rate_{{$row->id}}" value="{{ $row->rate ?? '' }}" class="variation_rate form-control required" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode == 46" />
                                    </td>
                                    <td>
                                       <input type="text" name="variation[{{$row->id}}][amount]" id="amount_{{$row->id}}" value="{{ $row->amount ?? '' }}" class="form-control required" readonly />
                                    </td>
                                    <td>
                                       @if ($loop->last)
                                          <a href="javascript:void(0)" data-mode="edit" class="btn btn-primary add-more-variation-value"><i class="fa fa-plus-circle"></i> More</a>
                                       @endif
                                    </td>
                                 </tr>
                                 @endforeach
                                 <tr id="total_variation_claim_row">
                                    <td></td>
                                    <td colspan="3" class="text-center claim">TOTAL OF VARIATION CLAIM (EXC. GST)</td>
                                    <td>{{ $variation->total_variation_claim ?? '' }}</td>
                                    <td></td>
                                 </tr>
                                 <tr id="progress_claim_row">
                                    <td></td>
                                    <td colspan="3" class="text-center claim">TO BE INCLUDED IN PROGRESS CLAIM NO.</td>
                                    <td><input type="text" name="claim_no" id="claim_no" class="form-control required" value="{{ $variation->claim_no ?? '' }}" /></td>
                                    <td></td>
                                 </tr>
                              @else
                                 <tr>
                                    <td>
                                       <input type="text" name="variation[0][value_detail]" id="value_detail_0" class="form-control required" placeholder="Enter description" required />
                                       <input type="hidden" name="variation[0][variation_value_id]" id="variation_value_id_0" value="0" />
                                    </td>
                                    <td>
                                       <input type="text" name="variation[0][qty]" id="qty_0" class="variation_qty form-control required" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode == 46" />
                                    </td>
                                    <td>
                                       <select class="form-control required" name="variation[0][unit]" id="unit_0" required>
                                          <option value="">Please select</option>
                                          @foreach ($units as $pricing_row)
                                          <option value="{{$pricing_row->id}}">
                                             {{$pricing_row->name}}
                                          </option>
                                          @endforeach
                                       </select>
                                    </td>
                                    <td>
                                       <input type="text" name="variation[0][rate]" id="rate_0" class="variation_rate form-control required" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode == 46" />
                                    </td>
                                    <td>
                                       <input type="text" name="variation[0][amount]" id="amount_0" class="form-control required" readonly />
                                    </td>
                                    <td>
                                       <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-variation-value"><i class="fa fa-plus-circle"></i> More</a>
                                    </td>
                                 </tr>
                                 <tr id="total_variation_claim_row">
                                    <td></td>
                                    <td colspan="3" class="text-center claim">TOTAL OF VARIATION CLAIM (EXC. GST)</td>
                                    <td></td>
                                    <td></td>
                                 </tr>
                                 <tr id="progress_claim_row">
                                    <td></td>
                                    <td colspan="3" class="text-center claim">TO BE INCLUDED IN PROGRESS CLAIM NO.</td>
                                    <td><input type="text" name="claim_no" id="claim_no" class="form-control required" /></td>
                                    <td></td>
                                 </tr>
                              @endif
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="row">
                     <div class="box-heading further-information">
                        <h5>Further Information</h5>
                     </div>
                  </div>
                  <div class="row mt-3">
                     <div class="col-lg-6 d-inline w-auto">
                        <div class="form-group">
                           <label for="extention-days">Extension of time requested to complete above works</label>
                        </div>
                     </div>
                     <div class="col-lg-6 d-inline w-auto">
                        <div class="form-group">
                           <label for="day">Days</label>
                           <input type="text" name="number_of_day" id="number_of_day" class="form-control w-100" value="{{ $variation->number_of_day ?? '' }}" onkeypress="return event.charCode >= 48 && event.charCode <= 57" />
                        </div>
                     </div>
                  </div>
                  <div class="row mt-3">
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="prepared_by">Prepared by</label>
                           <select name="prepared_by" id="prepared_by" class="form-select">
                              <option value="">Select</option>
                              <option value="{{ Auth::user()->id }}" selected>{{ Auth::user()->name }}</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4 user_signature">
                        <div class="form-group mt-4">
                           <input type="file" name="user_signature" id="user_signature" class="form-control" />
                        </div>
                        <label id="user_signature-error" class="text-danger" for="user_signature"></label>
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="date-approval">Date Of Approval</label>
                           <input type="text" name="date_approval" id="date_approval" class="form-control" value="{{ $variation->date_approval ?? '' }}" placeholder="Select" />
                        </div>
                     </div>
                  </div>
                  @if(!empty($variation->user_signature) && $variation->user_signature)
                     <div class="row mt-3">
                        @php
                           $fileName = 'variation/'.$project->id.'/'.$variation->user_signature;
                           $url = Storage::url($fileName);
                        @endphp
                        <div class="col-lg-12 variation_signature">
                           <label for="user_signature_1" class="float-start"><strong>Signature</strong></label>
                              <div class="variation_signature_src">
                                 <img src="{{ $url }}" alt="User Signature" >
                              </div>
                        </div>
                     </div>
                  @endif
               </section>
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