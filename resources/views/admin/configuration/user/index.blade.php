@extends('layouts.admin.master.master',['layout'=>'user'])
@section('title', 'NEO - Manage User Configuration')
@section('content')
<!-- Main content -->
<section class="content user">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <div class="box-header with-border">
               <h4 class="box-title">Manage User Configuration</h4>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               <!-- Nav tabs -->
               <div class="vtabs">
                  <div class="tab-list-section">
                     <ul class="nav nav-tabs tabs-vertical" role="tablist">
                        <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#user_c_q_title" role="tab" aria-selected="false"><span><i class="fa fa-graduation-cap"></i>Manage Certificates/Qualifications Title</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_employment_type" role="tab" aria-selected="false"><span><i class="fa fa-user"></i>Manage Employment Type</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_payment_frequency" role="tab" aria-selected="false"><span><i class="fa fa-user"></i>Manage Payment Frequency</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_timesheet" role="tab" aria-selected="false"><span><i class="fa-solid fa-clock"></i>Manage Timesheet</span></a> </li>
                     </ul>
                  </div>
                  <!-- Tab panes -->
                  <div class="tab-content-section">
                     <div class="tab-content">
                        
                        <div class="tab-pane active" id="user_c_q_title" role="tabpanel">
                           <div class="row">
                              <div class="col-12">
                                 <div class="heading"><h3 class="with-border">Manage Title</h3></div>
                                 <div class="action-button text-end"><a href="javascript:void(0)" class="btn btn-primary action-form" data-form="add-user-certificate-title" data-modal="add-user-certificate-modal"><i class="fa fa-plus"></i> Add New</a></div>
                                 <table class="table" id="user_certificate_list" data-count="{{ App\Models\UserCertificateTitles::count() }}" data-action="{{ route('admin.user.configuration.title.certificate.list') }}">
                                    <thead>
                                       <tr>
                                          <th>#</th>
                                          <th>Title</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                   
                                 </table>
                              </div>
                           </div>
                        </div>

                        <div class="tab-pane" id="user_employment_type" role="tabpanel">
                           <div class="row">
                             
                              <div class="col-12">
                                 <div class="heading"><h3 class="with-border">Manage Employment Type</h3></div>
                                 <div class="action-button text-end"><a href="javascript:void(0)" class="btn btn-primary action-form" data-form="add-user-employment-type" data-modal="add-user-employment-type-modal"><i class="fa fa-plus"></i> Add New</a></div>
                                 <table class="table" id="user_employment_type_list" data-count="{{ $data['employment_type_count'] }}" data-action="{{ route('admin.user.employment.type.list') }}">
                                    <thead>
                                       <tr>
                                          <th>#</th>
                                          <th>Type</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                   
                                 </table>
                              </div>
                           </div>
                        </div>

                        <div class="tab-pane" id="user_payment_frequency" role="tabpanel">
                           <div class="row">
                             
                              <div class="col-12">
                                 <div class="heading"><h3 class="with-border">Manage Payment Frequency</h3></div>
                                 <div class="action-button text-end"><a href="javascript:void(0)" class="btn btn-primary payment-frequency-action-form" data-form="add-user-employment-type" data-modal="add-user-payment-frequency-modal"><i class="fa fa-plus"></i> Add New</a></div>
                                 <table class="table" id="user_payment_frequency_list" data-count="{{ $data['payment_frequency_count'] }}" data-action="{{ route('admin.user.payment.frequency.list') }}">
                                    <thead>
                                       <tr>
                                          <th>#</th>
                                          <th>Frequency</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                   
                                 </table>
                              </div>
                           </div>
                        </div>
                        <div class="tab-pane" id="user_timesheet" role="tabpanel">
                           <div class="row">
                             
                              <div class="col-12">
                                 <div class="heading"><h3 class="with-border">Manage Timesheet</h3></div>
                                 <div class="action-button text-end"><a href="javascript:void(0)" class="btn btn-primary timesheet-action-form" data-form="add-user-timesheet" data-modal="add-user-timesheet-modal"><i class="fa fa-plus"></i> Add New</a></div>
                                 <table class="table" id="user_timesheet_list" data-count="{{ $data['timesheet_count'] }}" data-action="{{ route('admin.user.timesheet.required.list') }}">
                                    <thead>
                                       <tr>
                                          <th>#</th>
                                          <th>Name</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                   
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                  </div>
               </div>
            </div>
            <!-- /.box-body -->
         </div>
         <!-- /.box -->
      </div>
      <!-- /.col -->
   </div>
   <!-- /.row -->


</section>
<!-- /.content -->

 
<!--  user title certificate modal -->
@include('admin.configuration.user.modal.create_user_certificate_modal')
@include('admin.configuration.user.modal.edit_user_certificate_modal')

<!--  user employment types modal -->
@include('admin.configuration.user.modal.create_user_employment_type_modal')
@include('admin.configuration.user.modal.edit_user_employment_type_modal')

<!--  user payment frequency modal -->
@include('admin.configuration.user.modal.create_user_payment_frequency_modal')
@include('admin.configuration.user.modal.edit_user_payment_frequency_modal')

<!--  user timesheet required modal -->
@include('admin.configuration.user.modal.create_user_timesheet_required_modal')
@include('admin.configuration.user.modal.edit_user_timesheet_required_modal')


@endsection