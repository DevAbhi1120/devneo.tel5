@extends('layouts.admin.master.master',['layout'=>'subcontractor'])
@section('title', 'NEO - Manage  Subcontractor Configuration')
@section('content')
<!-- Main content -->
<section class="content subcontractor">
   <div class="row">
      <div class="col-12">
         <div class="row">
           
               <div class="box">
                  <div class="box-header with-border">
                     <h4 class="box-title text-uppercase">Manage  Subcontractor Configuration</h4>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                     <!-- Nav tabs -->
                     <div class="vtabs">
                        <div class="tab-list-section">
                           <ul class="nav nav-tabs tabs-vertical" role="tablist">
                             
                              <li class="nav-item"> 
                                 <a class="nav-link text-uppercase active" data-bs-toggle="tab" href="#manage_name_subcontractor" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Subcontractor Name List
                                    </span>
                                 </a> 
                              </li>      
                              <li class="nav-item"> 
                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#manage_name_subcontractor_type" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Subcontractor Work Type
                                    </span>
                                 </a> 
                              </li>         
                           </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content-section">
                           <div class="tab-content">
                            
                              <div class="tab-pane active" id="manage_name_subcontractor" role="tabpanel">
                                 <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Subcontractor Name List</h3>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_subcontractor text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <table class="table" id="subcontractor_list"  data-count="{{ $count }}" data-action="{{ route('admin.subcontractor.name.configuration.list') }}">
                                      <thead>
                                         <tr>
                                           <th scope="col">#</th>
                                           <th scope="col">Name</th>
                                           <th scope="col">Representative Name</th>
                                           <th scope="col">Action</th>
                                         </tr>
                                      </thead>
                                    </table>
                                  </div>
                              </div>
                              <div class="tab-pane" id="manage_name_subcontractor_type" role="tabpanel">
                                 <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Subcontractor Work Type</h3>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_subcontractor_work text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <table class="table" id="subcontractor_work_type_list"  data-count="{{ $work_count }}" data-action="{{ route('admin.subcontractor.work.configuration.list') }}">
                                      <thead>
                                         <tr>
                                           <th scope="col">#</th>
                                           <th scope="col">Name</th>
                                           <th scope="col">Action</th>
                                         </tr>
                                      </thead>
                                    </table>
                                  </div>
                              </div>
                              
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /.box-body -->
               </div>
          
         </div>
      </div>
      <!-- /.col -->
   </div>
   <!-- /.row -->
  

   <!-- Manage Payment Rule Frequency Payment -->
   
   @include('admin.configuration.subcontractor.modal.create_subcontractor_modal')
   @include('admin.configuration.subcontractor.modal.edit_subcontractor_modal')

   @include('admin.configuration.subcontractor.modal.create_subcontractor_type_modal')
   @include('admin.configuration.subcontractor.modal.edit_subcontractor_type_modal')
</section>
<!-- /.content -->
@endsection