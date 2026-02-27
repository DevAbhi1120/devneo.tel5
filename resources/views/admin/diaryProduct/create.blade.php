@extends('layouts.admin.master.master',['layout'=>'diary_product'])
@section('title', 'NEO - Add Diary Product')
@section('content')
<div class="content-header create diary_products">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Diary Product</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page">
                     <a href="{{ route('admin.diaryProduct.index') }}"><i class="fa fa-file-text"></i> Diary Product List </a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Diary Product</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="add-direct-debit-section">
         <div class="form-group">
               <a class="btn btn-primary" href="{{route('admin.diaryProduct.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <form class="form" name="diary-product-add" method="post" action="{{ route('admin.diaryProduct.store') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="category_id">Diary Product Category <span class="danger">*</span></label>
                           <select name ="category_id" id="category_id" class="form-select">
                              <option value="">Select Diary Product Category</option>                  
                                 @if($diaryProductCategories)
                                    @foreach ($diaryProductCategories as $diaryProductCategory)
                                       <option value="{{ $diaryProductCategory['id'] }}">{{  $diaryProductCategory['name'] ?? '' }}</option>
                                    @endforeach
                                 @endif
                           </select>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="name">Name <span class="danger">*</span></label>
                           <input type="text" name="name" placeholder="Enter Name" id="name" class="form-control" />
                        </div>
                     </div>
                  </div>
               </div>
               <div class="box-footer">
                  <input type="submit" class="btn btn-primary" name="submit" value="Submit" />
               </div>
            </form>
         </div>
      </div>
   </div>
</section>
@endsection