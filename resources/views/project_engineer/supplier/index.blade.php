@extends('layouts.project_engineer.master.master',['layout'=>'supplier'])
@section('title', 'NEO - Supplier Register')
@section('content')
<style>
    #top-scroll {
        margin-bottom: 5px;
    }
</style>
<div class="content-header supplier">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Supplier Register</h3>
        </div>
    </div>
</div>
<section class="content supplier list">
    <div class="row filter_box g-3">
        <div class="col-lg-3 col-md-3 col-sm-6">
            <div class="form-group">
                <label for="category">Category:</label>
                <select class="form-control select2" id="category" name="category">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label for="payment_terms">Search:</label>
                <input type="text" id="payment_term" class="form-control" name="payment_term" placeholder="Search">
            </div>
        </div>
        <div class="col-lg-4 col-md-12 text-md-end text-center">
            <div class="btn-group" style="gap:20px;">
              <!--   <a class="btn btn-secondary" href="{{ route('project.engineer.supplier.download') }}">
                    <i class="fa-solid fa-download"></i> Export as Excel
                </a> -->
                

                <a class="btn btn-primary" href="{{ route('project.engineer.supplier.create') }}">
                    <i class="fa-solid fa-plus-circle"></i> Add New Supplier
                </a>
                <a class="btn btn-primary" href="{{ route('project.engineer.supplier.download') }}" alt="Asset Export"><i class="fa fa-file-excel"></i> Export Data</a>
                <a class="btn btn-primary" href="{{ route('project.engineer.supplier.list') }}">
                    <i class="fa-solid fa-filter"></i> Clear Filter
                </a>
            </div>
        </div>
    </div>
    <div id="top-scroll" class="table-responsive" style="overflow-x: auto; overflow-y: hidden; height: 20px;">
        <div id="top-scroll-inner" style="height: 1px;"></div>
    </div>
    <div class="table-responsive mt-3" id="bottom-scroll" style="overflow-x: auto;">
        <table class="table table-striped table-bordered" id="supplier_register" data-count="{{ $count }}" data-action="{{ route('project.engineer.supplier.datatable.list') }}" >
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Business Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>ABN</th>
                    <th>Account Email</th>
                    <!-- <th>Bsb No.</th>
                    <th>Date</th> -->
                    <th>Notes</th>
                    <th>Supplier Rank</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</section>
@endsection
@section('flash')
    @include('admin.flash_message.message')
@endsection
