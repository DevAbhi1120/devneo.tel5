@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'invoiceSummary'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Invoice Summary</h3>
    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"><i class="fa fa-backward"></i> Back </button>
    </div>
  </div>
</div>
<section class="content project list">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">

              <div class="row filter_box">
                  <div class="col-lg-3">
                      <div class="form-group">
                         <select name="invoice_sort" id="invoice_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">INVOICE NO. ASC</option>
                            <option value="id_desc">INVOICE NO. DESC</option>
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-3">
                      <div class="form-group">
                         <p class="invoice-filter form-select"> FILTER </p>
                      </div>
                   </div>
                   <div class="col-lg-2">
                      <div class="form-group">
                          <button type="button" class="btn btn-secondary" id="downlaod_report_button">Download Report</button>
                      </div>
                   </div>
              </div>
              <div class="row">

               </div>
              <div class="row">
                 <table class="table" id="report_invoice_summary_register">
                      <thead>
                          <tr>
                              <th>Invoice Date</th>
                              <th>Work Purchase No</th>
                              <th>Invoice Number</th>
                              <th>Costed Invoice To Value</th>
                              <th>Invoice Status</th>

                          </tr>
                      </thead>
                      <tbody>
                        @foreach ($data as $project)
                            <tr>
                                <td>{{ $project['invoice_date'] }}</td>
                                <td>{{ $project['work_purchase_no'] }}</td>
                                <td>{{ $project['invoice_number'] }}</td>
                                <td>{{ $project['costed_invoice_to_value'] }}</td>
                                <td>{!! $project['invoice_status'] !!}</td>
                            </tr>
                        @endforeach
                      </tbody>
                  </table>
              </div>
              <div class="row">
                <div class="form-group d-flex align-items-center justify-content-center">
                  <a class="btn btn-primary" href="{{ route('construction.manager.project.report.dashboard') }}">Back</a>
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
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
