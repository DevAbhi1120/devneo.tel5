@extends('layouts.hr.master.master',['layout'=>'officeAsset'])
@section('title', 'NEO Create Office Asset')
@section('content')
<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Office Asset</h3>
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
            <form class="form" name="client-add" method="post" action="{{ route('hr.store.office.asset') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="asset_type">ASSET TYPE <span class="danger">*</span></label>                                 
                                 <select class="form-control" name="asset_type" id="asset_type" required>
                                 	<option>Please Select</option>
                                 	@foreach($assetsTypes as $val)
                                 		<option value="{{ $val->id }}">{{ $val->name }}</option>
                                 	@endforeach
                                 </select>                               
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="asset_id">ASSET ID<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="asset_id" id="asset_id" required/>
                              </div>
                           </div> 
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="asset_id">STATUS<span class="danger">*</span></label>
                                 <select class="form-control" name="status" id="status" required>
                                 	<option value="">Please Select</option>                             	
                                 	<option value="assigned">Assigned</option>
                                 	<option value="returned">Returned</option>
                                 	<option value="not_in_use">Not in Use</option>
                                 	<option value="new">New</option>                                 	
                                 </select>
                              </div>
                           </div> 
                        </div>

                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value=""   />
                                 <div id="suggestions"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="date_to_employee">DATE TO EMPLOYEE<span class="danger">*</span></label>
                                 <input type="text" id="date_to_employee" name="date_to_employee" class="form-control" placeholder="dd-mm-yyyy" required />
                              </div>
                           </div> 
                            <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">RATE (IF APPLICABLE)</label>
                                 <input type="text" class="form-control" name="rate" id="rate" placeholder="Rate " onkeypress="return event.charCode >= 8 && event.charCode <= 57" value=""  />
                                 
                              </div>
                           	</div>
                           	                          
                        </div>

                        <div class="row">  
                       		<div class="col-md-3">
                              <div class="form-group pos-relative office-asset">
                                 <label class="attachment">Attachment</label>
                                 <input type="file" name="attachment"  accept=
                                                   "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" />                                 
                              </div>
                           	</div> 
                           	<div class="col-md-9">
                              <div class="form-group pos-relative">
                                 <label class="notes">Notes</label>
                                 <textarea name="notes" class="form-control" rows="5" id="notes" ></textarea>
                                 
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