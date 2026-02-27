@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Manage Project Configuration')

@section('content')

<!-- Main content -->

<section class="content project">

   <div class="row">

      <div class="col-12">

         <div class="row">

            <form action="{{ route('admin.project.configuration.store') }}" id="add-configuration"

               name="add-configuration" method="post" enctype="multipart/form-data">

               @csrf

               <div class="box">

                  <div class="box-header with-border">

                     <h4 class="box-title">Manage Project Configuration</h4>

                  </div>

                  <!-- /.box-header -->

                  <div class="box-body">

                     <!-- Nav tabs -->

                     <div class="vtabs">

                        <div class="tab-list-section">

                           <ul class="nav nav-tabs tabs-vertical" role="tablist">

                              {{-- <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab"

                                 href="#project_number_configuration" role="tab" aria-selected="true"><span><i class="fa-solid fa-arrow-down-1-9"></i> Manage Project Number </span></a> </li> --}}

                              {{-- <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#project_prefix"

                                 role="tab" aria-selected="true"><span><i class="fa-solid fa-arrow-down-a-z"></i> Manage

                                 Project Prefix</span></a> 

                              </li> --}}

                              

                              <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#user_contract_type"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-file-contract"></i> Manage Project Contract Type</span></a> 

                              </li>



                              <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_payment_term"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-dollar-sign"></i> Manage Project Payment Terms</span></a> 

                              </li>

                              <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_code_category"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-code"></i> Manage Project Code Category</span></a> 

                              </li>



                              <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_plant_type"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-code"></i> Manage Plant Type</span></a> 

                              </li>

                              <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_plant_capacities"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-code"></i> Manage Plant Capacities</span></a> 

                              </li>

                              <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#user_project_region"

                                 role="tab" aria-selected="false"><span><i class="fa-solid fa-code"></i> Manage Project Region</span></a> 

                              </li>

                           </ul>

                        </div>

                        <!-- Tab panes -->

                        <div class="tab-content-section">

                           <div class="tab-content">

                                {{--<div class="tab-pane active" id="project_number_configuration" role="tabpanel">

                                 <div class="row">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Project Number</h3>

                                       </div>

                                       <div class="action-button text-end">

                                          <a href="javascript:void(0)" class="btn btn-primary project-number-save"><i class="fa fa-save"></i> Save</a>

                                       </div>

                                       <label for="project-number">Project Number</label>

                                       <input type="text" name="project[project_number_start]" id="project_number_start"

                                          value="{{ (!empty($setting)) ? $setting['project_number_start'] : old('project.project_number_start') }}"

                                          class="form-control" placeholder="Project number start" />

                                          @if ($errors->has('project.project_number_start'))

                                          <span class="text-danger error">

                                             {{ $errors->first("project.project_number_start") }}

                                          </span>

                                          @endif

                                      

                                       <div class="code-heading d-flex mt-1">

                                          <code>Please enter project start number otherwise the project number will start by default 001</code>

                                       </div>

                                    </div>

                                 </div>

                              </div>--}}

                              {{-- <div class="tab-pane" id="project_prefix" role="tabpanel">

                                 <div class="row">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Project Prefix</h3>

                                       </div>

                                       <div class="action-button text-end">

                                          <a href="javascript:void(0)" class="btn btn-primary project-prefix-save"><i class="fa fa-save"></i> Save</a>

                                       </div>

                                       <div class="form-group">

                                          <label for="project-number">Project Prefix</label>

                                          <input type="text" name="project[project_number_prefix]" id="project_number_prefix" value="{{ (!empty($setting)) ? $setting['project_number_prefix'] : old('project.project_number_prefix') }}" class="form-control" placeholder="Project number prefix"/>

                                          @if ($errors->has('project.project_number_prefix'))

                                           <span class="text-danger error">{{ $errors->first("project.project_number_prefix") }}</span>

                                          @endif

                                         

                                          <div class="code-heading d-flex mt-1">

                                            <code>Please enter project assigned number prefix i.e PSA</code>

                                          </div>

                                          

                                        </div>

                                    </div>

                                 </div>

                              </div> --}}

                              <div class="tab-pane active" id="user_contract_type" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Contract Type</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end">

                                         <a class="btn btn-primary add_new_contract_type"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="contract_type_list">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="10%">#</th>

                                           <th scope="col" width="60%">Contract Type</th>

                                           <th scope="col" width="30%">Action</th>

                                         </tr>

                                      </thead>

                                      <tbody id="contract_list">

                                        @if (isset($setting['contracts']) && is_array($setting['contracts']) && count($setting['contracts']) > 0) 

                                           @foreach ($setting['contracts'] as $contract)

                                              <tr id = "edit_{{$contract['id'] }}" >

                                                 <td>{{ $loop->iteration }}</td>

                                                 <td>{{ $contract['value'] ?? '' }}</td>

                                                 <td>

                                                   <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="Edit Contract Type" data-contract="{{ json_encode($contract) }}" class="action-tooltip edit-contract"><i class="fa fa-pencil"></i></a>

                                                   <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" data-id="{{ $contract['id'] }}" data-action="{{ route('admin.project.configuration.delete') }}" title="Delete Contract Type" class="action-tooltip delete-contract"><i class="fa fa-trash"></i></a>

                                                 </td>

                                              </tr>

                                           @endforeach

                                        @else

                                         <tr id="empty_row">

                                            <td colspan="3" class="text-center">No Contract Found!</td>

                                         </tr>

                                        @endif

                                      </tbody>

                                    </table>

                                  </div>

                               

                              </div>

                              <div class="tab-pane" id="user_payment_term" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Payment Terms</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end">

                                         <a class="btn btn-primary add_new_payment_term"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="payment_term_list">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="10%">#</th>

                                           <th scope="col" width="60%">Term Days</th>

                                           <th scope="col" width="30%">Action</th>

                                         </tr>

                                      </thead>

                                      <tbody id="term_list">

                                        @if (isset($setting['payment_terms']) && is_array($setting['payment_terms']) && count($setting['payment_terms']) > 0) 

                                           @foreach ($setting['payment_terms'] as $term)
                                             
                                              <tr id = "edit_term_{{$term['id'] }}" >

                                                 <td>{{ $loop->iteration }}</td>

                    

                                                 <td>{{ $term['value'] ?? '' }} </td>

                                                 <td>

                                                   <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="Edit Payment Term" data-id="{{ $term['id'] }}" data-term="{{ $term['value'] }}" class="action-tooltip edit-payment-term"><i class="fa fa-pencil"></i></a>

                                                   <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" data-id="{{ $term['id'] }}" data-action="{{ route('admin.project.configuration.delete') }}" title="Delete Payment Term" class="action-tooltip delete-payment-term"><i class="fa fa-trash"></i></a>

                                                 </td>

                                              </tr>

                                           @endforeach

                                        @else

                                         <tr id="empty_row">

                                            <td colspan="3" class="text-center">No Payment Terms Found!</td>

                                         </tr>

                                        @endif

                                      </tbody>

                                    </table>

                                  </div>

                              </div>

                              <div class="tab-pane" id="user_code_category" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Code Category</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end action-button">

                                         <a class="btn btn-primary add_code_category"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="code_category_list" data-count="{{ App\Models\ProjectCodeCategories::count() }}" data-action="{{ route('admin.project.configuration.code.category.list') }}">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="5%">#</th>

                                           <th scope="col" width="30%">Category Name</th>

                                           <th scope="col" width="40%">Code Name</th>

                                           <th scope="col" width="15%">Assign Margin (%)</th>

                                           <th scope="col" width="10%">Action</th>

                                         </tr>

                                      </thead>

                                     

                                    </table>

                                  </div>

                              </div>

                              <div class="tab-pane" id="user_plant_type" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Plant Type</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end action-button">

                                         <a class="btn btn-primary add_plant_type"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="plant_type_list" data-count="{{ App\Models\PlantTypes::count() }}" data-action="{{ route('admin.project.configuration.plant.type.list') }}">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="15%">ID</th>

                                           <th scope="col" width="50%">Name</th>

                                           <th scope="col" width="25%">Action</th>

                                         </tr>

                                      </thead>

                                     

                                    </table>

                                  </div>

                              </div>

                              <div class="tab-pane" id="user_plant_capacities" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Plant Capacities</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end action-button">

                                         <a class="btn btn-primary add_plant_capacity"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="plant_capacity_list" data-count="{{ App\Models\PlantCapacities::count() }}" data-plantTypeUrl="{{ route('admin.project.configuration.plant.types') }}" data-action="{{ route('admin.project.configuration.plant.capacity.list') }}">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="15%">ID</th>

                                           <th scope="col" width="30%">Capacity</th>

                                           <th scope="col" width="30%">Plant Type</th>

                                           <th scope="col" width="25%">Action</th>

                                         </tr>

                                      </thead>

                                     

                                    </table>

                                  </div>

                              </div>



                              <div class="tab-pane" id="user_project_region" role="tabpanel">

                                 <div class="row mb-3">

                                    <div class="col-12">

                                       <div class="heading">

                                          <h3 class="with-border">Manage Project Region Type</h3>

                                       </div>

                                    </div>

                                 </div>

                                 <div class="row">

                                    <div class="box-button">

                                      <div class="float-end action-button">

                                         <a class="btn btn-primary add_project_region"><i class="fa fa-plus"></i> Add New</a>

                                      </div>

                                    </div>

                                  </div>

                                  <div class="row">

                                    <table class="table" id="project_region_list" data-count="{{ App\Models\ProjectRegions::count() }}" data-action="{{ route('admin.project.configuration.project.region.list') }}">

                                      <thead>

                                         <tr>

                                           <th scope="col" width="15%">ID</th>

                                           <th scope="col" width="50%">Name</th>

                                           <th scope="col" width="25%">Action</th>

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

   <!-- Manage contract Type -->

   @include('admin.configuration.project.modal.create_contract_type_modal')

   @include('admin.configuration.project.modal.edit_contract_type_modal')

   <!-- Manage contract Type -->

   <!-- Manage Payment Term -->

   @include('admin.configuration.project.modal.create_payment_term_modal')

   @include('admin.configuration.project.modal.edit_payment_term_modal')

   <!-- Manage Payment Term  -->



   <!-- Manage Code Category -->

   @include('admin.configuration.project.modal.create_code_category_modal')

   @include('admin.configuration.project.modal.edit_code_category_modal')

    <!-- Manage Code Category -->

   

    <!-- Manage plant type Category -->

   @include('admin.configuration.project.modal.create_plant_type_modal')

   @include('admin.configuration.project.modal.edit_plant_type_modal')

    <!-- Manage plant type Category -->



    <!-- Manage plant capacity Category -->

   @include('admin.configuration.project.modal.create_plant_capacity_modal')

   @include('admin.configuration.project.modal.edit_plant_capacity_modal')

    <!-- Manage plant capacity Category -->



   <!-- Manage project region Category -->

   @include('admin.configuration.project.modal.create_project_region_modal')

   @include('admin.configuration.project.modal.edit_project_region_modal')



   <!-- Manage project region Category -->





</section>

<!-- /.content -->

@endsection