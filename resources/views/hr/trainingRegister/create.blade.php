@extends('layouts.hr.master.master',['layout'=>'training'])
@section('title', 'NEO Training Register Create')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Create Training Register</h3>
    </div>
  </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('hr.store.training.register') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                        	<div class="col-md-4">
                              <div class="form-group">
                                 <label class="category">Category<span class="danger">*</span></label>
                                 <select class="form-control" name="category" id="category" required>
                                    <option value="">Please Select</option>
                                    <option value="Confined Space">Confined Space</option>
                                    <option value="First Aid">First Aid</option>
                                    <option value="Elevated Working Platform">Elevated Working Platform</option>
                                    <option value="Forklift">Forklift</option>
                                    <option value="Shoring">Shoring</option>
                                    <option value="Traffic Management">Traffic Management</option>
                                    <option value="HR Licence">HR Licence</option>
                                    <option value="MR Licence">MR Licence</option>
                                    <option value="Chain of Responsibility">Chain of Responsibility</option>
                                    <option value="Fire Warden">Fire Warden</option>
                                    <option value="Fire General">Fire General</option>
                                    <option value="Loader Ticket">Loader Ticket</option>
                                    <option value="Skidsteer Loader Ticket">Skidsteer Loader Ticket</option>
                                    <option value="Roller Ticket">Roller Ticket</option>
                                    <option value="Excavator Ticket">Excavator Ticket</option>
                                    <option value="Grader Ticket">Grader Ticket</option>
                                    <option value="Compactor Ticket">Compactor Ticket</option>
                                    <option value="Scraper Ticket">Scraper Ticket</option>
                                    <option value="Backhoe Ticket">Backhoe Ticket</option>
                                    <option value="White Card">White Card</option>
                                    <option value="Site Safety">Site Safety</option>
                                    <option value="Water Ticket">Water Ticket</option>
                                    <option value="Sewer Ticket">Sewer Ticket</option>
                                 </select>                                  
                              </div>
                           	</div>
                           	<div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="" required  />
                                 <div id="suggestions"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           	</div>
                           	<div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="expiry_date">Expiry Date<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="expiry_date" id="expiry_date" placeholder="dd-mm-yyyy" value="" required  />                                 
                              </div>
                           	</div>
                           
                           
                        </div>                    

                        
                        <div class="row">
                           <div class="col-4 client_logo">
                              <div class="form-group">
                                 <label for="training_file" class="mb-2">Upload File</label>
                                 <input type="file" name="training_file"  id="training_file" class="form-control" value="" />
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