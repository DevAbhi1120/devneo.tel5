@extends('layouts.admin.master.master',['layout'=>'product'])

@section('title', 'NEO - Manage  Product Configuration')

@section('content')

<!-- Main content -->

<section class="content unit_rule">

   <div class="row">

      <div class="col-12">

         <div class="row"><div class="box">

                  <div class="box-header with-border">

                     <h4 class="box-title text-uppercase">Manage  Product Configuration</h4>

                  </div>

                  <!-- /.box-header -->

                  <div class="box-body">

                     <!-- Nav tabs -->

                     <div class="vtabs">

                        <div class="tab-list-section">

                           <ul class="nav nav-tabs tabs-vertical" role="tablist">
                              <li class="nav-item">
                                 <a class="nav-link text-uppercase active" data-bs-toggle="tab" href="#manage_product_category" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Category
                                    </span>
                                 </a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link text-uppercase" data-bs-toggle="tab" href="#manage_products" role="tab" aria-selected="false">
                                    <span>
                                       <i class="fas fa-th-list" aria-hidden="true"></i>
                                        Manage Products
                                    </span>
                                 </a>

                              </li>
                           </ul>
                        </div>

                        <!-- Tab panes -->


                    <div class="tab-content-section">
                        <div class="tab-content">
                            <div class="tab-pane active" id="manage_product_category" role="tabpanel">
                                <div class="row mb-3">
                                    <div class="col-12">
                                       <div class="heading">
                                          <h3 class="with-border text-uppercase"> Manage Category</h3>
                                       </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="box-button">
                                      <div class="float-end action-button">
                                         <a class="btn btn-primary add_new_category text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                      </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <table class="table" id="products_category_list_datatable" >
                                        <thead>
                                            <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @php
                                            $i=1;
                                        @endphp
                                        @foreach($productCategories as $value)
                                        <tr>
                                            <td>{{ $i++ }} </td>
                                            <td>{{ $value->name }}</td>
                                            <td>
                                                <a href='javascript:void(0)' class='edit_category' data-category-id='{{ $value->id }}'>
                                                    <i class='fa fa-pencil'></i>
                                                </a>
                                                <a href='javascript:void(0)' class='delete_product_category' data-category-id='{{ $value->id }}'>
                                                    <i class='fa fa-trash'></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane" id="manage_products" role="tabpanel">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <div class="heading">
                                            <h3 class="with-border text-uppercase"> Manage Products</h3>
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                    <div class="box-button">
                                        <div class="float-end action-button">
                                            <a class="btn btn-primary add_new_product text-uppercase"><i class="fa fa-plus"></i> Add New</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <table class="table" id="products_list_datatables">
                                        <thead>
                                            <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <td scope="col">Category</td>
                                            <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @php
                                            $i=1;
                                        @endphp
                                        @foreach($allProducts as $value)

                                        <tr>
                                            <td>{{ $i++ }} </td>
                                            <td>{{ $value->name }}</td>
                                            
                                                <td>
                                                    @if($value->category)
                                                    {{ $value->category->name }}
                                                    @endif
                                                </td>
                                            <td>
                                                <a href='javascript:void(0)' class='edit_product' data-product-id='{{ $value->id }}'>
                                                    <i class='fa fa-pencil'></i>
                                                </a>
                                                <a href='javascript:void(0)' class='delete_product' data-product-id='{{ $value->id }}'>
                                                    <i class='fa fa-trash'></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        </tbody>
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
</div><!-- /.col -->
</div>
<!-- /.row -->
<!-- Manage Payment Rule Frequency Payment -->
@include('admin.configuration.products.modal.create_category_modal')
@include('admin.configuration.products.modal.edit_category_modal')

@include('admin.configuration.products.modal.create_product_modal')
@include('admin.configuration.products.modal.edit_product_modal')
</section>
<script>
   var getCategoryDataUrl="{{ route('admin.category.getData') }}";
   var getProductDataUrl="{{ route('admin.product.getData') }}";
   var deleteProductCategoryDataUrl="{{ route('admin.product.category.configuration.delete') }}";
   var deleteProductDataUrl="{{ route('admin.product.configuration.delete') }}";
</script>

<!-- /.content -->

@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection
