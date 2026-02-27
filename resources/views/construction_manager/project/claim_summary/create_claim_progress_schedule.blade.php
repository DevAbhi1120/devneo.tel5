@extends('layouts.construction_manager.master.master',['layout'=>'project'])
@section('title', 'NEO - Create Claim')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Create Claim</h3>
    </div>
  </div>
</div>
<section class="content project list claim-schedule">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
              @include('construction_manager.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>$project->id])
              @include('construction_manager.project.my_project_register_nav',['nav'=>'claims_summary','id'=>$project->id])
            </div>
            <form name="claim-progress-schedule" id="claim-progress-schedule" method="post" action="{{ route('construction.manager.project.store.claim.progress.schedule',[$project->id]) }}"  class="needs-validation" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="contract">Contract</label>
                        <p class="info">
                           {{ getContractNameByID($project->contract_type) }}
                        </p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="client">Client </label>
                        <p class="info">
                           {{ ($project->client ? $project->client->client_name : '' )}}
                        </p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="superintendent">Superintendent</label>
                        <p class="info">{{ $project->superintendent ?? '' }}</p>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="project_number">Neo Project Number</label>
                        <p class="info">{{ $project->project_number ?? '' }}</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="client_ref_no">Client REF NO.</label>
                        <p class="info">{{ ($project->client ? $project->client->client_phone : '' )}}</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="period_end">Period End</label>
                        <input type="text" name="period_end" id="period_end" readonly class="form-control"/>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <label for="original_contract_value">Original Contract Value</label>
                        <input type="text" name="original_contract_value" id="original_contract_value" value ="{{ $data['contract_value'] }}"  class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                     </div>
                  </div>
               </div>
               @if(isset($data['approval_variations']['variations']) && is_array($data['approval_variations']['variations']) && count($data['approval_variations']['variations']) > 0)
                  <div class="row">
                     <div class="approval-variation-section"> 
                        <h2>Plus: Approval Variations</h2> 
                     </div>
                     @if(is_array($data['approval_variations']['variations']) && !empty($data['approval_variations']['variations']))
                        @foreach ($data['approval_variations']['variations'] as $key=>$variation)
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <label for="contract_adjustments">Contract Adjustments</label>
                                 <input type="text" name="contract_adjustment[]" id="contract_adjustment_{{ $key }}" value ="{{ $variation['revised_contract_value'] }}"  class="form-control required" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                              </div>
                              <div class="form-group">
                                 <label for="project_variation_date">Project variations to date</label>
                                 <input type="text" name="project_variation_date[]" id="project_variation_date_{{ $key }}" value ="{{ \Carbon\Carbon::parse($variation['project_variation_date'])->format('d-m-Y') }}"  class="form-control variation_date required" />
                              </div>
                           </div>
                        @endforeach

                        <div class="col-lg-12">
                           <div class="form-group">
                              <label for="revised_contract_value">Revised Contract Value</label>
                              <input type="text" name="revised_contract_value" id="revised_contract_value" value ="{{ $data['approval_variations']['sum_revised_contract_value'] }}"  class="form-control required" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                           </div>
                        </div>
                     @endif
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label for="value_of_work">Value of work completed from attached schedule</label>
                           <input type="text" name="value_of_work" id="value_of_work"  value ="{{ $data['value_of_work_completed'] }}"  class="form-control required" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                        </div>
                     </div>
                  </div>
               @endif

               @if(isset($data['less_certified_claims']['claims']) && is_array($data['less_certified_claims']['claims']) && count($data['less_certified_claims']['claims']) > 0)
                  <div class="row">
                     <div class="approval-variation-section"> 
                        <h2>Less: Previously Certified</h2> 
                     </div>
                     @if(is_array($data['less_certified_claims']['claims']) && !empty($data['less_certified_claims']['claims']))
                        @foreach ($data['less_certified_claims']['claims'] as $key=>$claim)
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <label for="progress_claim_approval_value">Progress Claim {{ $key }}</label>
                                 <input type="text" name="progress_claim_approval_value[]" id="progress_claim_approval_value_{{ $key }}" value ="{{ $claim['approved_value'] }}"  class="form-control required" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                              </div>
                              <div class="form-group">
                                 <label for="progress_claim_payment_recieved">Progress Claim {{ $key }}</label>
                                 <input type="text" name="progress_claim_payment_recieved[]" id="progress_claim_payment_recieved_{{ $key }}" value ="{{ \Carbon\Carbon::parse($claim['payment_received'])->format('d-m-Y') }}"  class="form-control payment_received required" />
                              </div>
                           </div>
                        @endforeach

                        <div class="col-lg-12">
                           <div class="form-group">
                              <label for="progress_claim_sub_total">Sub Total</label>
                              <input type="text" name="progress_claim_sub_total" id="progress_claim_sub_total" value ="{{ $data['less_certified_claims']['sum_sub_total'] }}"  class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                           </div>
                        </div>
                     @endif
                  </div>
               @endif

               <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group">
                        @if(isset($data['less_certified_claims']['claims']) && is_array($data['less_certified_claims']['claims']) && count($data['less_certified_claims']['claims']) > 0)
                              @php $total_amount_claim    = $data['less_certified_claims']['sum_sub_total']; @endphp
                           @else 
                              @php $total_amount_claim    = ''; @endphp
                        @endif
                        <label for="total_amount_claim">Total Amount this claim</label>
                        <input type="text" name="total_amount_claim" id="total_amount_claim" class ="form-control" value="{{ $total_amount_claim ?? '' }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="invoice_total">Invoice Total</label>
                        <input type="text" name="invoice_total" id="invoice_total" class ="form-control" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57"/>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="date">Date</label>
                        <input type="text" name="claim_date" id="claim_date" class="form-control claim_date" />
                     </div>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-6 user_signature">
                     <div class="form-group">
                        <label for="user-signature">Signature</label>
                        <input type="file" name="claim_user_signature" id="claim_user_signature" class="form-control" />
                     </div>
                     <label id="claim_user_signature-error" class="error" for="claim_user_signature"></label>
                  </div>
               </div>
               @if(isset($data['approval_variations']['variations']) && is_array($data['approval_variations']['variations']) && count($data['approval_variations']['variations']) > 0)
                  <div class="row float-end">
                     <div class="form-group">
                        <input type="submit" class="btn btn-primary" name="submit" id="submit" value="Submit" />
                     </div>
                  </div>
                  @else
                  <div class="row">
                     <div class="form-group">
                        <p class="text-center"> No Found approval variation for this project </p>
                     </div>
                  </div>
               @endif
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
  @include('construction_manager.flash_message.message')
@endsection