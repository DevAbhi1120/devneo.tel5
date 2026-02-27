@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Contract Adjustment Create')
@section('content')

<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Contract Adjustment</h3>
         <div class="d-inline-block align-items-center">
           
         </div>
      </div>
   </div>
</div>
<section class="content edit">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('hr.update.contract.adjustment',[$contract->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="{{ $contract->employee_name ?? old('employee_name') }}"  />
                                 <div id="suggestions"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="client_abn">Reason for Adjustment <span class="danger">*</span></label>
                                 <select class="form-control" name="reason_for_adjustment" id="reason_for_adjustment" >
                             			<option value="">Please Select</option>
                             			<option value="end_of_probation" {{ ($contract->reason_for_adjustment == 'end_of_probation' ) ? 'selected' : '' }}>End of Probation</option>
                             			<option value="casual_to_fulltime" {{ ($contract->reason_for_adjustment == 'casual_to_fulltime' ) ? 'selected' : '' }}>Casual to Fulltime</option>
                             			<option value="performance_based_pay_increase" {{ ($contract->reason_for_adjustment == 'performance_based_pay_increase' ) ? 'selected' : '' }}>Performance based pay increase</option>
                             			<option value="promotion" {{ ($contract->reason_for_adjustment == 'promotion' ) ? 'selected' : '' }}>Promotion</option>
                             			<option value="demotion" {{ ($contract->reason_for_adjustment == 'demotion' ) ? 'selected' : '' }}>Demotion</option>
                             			<option value="other" {{ ($contract->reason_for_adjustment == 'other' ) ? 'selected' : '' }}>Other</option>
                                 </select>                                
                              </div>
                           </div>
                           <div class="col-md-3" id="other_reason" style="display: none;">
                              <div class="form-group">
                                <label class="">Other Reason</label>
                                <input type="text" class="form-control" name="other_reason"  placeholder="Type Reason"  value="{{ $contract->other_reason }}"  />
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="client_phone">Supporting Narration <span class="danger">*</span></label>
                                 <textarea name="supporting_narration" class="form-control" rows="1" id="supporting_narration" placeholder="Supporting Narration">{{ $contract->supporting_narration ?? old('supporting_narration')}}</textarea>
                              </div>
                              
                           </div>
                        </div>

                        <div class="heading"><h3 class="with-border">REVISED PAY RATE IF APPLICABLE</h3></div>
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="payment_type">Payment Type<span class="danger">*</span></label>
                                 <select class="form-control" name="payment_type" id="payment_type" required>
                          			<option value="">Please Select</option>
                          			<option value="salery" {{ ($contract->payment_type == 'salery' ) ? 'selected' : '' }}>Salary</option>
                          			<option value="hourly_rate" {{ ($contract->payment_type == 'hourly_rate' ) ? 'selected' : '' }}>Hourly Rate</option>
                                 </select> 
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="revised_amount">Revised Amount<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="revised_amount" id="revised_amount" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ $contract->revised_payment }}" />
                              </div>
                           </div>                         
                        </div>

                        <div class="heading"><h3 class="with-border">REVISED CONDITIONS IF APPLICABLE</h3></div>
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="revised_proposed_conditions">Revised Proposed Conditions<span class="danger">*</span></label>
                                 <textarea name="revised_proposed_conditions" class="form-control" rows="1" id="revised_proposed_conditions" >{{ $contract->proposed_condition ?? old('proposed_condition')}}</textarea>
                                
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="proposed_effective_date">Proposed Effective Date <span class="danger">*</span></label>
                                 <input type="date" class="form-control" min="{{ date('Y-m-d') }}" name="proposed_effective_date" id="proposed_effective_date"  value="{{ $contract->effective_date }}"  placeholder="Proposed Effective Date" autocomplete="no" />                                
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="proposed_by">Proposed By<span class="danger">*</span></label>
                                 <select class="form-control" name="proposed_by" id="proposed_by">
                                 	<option value="">Please Select</option>
                                 	@foreach($proposedByUsers as $value)
                          				<option value="{{ $value->id }}" {{ ($contract->proposed_by_id == $value->id ) ? 'selected' : '' }}>{{ $value->name }}</option>
                          			@endforeach
                                 </select> 
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="to_be_approved_by">To Be Approved By<span class="danger">*</span></label>
                                 <select class="form-control" name="to_be_approved_by" id="to_be_approved_by">
                                 	<option value="">Please Select</option>
                          			@foreach($tobeApprovedUsers as $val)
                          				<option value="{{ $val->id }}" {{ ($contract->to_be_approved_id == $val->id ) ? 'selected' : '' }}>{{ $val->name }}</option>
                          			@endforeach
                                 </select> 
                              </div>
                           </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                 <label class="date">DATE<span class="danger">*</span></label>
                                 <input type="date" class="form-control" min="{{ date('Y-m-d') }}" name="date" id="date"  value="{{ $contract->date }}" />
                              </div>
                         	</div>
                        </div>
                       
                     </div>
                     <div class="col-3 client_logo">
                        <div class="form-group">
                           <label for="client_logo" class="mb-2">SIGNATURE<span class="danger">*</span></label>
                           <input type="file" name="signature"  id="client_logo" class="form-control" value="" />
                           <label id="client_logo-error" class="error" for="client_logo"></label>
                        </div>
                    
                     </div>
                  </div>
               </div>
               <!-- /.box-body -->
               <div class="box-footer text-center">
                  <button type="submit" class="btn btn-primary">
                  <i class="ti-save-alt"></i> Submit
                  </button>
               </div>
            </form>
         </div>
         <!-- /.box -->
      </div>
   </div>
   <!-- /.row -->
</section>
@endsection
<script>
	var url="{{ route('hr.get.all.employees') }}";
</script>
@section('flash')
  @include('hr.new_form.flash_message.message')
@endsection