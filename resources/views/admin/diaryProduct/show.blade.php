@extends('layouts.admin.master.master',['layout'=>'diary_product'])
@section('title', 'NEO - View Diary Product')
@section('content')
<div class="content-header view Diary Product">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Diary Product</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                     <a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                  </li>
                  <li class="breadcrumb-item" aria-current="page">
                     <a href="{{ route('admin.diaryProduct.index') }}"><i
                     class="fa fa-file-text"></i> Diary Product List </a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page"></i> View Diary Product</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="float-end">
         <div class="form-group">
               <a class="btn btn-primary" href="{{route('admin.diaryProduct.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content view">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <div class="row">
            <div class="box-body">
               <div class="row">
                   <div class="col-md-6">
                     <div class="form-group">
                        <label for="category_id">Diary Product Category <span class="danger">*</span></label>
                        <select disabled id="category_id" class="form-select">
                           <option value="">Select Diary Product Category</option>                  
                              @if($diaryProductCategories)
                                 @foreach ($diaryProductCategories as $diaryProductCategory)
                                    <option value="{{ $diaryProductCategory['id'] }}" @if($diaryProductCategory['id'] == $diaryProduct->category_id) selected @endif>
                                       {{ $diaryProductCategory['name'] ?? '' }}
                                    </option>
                                 @endforeach
                              @endif
                        </select>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="name">Name <span class="danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $diaryProduct->name }}" readonly/>
                     </div>
                  </div>
               </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection