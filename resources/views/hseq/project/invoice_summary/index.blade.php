@extends('layouts.hseq.master.master',['layout'=>'project'])

@section('title', 'NEO - Invoice Summary')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Supplier Invoice Register</h3>

    </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row mb-3">
               @include('hseq.project.my_project_register_inner_calculation',['nav'=>'invoice','id'=>$project->id])
               @include('hseq.project.my_project_register_nav',['nav'=>'invoice','id'=>$project->id])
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
                            <!-- <a class="btn btn-primary" href="{{ route('hseq.project.create.invoice.summary',[$project->id]) }}" alt="Add Invoice"><i class="fa-solid fa-plus-circle"></i> Add Invoice</a> -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">

               <table class="table" id="invoice_summary_register" data-count="{{ $count }}" data-action="{{ route('hseq.project.invoice.summary.datatable',[$project->id]) }}">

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

                 <a class="btn btn-primary" href="{{ route('hseq.my.project.register',[$project->id]) }}">Back</a>

               </div>

            </div>

        </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->
@include('hseq.project.invoice_summary.modal.invoice_register_filter_modal')
@endsection



@section('flash')

  @include('hseq.flash_message.message')

@endsection