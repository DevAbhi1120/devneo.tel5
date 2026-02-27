@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Company Induction Edit')
@section('content')

<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Company Induction</h3>
         <div class="d-inline-block align-items-center">
           
         </div>
      </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('hr.update.company.induction',[$induction->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="{{ $induction->employee_name }}" required  />
                                 <div id="suggestions" style="z-index: 9999;"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="date">Date of Induction<span class="danger">*</span></label>
                                 <input type="date" class="form-control" min="{{ date('Y-m-d') }}" name="date_of_induction" id="date" value="{{ $induction->date_of_induction }}" />
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="date">Employment Commencement Date<span class="danger">*</span></label>
                                 <input type="date" class="form-control" name="emp_com_date" min="{{ date('Y-m-d') }}" id="date" value="{{ $induction->emp_com_date }}" />
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="induction_conducted_by">Induction Conducted By<span class="danger">*</span></label>
                                 <select class="form-control" name="induction_conducted_by" id="induction_conducted_by">
                                    <option value="">Please Select</option>
                                    @foreach($conductedBy as $value)
                                       <option value="{{ $value->id }}" {{ ($induction->induction_conducted_by == $value->id ) ? 'selected' : '' }}>{{ $value->name }}</option>
                                    @endforeach
                                 </select> 
                              </div>
                           </div> 
                        </div>

                       <div class="heading"><h3 class="with-border">Induction Tasks Completed</h3></div>
                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="bank_details_provided">Bank Details Provided<span class="danger">*</span></label>
                                 <select class="form-control" name="bank_details_provided" id="bank_details_provided">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->bank_details_provided == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->bank_details_provided == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="tax_file_number">Tax File Number Declaration<span class="danger">*</span></label>
                                 <select class="form-control" name="tax_file_number" id="tax_file_number">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->tax_file_number == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->tax_file_number == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="superannuation">Superannuation Details Provided<span class="danger">*</span></label>
                                 <select class="form-control" name="superannuation" id="superannuation">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->superannuation == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->superannuation == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="neo_policies">Neo Policies<span class="danger">*</span></label>
                                 <select class="form-control" name="neo_policies" id="neo_policies">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->neo_policies == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->neo_policies == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="neo_hseq_procedure">Neo HSEQ Procedures<span class="danger">*</span></label>
                                 <select class="form-control" name="neo_hseq_procedure" id="neo_hseq_procedure">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->neo_hseq_procedure == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->neo_hseq_procedure == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="app_demonstration">App Demonstration<span class="danger">*</span></label>
                                 <select class="form-control" name="app_demonstration" id="app_demonstration">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->app_demonstration == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->app_demonstration == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="uniform_provided">Uniforms Provided<span class="danger">*</span></label>
                                 <select class="form-control" name="uniform_provided" id="uniform_provided">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->uniform_provided == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->uniform_provided == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>                          
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="office_alarm_system">Office Alarm System<span class="danger">*</span></label>
                                 <select class="form-control" name="office_alarm_system" id="office_alarm_system">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->office_alarm_system == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->office_alarm_system == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="vehicle_handover">Vehicle Handover<span class="danger">*</span></label>
                                 <select class="form-control" name="vehicle_handover" id="vehicle_handover">
                                    <option value="">Please Select</option>
                                    <option value="1" {{ ($induction->vehicle_handover == '1' ) ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ ($induction->vehicle_handover == '0' ) ? 'selected' : '' }}>N/A</option>
                                 </select>                                  
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="employee_email">Employee Email<span class="danger">*</span></label>
                                 <input class="form-control" name="employee_email" id="employee_email" value="{{ $induction->employee_email }}">                                     
                              </div>
                           </div>
                                               
                                                    
                        </div>

                        
                        <div class="row">
                           <div class="col-3 client_logo">
                              <div class="form-group">
                                 <label for="inductor_sign" class="mb-2">Signature of Inductor<span class="danger">*</span></label>
                                 <input type="file" name="inductor_sign"  id="inductor_sign" class="form-control" value="" />
                                 <br>
                                 <p><img  src="{{ App\Http\Traits\NewFormTrait::getInductorsignatureUrl($induction->inductor_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
                                 <label id="client_logo-error" class="error" for="client_logo"></label>
                              </div>
                          
                           </div>
                           <div class="col-3 client_logo">
                              <div class="form-group">
                                 <label for="employee_sign" class="mb-2">Signature of Employee<span class="danger">*</span></label>
                                 <input type="file" name="employee_sign"  id="employee_sign" class="form-control" value="" />
                                 <br>
                                 <p><img  src="{{ App\Http\Traits\NewFormTrait::getEmployeesignatureUrl($induction->employee_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
                                 <label id="client_logo-error" class="error" for="client_logo"></label>
                              </div>
                          
                           </div>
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
  @include('hr.leave_form.flash_message.message')
@endsection