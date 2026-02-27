@extends('layouts.admin.master.master',['layout'=>'payment_rule'])
@section('title', 'NEO - Manage Payment Rule Configuration')
@section('content')
<!-- Main content -->
<section class="content payment_rule">
   <div class="row">
      <div class="col-12">
         <div class="row">
           
               <div class="box">
                  <div class="box-header with-border">
                     <h4 class="box-title text-uppercase">Manage Payment Rule Configuration</h4>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                     <!-- Nav tabs -->
                     <div class="vtabs">
                        <div class="tab-list-section">
                           <ul class="nav nav-tabs tabs-vertical" role="tablist">
                             
                              <li class="nav-item"> 
                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#frequency_payment" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Frequency Of Payment
                                    </span>
                                 </a> 
                              </li>
                             
                           </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content-section">
                           <div class="tab-content">
                            
                              <div class="tab-pane active" id="frequency_payment" role="tabpanel">
                                 <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Frequency Of Payment</h3>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_frequency_payment text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <table class="table" id="frequency_payment_list"  data-count="{{ $frequency_payment_count }}" data-action="{{ route('admin.payment.rule.configuration.list') }}">
                                      <thead>
                                         <tr>
                                           <th scope="col">#</th>
                                           <th scope="col">Name</th>
                                           <th scope="col">Payment Rule</th>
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
   
   @include('admin.configuration.payment_rule.modal.create_frequency_payment_modal')
   @include('admin.configuration.payment_rule.modal.edit_frequency_payment_modal')
</section>
<!-- /.content -->
@endsection