@extends('layouts.hr.master.master',['layout'=>'training'])
@section('title', 'NEO Training Register Edit')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Edit Training Register</h3>
    </div>
  </div>
</div>
<section class="content edit">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('hr.update.training.register',[$training->id]) }}" enctype="multipart/form-data" autocomplete="off">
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
                                    <option value="Confined Space" {{ ($training->category =='Confined Space') ? 'selected':'' }}>Confined Space</option>
                                    <option value="First Aid" {{ ($training->category =='First Aid') ? 'selected':'' }}>First Aid</option>
                                    <option value="Elevated Working Platform" {{ ($training->category =='Elevated Working Platform') ? 'selected':'' }}>Elevated Working Platform</option>
                                    <option value="Forklift" {{ ($training->category =='Forklift') ? 'selected':'' }}>Forklift</option>
                                    <option value="Shoring" {{ ($training->category =='Shoring') ? 'selected':'' }}>Shoring</option>
                                    <option value="Traffic Management" {{ ($training->category =='Traffic Management') ? 'selected':'' }}>Traffic Management</option>
                                    <option value="HR Licence" {{ ($training->category =='HR Licence') ? 'selected':'' }}>HR Licence</option>
                                    <option value="MR Licence" {{ ($training->category =='MR Licence') ? 'selected':'' }}>MR Licence</option>
                                    <option value="Chain of Responsibility" {{ ($training->category =='Chain of Responsibility') ? 'selected':'' }}>Chain of Responsibility</option>
                                    <option value="Fire Warden" {{ ($training->category =='Fire Warden') ? 'selected':'' }}>Fire Warden</option>
                                    <option value="Fire General" {{ ($training->category =='Fire General') ? 'selected':'' }}>Fire General</option>
                                    <option value="Loader Ticket" {{ ($training->category =='Loader Ticket') ? 'selected':'' }}>Loader Ticket</option>
                                    <option value="Skidsteer Loader Ticket" {{ ($training->category =='Skidsteer Loader Ticket') ? 'selected':'' }}>Skidsteer Loader Ticket</option>
                                    <option value="Roller Ticket" {{ ($training->category =='Roller Ticket') ? 'selected':'' }}>Roller Ticket</option>
                                    <option value="Excavator Ticket" {{ ($training->category =='Excavator Ticket') ? 'selected':'' }}>Excavator Ticket</option>
                                    <option value="Grader Ticket" {{ ($training->category =='Grader Ticket') ? 'selected':'' }}>Grader Ticket</option>
                                    <option value="Compactor Ticket" {{ ($training->category =='Compactor Ticket') ? 'selected':'' }}>Compactor Ticket</option>
                                    <option value="Scraper Ticket" {{ ($training->category =='Scraper Ticket') ? 'selected':'' }}>Scraper Ticket</option>
                                    <option value="Backhoe Ticket" {{ ($training->category =='Backhoe Ticket') ? 'selected':'' }}>Backhoe Ticket</option>
                                    <option value="White Card" {{ ($training->category =='White Card') ? 'selected':'' }}>White Card</option>
                                    <option value="Site Safety" {{ ($training->category =='Site Safety') ? 'selected':'' }}>Site Safety</option>
                                    <option value="Water Ticket" {{ ($training->category =='Water Ticket') ? 'selected':'' }}>Water Ticket</option>
                                    <option value="Sewer Ticket" {{ ($training->category =='Sewer Ticket') ? 'selected':'' }}>Sewer Ticket</option>
                                 </select>                                  
                              </div>
                           	</div>
                           	<div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="{{ $training->employee_name }}" required  />
                                 <div id="suggestions"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           	</div>
                           	<div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="expiry_date">Expiry Date<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="expiry_date" id="expiry_date" placeholder="dd-mm-yyyy" value="{{ $training->expiry_date }}" required  />                                 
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
	var imgUrl="{{ App\Http\Traits\TrainingRegisterTrait::getTrainingFileUrl($training->training_file) }}";
</script>