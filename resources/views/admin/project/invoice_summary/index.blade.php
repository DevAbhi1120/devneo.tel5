@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Invoice Summary')
@section('content')

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Claim Payment Summary</h3>

    </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row mb-3">
               @include('admin.project.my_project_register_inner_calculation',['nav'=>'invoice','id'=>$project->id])
               @include('admin.project.my_project_register_nav',['nav'=>'invoice','id'=>$project->id])
            </div>
            <div class="row filter_box">
                <div class="col-lg-4">
                    <div class="form-group">
                       <select name="invoice_sort" id="invoice_sort" class="form-select">
                          <option value="">SORT</option>
                          <option value="id_asc">INVOICE NO. ASC</option>
                          <option value="id_desc">INVOICE NO. DESC</option>
                       </select>
                    </div>
                 </div>
                 <div class="col-lg-4">
                    <div class="form-group">
                       <p class="invoice-filter form-select"> FILTER </p>
                    </div>
                 </div>
                 
                 <div class="col-lg-4">
                    <div class="add-variation-section">
                        
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary" id="downlaod_report_button"><i class="fa-solid fa-download"></i> Download Invoice Report</button>
                             <a class="btn btn-primary" href="{{ route('admin.project.create.invoice.summary',[$project->id]) }}" alt="Add Invoice"><i class="fa-solid fa-plus-circle"></i> Add New Claim Invoice</a> 
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="row mb-3">
              <div class="col-md-12 d-flex justify-content-end">
                <div class="col-md-4">
                  <input type="text" id="invoice_search_input" class="form-control" placeholder="Search...">
                </div>
              </div>
            </div> -->
            <div class="row">

               <table class="table" id="invoice_summary_register" data-count="{{ $count }}" data-action="{{ route('admin.project.invoice.summary.datatable',[$project->id]) }}">

                    <thead>

                        <tr>

                            <th>Invoice Date</th>

                            <th>Work Purchase No.</th>

                            <th>Invoice Number</th>

                            <th>Costed Invoice To Value</th>

                            <th>Invoice Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                </table>

            </div>

            <div class="row">

               <div class="form-group d-flex align-items-center justify-content-center">

                 <a class="btn btn-primary" href="{{ route('admin.my.project.register',[$project->id]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>

               </div>

            </div>

        </div>

      </div>

    </div>

  </div>

</section>

@include('admin.project.invoice_summary.modal.invoice_register_filter_modal')
@endsection

@section('flash')

  @include('admin.flash_message.message')

@endsection