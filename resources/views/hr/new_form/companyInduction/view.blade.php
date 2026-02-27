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
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">Employee Name</label>
	                           <p>{{ $induction->employee_name  }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">DATE OF INDUCTION</label>
	                           <p>{{ $induction->date_of_induction }}</p>
	                        </div>
                     	</div>
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">EMPLOYMENT COMMENCEMENT DATE</label>
	                           <p>{{ $induction->emp_com_date  }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">INDUCTION CONDUCTED BY</label>
	                           <p>{{ $induction->induction_conducted_by }}</p>
	                        </div>
                     	</div>
                  	</div>

                  	<div class="row">
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">BANK DETAILS PROVIDED</label>
	                           <p>{{ ($induction->bank_details_provided == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">TAX FILE NUMBER DECLARATION</label>
	                           <p>{{ ($induction->tax_file_number == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">SUPERANNUATION DETAILS PROVIDED</label>
	                           <p>{{ ($induction->superannuation == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">NEO POLICIES</label>
	                           <p>{{ ($induction->neo_policies == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>
                  	</div> 

                  	<div class="row">
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">NEO HSEQ PROCEDURES</label>
	                           <p>{{ ($induction->neo_hseq_procedure == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">APP DEMONSTRATION</label>
	                           <p>{{ ($induction->app_demonstration == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">UNIFORMS PROVIDED</label>
	                           <p>{{ ($induction->uniform_provided == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">OFFICE ALARM SYSTEM</label>
	                           <p>{{ ($induction->office_alarm_system == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>
                  	</div> 

                  	<div class="row">
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">VEHICLE HANDOVER</label>
	                           <p>{{ ($induction->vehicle_handover == '1') ? 'Yes' : 'N/A' }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">EMPLOYEE EMAIL</label>
	                           <p>{{ $induction->employee_email }}</p>
	                        </div>
                     	</div>
                     	<div class="col-lg-3">
	                        <div class="from-groub text-center">
	                           <label for="business_name">SIGNATURE OF INDUCTOR</label>
	                           <p><img  src="{{ App\Http\Traits\NewFormTrait::getInductorsignatureUrl($induction->inductor_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub text-center">
	                           <label for="rep_name">SIGNATURE OF EMPLOYEE</label>
	                           <p><img  src="{{ App\Http\Traits\NewFormTrait::getEmployeesignatureUrl($induction->employee_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
	                        </div>
                     	</div>
                  	</div>                 	
                  	<div class="row">
	                    <div class="form-group text-center">
	                         <a href="{{ route('hr.company.induction.list') }}"><button class="btn btn-primary text-uppercase" value="Back">BACK</button></a>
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