@extends('layouts.admin.master.master',['layout'=>'asset'])
@section('title', 'NEO - Manage Asset Configuration')
@section('content')
<!-- Main content -->
<section class="content asset">
   <div class="row">
      <div class="col-12">
         <div class="row">
           
               <div class="box">
                  <div class="box-header with-border">
                     <h4 class="box-title text-uppercase">Manage Asset Configuration</h4>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                     <!-- Nav tabs -->
                     <div class="vtabs">
                        <div class="tab-list-section">
                           <ul class="nav nav-tabs tabs-vertical" role="tablist">
                             
                              <li class="nav-item"> 
                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#asset_type" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Asset Type
                                    </span>
                                 </a> 
                              </li>
                             
                           </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content-section">
                           <div class="tab-content">
                            
                              <div class="tab-pane active" id="asset_type" role="tabpanel">
                                 <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Asset Type</h3>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_asset_type text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <table class="table" id="asset_type_list"  data-count="{{ $asset_type_count }}" data-action="{{ route('admin.asset.type.configuration.list') }}">
                                      <thead>
                                         <tr>
                                           <th scope="col">#</th>
                                           <th scope="col">Name</th>
                                           <th scope="col">Asset</th>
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
  

   <!-- Manage Supplier Category -->
   @include('admin.configuration.asset.modal.create_asset_type_modal')
   @include('admin.configuration.asset.modal.edit_asset_type_modal')
</section>
<!-- /.content -->
@endsection