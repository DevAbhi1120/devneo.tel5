@extends('layouts.admin.master.master',['layout'=>'supplier'])
@section('title', 'NEO - Supplier Register')
@section('content')
<style>
    #top-scroll {
        margin-bottom: 5px;
    }
    
    .btn-group .btn i {
        font-size: 14px;
    }
    .dropdown-menu a i {
        margin-right: 6px;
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
        <div class="col-lg-2 col-md-3 col-sm-6">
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
        @php
            function normalizeTermBlade($raw) {
                $val = trim($raw);
                if (!preg_match('/[a-zA-Z]/', $val)) {
                    $val = ltrim($val, '0');
                    if ($val === '') $val = '0';
                    $val = $val . ' Days';
                }
                $val = preg_replace('/\s+/', ' ', $val);
                return $val;
            }
        @endphp
        <div class="col-lg-2 col-md-6">
            <div class="form-group">
                <label for="payment_term">Payment Term <span class="danger">*</span></label>
                <select name="payment_term" id="payment_term" class="form-select select2">
                    <option value="">Select Payment Term</option>
                    @if($payment_terms)
                        @foreach ($payment_terms as $term)
                            @php $termText = normalizeTermBlade($term->value); @endphp
                            <option value="{{ strtolower($termText) }}" 
                                @if(!empty($project) && strtolower($project->payment_term) == strtolower($termText)) selected @endif>
                                {{ $termText }}
                            </option>
                        @endforeach
                        <option value="other" @if(!empty($project) && strtolower($project->payment_term) == 'other') selected @endif>Other</option>
                    @endif
                </select>
            </div>

            @if ($errors->has('payment_term'))
                <span class="text-danger error">{{ $errors->first('payment_term') }}</span>
            @endif
        </div>
        <!-- <div class="col-lg-2 col-md-6">
            <div class="form-group">
            <label for="payment_term">Payment Term <span class="danger">*</span></label>
            <select name="payment_term" id="payment_term" class="form-select select2">
                <option value="">Select Payment Term</option>
                @if($payment_terms)
                    @foreach ($payment_terms as $term)
                        @if (str_contains($term->value, 'EOM')) 
                            <option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }}</option>
                        @elseif((int) $term->value > 0)
                            <option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }} Days</option>
                        @else
                            <option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }} Day</option>
                        @endif
                    @endforeach
                    <option value="other" @if(!empty($project) && $project->payment_term == 'other') selected @endif>Other</option>
                @endif
            </select>
            </div>
            @if ($errors->has('payment_term'))
                <span class="text-danger error">{{ $errors->first('payment_term') }}</span>
            @endif
        </div> -->
       
        <div class="col-lg-6 col-md-12 text-md-end text-center">
            <div class="btn-group" style="gap:20px;">
              <!--   <a class="btn btn-secondary" href="{{ route('admin.supplier.download') }}">
                    <i class="fa-solid fa-download"></i> Export as Excel
                </a> -->
                

                <a class="btn btn-primary" href="{{ route('admin.supplier.create') }}">
                    <i class="fa-solid fa-plus-circle"></i> Add New Supplier
                </a>
                <a class="btn btn-primary" href="{{ route('admin.supplier.download') }}" alt="Asset Export"><i class="fa fa-file-excel"></i> Export Data</a>
                <a class="btn btn-primary" href="{{ route('admin.supplier.list') }}">
                    <i class="fa-solid fa-filter"></i> Clear Filter
                </a>
            </div>
        </div>
    </div>
    <div id="top-scroll" class="table-responsive" style="overflow-x: auto; overflow-y: hidden; height: 20px;">
        <div id="top-scroll-inner" style="height: 1px;"></div>
    </div>
    <div class="table-responsive mt-3" id="bottom-scroll" style="overflow-x: auto;">
        <table class="table table-striped table-bordered" id="supplier_register" data-count="{{ $count }}" data-action="{{ route('admin.supplier.datatable.list') }}" >
           


            <thead>
                <tr>
                    <th>Category</th>
                    <th>Business Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>ABN</th>
                    <th>Account Email Address</th>
                    <th>Payment Term</th>
                    <th>Address</th>
                    <th>Notes</th>
                    <th>Supplier Rank</th>
                    <th class="no-sort">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</section>
@endsection
@section('flash')
    @include('admin.flash_message.message')
@endsection
