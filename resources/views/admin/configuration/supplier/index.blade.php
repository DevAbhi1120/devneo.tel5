@extends('layouts.admin.master.master',['layout'=>'supplier'])

@section('title', 'NEO - Manage Supplier Configuration')

@section('content')

<!-- Main content -->

<section class="content supplier">

   <div class="row">

      <div class="col-12">

         <div class="row">

            {{-- <form action="{{ route('admin.supplier.configuration.store') }}" id="add-configuration"

               name="add-configuration" method="post" enctype="multipart/form-data"> --}}



               <form action="#" id="add-configuration"

               name="add-configuration" method="post" enctype="multipart/form-data">

               @csrf

               <div class="box">

                  <div class="box-header with-border">

                     <h4 class="box-title text-uppercase">Manage Supplier Configuration</h4>

                  </div>

                  <!-- /.box-header -->

                  <div class="box-body">

                     <!-- Nav tabs -->

                     <div class="vtabs">

                        <div class="tab-list-section">

                           <ul class="nav nav-tabs tabs-vertical" role="tablist">

                             

                              <li class="nav-item"> 

                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#supplier_category" role="tab" aria-selected="false">

                                    <span>

                                       <i class="fa fa-list-alt" aria-hidden="true"></i>

                                        Manage Supplier Category

                                    </span>

                                 </a> 

                              </li>

                             

                           </ul>

                        </div>

                        <!-- Tab panes -->

                        <div class="tab-content-section">

                           <div class="tab-content">

                            

                              <div class="tab-pane active" id="supplier_category" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border text-uppercase"> Manage Supplier Category</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end action-button">

                                         <a class="btn btn-primary add_new_supplier_category text-uppercase"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="supplier_category_list"  data-count="{{ $supplier_category_count }}" data-action="{{ route('admin.supplier.configuration.category.list') }}">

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

            </form>

         </div>

      </div>

      <!-- /.col -->

   </div>

   <!-- /.row -->

  



   <!-- Manage Supplier Category -->

   @include('admin.configuration.supplier.modal.create_supplier_category_modal')

   @include('admin.configuration.supplier.modal.edit_supplier_category_modal')

</section>

<!-- /.content -->

@endsection