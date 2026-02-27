@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Company Induction View')
@section('content')
<div class="content-header view subcontractor">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Company Induction</h3>
         <div class="d-inline-block align-items-center">
            
         </div>
      </div>
   </div>
</div>

<section class="content view">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <div class="row">
				<div class="box-body">
					<div class="row">
						<div class="col-lg-4">
							<div class="form-group">
								<label for="business_name">Employee Name</label>
								<p>{{ isset($contract) ? $contract->employee_name : '' }}</p>
							</div>
						</div>                    
						<div class="col-lg-4">
							<div class="form-group">
								<label for="rep_name">REASON FOR ADJUSTMENT</label>
								<p>{{ isset($contract) ? $contract->reason_for_adjustment : '' }}</p>
							</div>
						</div>
						@if(isset($contract) && $contract->reason_for_adjustment == 'other')
							<div class="col-lg-4">
								<div class="form-group">
									<label for="rep_name">OTHER REASON</label>
									<p>{{ $contract->other_reason }}</p>
								</div>
							</div>
						@endif
					</div> 
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group">
								<label for="business_name">SUPPORTING NARRATION</label>
								<p>{{ isset($contract) ? $contract->supporting_narration : '' }}</p>
							</div>
						</div>                    
					</div> 
					<div class="heading">
						<h3 class="with-border">REVISED PAY RATE IF APPLICABLE</h3>
					</div>    
					<div class="row">
						<div class="col-lg-4">
							<div class="form-group">
								<label for="business_name">PAYMENT TYPE</label>
								<p>
									@if(isset($contract->payment_type) && $contract->payment_type == 'salery')
										Salary
									@else
										Hourly Rate
									@endif
									{{-- {{ isset($contract) ? $contract->payment_type : '' }} --}}
								</p>
							</div>
						</div>                    
						<div class="col-lg-4">
							<div class="form-group">
								<label for="rep_name">REVISED AMOUNT</label>
								<p>{{ isset($contract) ? $contract->revised_payment : '' }}</p>
							</div>
						</div>                     
					</div> 
			
					<div class="heading">
						<h3 class="with-border">REVISED CONDITIONS IF APPLICABLE</h3>
					</div>    
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group">
								<label for="business_name">REVISED PROPOSED CONDITIONS</label>
								<p>{{ isset($contract) ? $contract->proposed_condition : '' }}</p>
							</div>
						</div>                    
						<div class="col-lg-3">
							<div class="form-group">
								<label for="rep_name">PROPOSED EFFECTIVE DATE</label>
								<p>{{ isset($contract) ? $contract->effective_date : '' }}</p>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="rep_name">PROPOSED BY</label>
								<p>{{ isset($contract) && isset($contract->proposed_by_id) ? $contract->proposed_by_id : '' }}</p>
							</div>
						</div>  
						<div class="col-lg-3">
							<div class="form-group">
								<label for="rep_name">TO BE APPROVED BY</label>
								<p>{{ isset($contract) && isset($contract->to_be_approved_id) ? $contract->to_be_approved_id : '' }}</p>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="rep_name">DATE</label>
								<p>{{ isset($contract) && isset($contract->date) ? $contract->date : '' }}</p>
							</div>
						</div> 
						<div class="col-lg-3">
							<div class="form-group widget-user-image">
								<label for="rep_name">Signature</label>
								<p>
									<img src="{{ isset($contract->signature) && $contract->signature ? App\Http\Traits\NewFormTrait::getsignatureUrl($contract->signature) : '' }}" alt="Client Signature">
								</p>
							</div>
						</div>                      	
					</div> 
					<div class="row">
						<div class="form-group text-center">
							<a href="{{ route('hr.contract.adjustment.list') }}">
								<button class="btn btn-primary text-uppercase">BACK</button>
							</a>
						</div>
					</div>
				</div>
			</div>
			
         </div>
         <!-- /.box -->
      </div>
   </div>
   <!-- /.row -->
</section>
@endsection