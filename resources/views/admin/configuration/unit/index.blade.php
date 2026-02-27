@extends('layouts.admin.master.master',['layout'=>'unit'])
@section('title', 'NEO - Manage  Unit Configuration')
@section('content')
<!-- Main content -->
<section class="content unit_rule">
   <div class="row">
      <div class="col-12">
         <div class="row">
           
               <div class="box">
                  <div class="box-header with-border">
                     <h4 class="box-title text-uppercase">Manage  Unit Configuration</h4>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                     <!-- Nav tabs -->
                     <div class="vtabs">
                        <div class="tab-list-section">
                           <ul class="nav nav-tabs tabs-vertical" role="tablist">
                             
                              <li class="nav-item"> 
                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#manage_unit" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Unit
                                    </span>
                                 </a> 
                              </li>               
                           </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content-section">
                           <div class="tab-content">
                            
                              <div class="tab-pane active" id="manage_unit" role="tabpanel">
                                 <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Unit </h3>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_unit text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <table class="table" id="unit_list"  data-count="{{ $count }}" data-action="{{ route('admin.unit.configuration.list') }}">
                                      <thead>
                                         <tr>
                                           <th scope="col">#</th>
                                           <th scope="col">Name</th>
                                           <th scope="col">Unit Type</th>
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
   
   @include('admin.configuration.unit.modal.create_unit_modal')
   @include('admin.configuration.unit.modal.edit_unit_modal')
</section>
<!-- /.content -->
@endsection