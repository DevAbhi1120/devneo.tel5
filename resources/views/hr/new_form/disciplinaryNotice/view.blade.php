@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Contract Adjustment View')
@section('content')
<div class="content-header view subcontractor">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Contract Adjustment</h3>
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
	                           <p>{{ $notice->employee_name }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">DATE </label>
	                           <p>{{ $notice->date }}</p>
	                        </div>
                     	</div>
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="business_name">MANAGER INITIATED DISCIPLINARY ACTION</label>
	                           <p>{{ $notice->disciplinary_action_by }}</p>
	                        </div>
                     	</div>                    
                     	<div class="col-lg-3">
	                        <div class="from-groub">
	                           <label for="rep_name">TO BE REVIEWED BY </label>
	                           <p>{{ $notice->to_be_reviewed_by }}</p>
	                        </div>
                     	</div>
                     	
                     	
                  	</div> 
                  	<div class="row">
                     	<div class="col-lg-12">
	                        <div class="from-groub">
	                           <label for="business_name">DISCIPLINARY EVENT NARRATION</label>
	                           <p>{{ $notice->event_narration }}</p>
	                        </div>
                     	</div>   
                  	</div> 
                  	<div class="row">
                     	<div class="col-lg-12">
	                        <div class="from-groub">
	                           <label for="business_name">DISCIPLINARY ACTION</label>
	                           <p>{{ $notice->displinary_action }}</p>
	                        </div>
                     	</div>   
                  	</div> 
                  	<div class="row">
                     	<div class="col-lg-12">
	                        <div class="from-groub">
	                           <label for="business_name">REMEDIATION NARRATION</label>
	                           <p>{{ $notice->remediation_narration }}</p>
	                        </div>
                     	</div>   
                  	</div> 
                  	<div class="row">
                  		<div class="col-lg-3">
	                        <div class="from-groub widget-user-image">
	                           <label for="rep_name">EMPLOYEE EMAIL</label>
	                           <p>{{ $notice->employee_email }}</p>
	                        </div>
                     	</div> 
                     	<div class="col-lg-3">
	                        <div class="from-groub widget-user-image text-center">
	                           <label for="rep_name">SIGNATURE OF HUMAN RESOURCE MANAGER</label>
	                           <p><img  src="{{ App\Http\Traits\NewFormTrait::getHrsignatureUrl($notice->hr_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
	                        </div>
                     	</div> 
                     	<div class="col-lg-3">
	                        <div class="from-groub widget-user-image text-center">
	                           <label for="rep_name">SIGNATURE OF EMPLOYEE</label>
	                           <p><img  src="{{ App\Http\Traits\NewFormTrait::getEmployeesignatureUrl($notice->employee_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
	                        </div>
                     	</div>                     	
                  	</div> 
                  	<div class="row">
	                    <div class="form-group text-center">
	                         <a href="{{ route('hr.disciplinary.notice.list') }}"><button class="btn btn-primary text-uppercase" value="Back">BACK</button></a>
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