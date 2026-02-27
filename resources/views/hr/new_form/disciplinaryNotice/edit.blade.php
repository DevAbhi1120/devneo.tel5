@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Disciplinary Notice Update')
@section('content')

<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Disciplinary Notice</h3>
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
            <form class="form" name="client-add" method="post" action="{{ route('hr.update.disciplinary.notice',[$notice->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="{{ $notice->employee_name ?? old('employee_name') }}" required  />
                                 <div id="suggestions" style="z-index: 9999;"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="date">DATE<span class="danger">*</span></label>
                                 <input type="date" class="form-control" min="{{date('Y-m-d')}}" name="date" id="date" value="{{ $notice->date }}" />
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="disciplinary_action_by">Manager Initiated Disciplinary Action<span class="danger">*</span></label>
                                 <select class="form-control" name="disciplinary_action_by" id="disciplinary_action_by">
                                    <option value="">Please Select</option>
                                    @foreach($proposedByUsers as $value)
                                    <option value="{{ $value->id }}" {{ ($notice->disciplinary_action_by == $value->id ) ? 'selected' : '' }}>{{ $value->name }}</option>
                                 @endforeach
                                 </select> 
                              </div>
                           </div>
                          
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label class="to_be_reviewed_by">To Be Reviewed By<span class="danger">*</span></label>
                                 <select class="form-control" name="to_be_reviewed_by" id="to_be_reviewed_by">
                                    <option value="">Please Select</option>
                                    @foreach($tobeApprovedUsers as $val)
                                       <option value="{{ $val->id }}" {{ ($notice->to_be_reviewed_by == $val->id ) ? 'selected' : '' }}>{{ $val->name }}</option>
                                    @endforeach
                                 </select> 
                              </div>
                           </div>
                           
                        </div>

                       
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="event_narration">Disciplinary Event Narration<span class="danger">*</span></label>
                                 <textarea name="event_narration" class="form-control" rows="1" id="event_narration" >{{ $notice->event_narration ?? old('event_narration')}}</textarea>
                                
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="displinary_action">Disciplinary Action<span class="danger">*</span></label>
                                 <textarea name="displinary_action" class="form-control" rows="1" id="displinary_action" >{{ $notice->displinary_action ?? old('displinary_action')}}</textarea>
                                
                              </div>
                           </div>

                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="remediation_narration">Remediation Narration<span class="danger">*</span></label>
                                 <textarea name="remediation_narration" class="form-control" rows="1" id="remediation_narration" >{{ $notice->remediation_narration ?? old('remediation_narration')}}</textarea>
                                
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="employee_email">Employee Email<span class="danger">*</span></label>
                                 <input type="email" class="form-control" name="employee_email" id="employee_email" value="{{ $notice->employee_email }}" />
                                
                              </div>
                           </div>                        
                                                    
                        </div>

                        
                        <div class="row">
                           <div class="col-3 client_logo">
                              <div class="form-group">
                                 <label for="hr_sign" class="mb-2">Signature of Human Resource Manager<span class="danger">*</span></label>
                                 <input type="file" name="hr_sign"  id="hr_sign" class="form-control" value="" />
                                 <br>
                                 <p><img  src="{{ App\Http\Traits\NewFormTrait::getHrsignatureUrl($notice->hr_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
                                 <label id="client_logo-error" class="error" for="client_logo"></label>
                              </div>
                          
                           </div>
                           <div class="col-3 client_logo">
                              <div class="form-group">
                                 <label for="employee_sign" class="mb-2">Signature of Employee<span class="danger">*</span></label>
                                 <input type="file" name="employee_sign"  id="employee_sign" class="form-control" value="" />
                                 <br>
                                 <p><img  src="{{ App\Http\Traits\NewFormTrait::getEmployeesignatureUrl($notice->employee_sign) }}" alt="Client Logo"  style="width: 100px; height: 100px;"></p>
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