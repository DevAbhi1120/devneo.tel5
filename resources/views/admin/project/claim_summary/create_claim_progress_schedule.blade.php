@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Create Claim')
@section('content')
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Create Progress Claim</h3>
    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
    </div>
  </div>
</div>
<section class="content project list claim-schedule">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
              @include('admin.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>$project->id])
              @include('admin.project.my_project_register_nav',['nav'=>'claims_summary','id'=>$project->id])
            </div>
            <form name="claim-progress-schedule" id="claim-progress-schedule" method="post" action="{{ route('admin.project.store.claim.progress.schedule',[$project->id]) }}"  class="needs-validation" enctype="multipart/form-data">
               @csrf
               <div class="card">
                  <div class="card-header">
                      <h5 class="mb-0">Claim Data</h5>
                  </div>
                  <div class="card-body" id="contract_value_container">
                     @foreach(old('code_id', ['']) as $index => $oldCodeId)
                        <div class="row claim-row align-items-end mb-2">
                           <div class="col-lg-6">
                              <div class="form-group">
                                    <select name="code_id[]" class="form-control code-select">
                                       <option value="">-- Select Code --</option>
                                       @foreach($projectCodes as $code)
                                          <option value="{{ $code->id }}" data-project_id="{{$project->id}}" data-code_id="{{ $code->code_name }}" data-max-qty="1000" {{ $code->id == $oldCodeId ? 'selected' : '' }}>{{ $code->name }}
                                          </option>
                                       @endforeach
                                    </select>
                              </div>
                           </div>
                           <div class="col-lg-5">
                              <div class="form-group">
                                    <input type="text" name="qty[]" placeholder="Qty" class="form-control" value="{{ old('qty')[$index] ?? '' }}" onkeypress="return event.charCode >= 48 && event.charCode <= 57" />
                              </div>
                           </div>
                           <div class="col-lg-1">
                              <button type="button" class="btn btn-danger btn-sm remove-row">✖</button>
                           </div>
                        </div>
                     @endforeach
                  </div>
                 
                  <div class="card-footer text-end">
                      <button type="button" class="btn btn-sm btn-primary" onclick="addContractValue()">Add More</button>
                  </div>
              </div>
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
                          <input type="text" name="original_contract_value" id="original_contract_value" value="{{ $data['contract_value'] }}" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                 @php $total_amount_claim = $data['less_certified_claims']['sum_sub_total']; @endphp
                             @else 
                                 @php $total_amount_claim = ''; @endphp
                             @endif
                             <label for="total_amount_claim">Total Amount for This Claim</label>
                             <input type="text" name="total_amount_claim" id="total_amount_claim" class="form-control" value="{{ $total_amount_claim ?? '' }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                             <span id="error-message" style="color:red; display:none;">Total Amount cannot exceed Original Contract Value.</span>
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
                        <label for="user-signature">Signature (png, jpeg, jpg)</label>
                        <input type="file" name="claim_user_signature" id="claim_user_signature" class="form-control" />
                     </div>
                     <label id="claim_user_signature-error" class="error" for="claim_user_signature"></label>
                  </div>
               </div>
                  <div class="row float-end">
                     <div class="form-group">
                        <input type="submit" class="btn btn-primary" name="submit" id="submit" value="Submit" />
                     </div>
                  </div>
            </form>
         </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
      const projectCodes = @json($projectCodes);
      function addContractValue() {
         const container = document.getElementById('contract_value_container');

         const newRow = document.createElement('div');
         newRow.classList.add('row', 'mt-2');
         let options = '<option value="">-- Select Code --</option>';
         projectCodes.forEach(code => {
               options += `<option value="${code.id}">${code.name}</option>`;
         });

         newRow.innerHTML = `
               <div class="col-lg-6">
                  <div class="form-group">
                     <select name="code_id[]" class="form-control">
                           ${options}
                     </select>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="form-group">
                     <input type="text" name="qty[]" placeholder="Qty" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                  </div>
               </div>
         `;

         container.appendChild(newRow);
      }

      document.addEventListener('DOMContentLoaded', function() {
         const originalContractValueInput = document.getElementById('original_contract_value');
         const totalAmountClaimInput = document.getElementById('total_amount_claim');
         const errorMessage = document.getElementById('error-message');

         function validateAmount() {
            const originalValue = parseFloat(originalContractValueInput.value) || 0;
            const claimValue = parseFloat(totalAmountClaimInput.value) || 0;

            if (claimValue > originalValue) {
                  errorMessage.style.display = 'block';
                  errorMessage.textContent = 'Total amount claimed cannot exceed the original contract value.';
            } else {
                  errorMessage.style.display = 'none';
            }
         }

         originalContractValueInput.addEventListener('input', validateAmount);
         totalAmountClaimInput.addEventListener('input', validateAmount);
      });

      function addContractValue() {
         let $firstRow = $('.claim-row').first().clone();
         let usedValues = [];

         $('.code-select').each(function () {
            let val = $(this).val();
            if (val) {
                  usedValues.push(val);
            }
         });

         $firstRow.find('select').val('');
         $firstRow.find('input').val('');

         $firstRow.find('select option').each(function () {
            if (usedValues.includes($(this).val())) {
                  $(this).remove(); 
            }
         });

         $firstRow.find('.remove-row').show();

         $('#contract_value_container').append($firstRow);
      }

      $(document).ready(function () {
         $('.claim-row:first .remove-row').hide();
      });

      $(document).on('click', '.remove-row', function () {
         $(this).closest('.claim-row').remove();
      });

      $(document).ready(function () {
         const getClaimProgressScheduleData = @json(\App\Models\ClaimProgressScheduleList::get());

         const getProjectPricingSchedule = @json(\App\Models\ProjectPricingSchedules::get());

         console.log(getProjectPricingSchedule,'getProjectPricingSchedule================');
         function getTotalQtyForCodeId(codeId, projectId) {
            return getClaimProgressScheduleData
               .filter(item => item.code_id == codeId && item.project_id == projectId && item.qty != null)
               .reduce((total, item) => total + parseFloat(item.qty || 0), 0);
         }

         function getTotalQtyForPriceSchedule(codeId, projectId) {
            return getProjectPricingSchedule
               .filter(item => item.code_id == codeId && item.project_id == projectId && item.qty != null)
               .reduce((total, item) => total + parseFloat(item.qty || 0), 0);
         }

         // function validateCodeQtyTotals() {
         //    const codeQtyMap = {};
         //    $('#contract_value_container .claim-row').each(function () {
         //          const $row = $(this);
         //          const selectedOption = $row.find('.code-select option:selected');
         //          const codeVal = selectedOption.val();
         //          const selectedCodeId = selectedOption.data('code_id');
         //          const selectedProjectId = selectedOption.data('project_id');
         //          const totalQty = getTotalQtyForCodeId(selectedCodeId, selectedProjectId);
         //          const totalPriceScheduleQty = getTotalQtyForPriceSchedule(selectedCodeId, selectedProjectId);

         //          $row.find('.code-select option').each(function() {
         //                const $option = $(this);
         //                const optionCodeId = $option.val();
         //                if (optionCodeId == selectedCodeId) {
         //                   $option.attr('data-max-qty', totalQty);
         //                }
         //          });
         //          const maxQty = parseFloat(selectedOption.data('max-qty')) || 0;
         //          const qtyInput = $row.find('input[name="qty[]"]');
         //          const qty = parseFloat(qtyInput.val()) || 0;

         //          if (!codeVal) return;

         //          // Sum quantities for same codeVal
         //          codeQtyMap[codeVal] = (codeQtyMap[codeVal] || 0) + qty;

         //          // Check if total exceeds max allowed
         //          if (codeQtyMap[codeVal] > maxQty) {
         //             const remaining = maxQty - (codeQtyMap[codeVal] - qty);
         //             toastr.error(
         //                `Total quantity for selected code cannot exceed ${maxQty}.<br>You can only add <strong>${remaining.toFixed(2)}</strong> more.`,
         //                'Quantity Limit Exceeded'
         //             );
         //             qtyInput.val('');
         //          }
         //    });
         // }
         
         function validateCodeQtyTotals() {
            const codeQtyMap = {};
            $('#contract_value_container .claim-row').each(function () {
               const $row = $(this);
               const selectedOption = $row.find('.code-select option:selected');
               const codeVal = selectedOption.val();
               const selectedCodeId = selectedOption.data('code_id');
               const selectedProjectId = selectedOption.data('project_id');
               
               const totalQty = getTotalQtyForCodeId(selectedCodeId, selectedProjectId); 
               const totalPriceScheduleQty = getTotalQtyForPriceSchedule(selectedCodeId, selectedProjectId); 
               const availableQty = totalPriceScheduleQty - totalQty; 
               $row.find('.code-select option').each(function() {
                  const $option = $(this);
                  const optionCodeId = $option.val();
                  if (optionCodeId == selectedCodeId) {
                     $option.attr('data-max-qty', availableQty); 
                  }
               });

               const maxQty = parseFloat(selectedOption.data('max-qty')) || 0;
               const qtyInput = $row.find('input[name="qty[]"]');
               const qty = parseFloat(qtyInput.val()) || 0;

               if (!codeVal) return;
               codeQtyMap[codeVal] = (codeQtyMap[codeVal] || 0) + qty;

               if (codeQtyMap[codeVal] > maxQty) {
                  const remaining = maxQty - (codeQtyMap[codeVal] - qty);
                  // toastr.error(
                  //    `Total quantity for selected code cannot exceed ${maxQty}.<br>You can only add <strong>${remaining.toFixed(2)}</strong> more.`,
                  //    'Quantity Limit Exceeded'
                  // );
                  toastr.error(
                     `You can only add <strong>${remaining.toFixed(2)}</strong> more.`,
                     'Quantity Limit Exceeded'
                  );
                  qtyInput.val('');
               }
            });
         }
         $(document).on('input', 'input[name="qty[]"]', validateCodeQtyTotals);
         $(document).on('change', '.code-select', validateCodeQtyTotals);
      });
   </script>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection