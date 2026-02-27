@extends('layouts.construction_manager.master.master',['layout'=>'supplierReport'])
@section('title', 'NEO - Supplier Register')
@section('content')
<!-- Main content -->
<div class="content-header supplier">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Supplier Register Report</h3>
    </div>
  </div>
</div>
<section class="content supplier list">
    <div class="row filter_box">
       <div class="col-md-2">
            <div class="form-group">
                <label for="sort_by">Sort By:</label>
                <select class="form-control" id="sort_by" name="sort_by">
                    <option value="">Sort By</option>
                    <option value="name_asc">Name (A-Z)</option>
                    <option value="name_desc">Name (Z-A)</option>
                    <option value="category_asc">Category (A-Z)</option>
                    <option value="transaction_date_asc">Last Transaction Date</option>
                    <option value="term_less_more">Less to More Payment Term</option>
                    <option value="term_more_less">More to Less Payment Term</option>
                    <!-- Add more options for other sorting criteria -->
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label for="category">Category:</label>
                <select class="form-control" id="category" name="category">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row ">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="start_date">Start Date:</label>
                        <input type="text" name="start_date" id="start_date" class="form-control" placeholder="dd/mm/yyyy" />
                    </div>
                </div>
                <!-- <div class="col-lg-2">
                    <div class="form-group text-center">
                        <label for="OR">----OR----</label>
                    </div>
                </div> -->
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="end_date">End Date:</label>
                        <input type="text" name="end_date" id="end_date" class="form-control" placeholder="dd/mm/yyyy" />
                    </div>
                </div>
            </div>
        </div>
         {{-- Second row --}}
         <div class="col-md-2">
            <div class="form-group">
                <label for="payment_terms">Payment Terms:</label>
                <input type="text" id="paymant_term" class="form-control" name="payment_term" placeholder="SEARCH PAYMENT TERMS">
            </div>
        </div>
        <div class="col-md-2">
            <div class="add-supplier-section">
                <div class="form-group">
                <a class="btn btn-secondary" href="{{ route('construction.manager.supplier.download') }}" alt="Supplier Export"><i class="fa-solid fa-download"></i> Download Report</a>
                </div>
            </div>
        </div>
    </div>

     <div class="row">
      <table class="table table-striped table-bordered" id="supplier_register" data-count="" data-action="{{ route('construction.manager.report.supplier.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Category</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>ABN</th>
                  <th>Bsb No.</th>
                  <th>Date</th>
                  <th>Payment Terms</th>
                  {{-- <th>Action</th> --}}
               </tr>
            </thead>
         </table>
     </div>
   </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
