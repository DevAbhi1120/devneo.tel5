@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'variationRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Variation Register Report</h3>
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
                  <div class="col-lg-4">
                      <div class="form-group">
                         <select name="variations_sort" id="variations_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">VARIATION NO. ASC</option>
                            <option value="id_desc">VARIATION NO. DESC</option>
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="form-group">
                         <p class="variation-filter form-select"> FILTER </p>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="add-variation-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_variation_report_button"><i class="fa-solid fa-download"></i> Download Variation Report</button>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="row">
                  <table class="table" id="variation_register">
                      <thead>
                          <tr>
                              <th>Variation No.</th>
                              <th>Description</th>
                              <th>Date Notified</th>
                              <th>Submitted Value</th>
                              <th>Status</th>
                              <th>Approved Value</th>
                              <th>EOT No.</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                      <tbody>
                        @if($allVariations)
                            @foreach ($allVariations as  $value)
                                @php
                                    $statusList=['1'=>'Pending Approval','2'=>'Approved','3'=>'Processed','4'=>'Paid','5'=>'Overdue','6'=>'Part-Paid']
                                @endphp
                                <tr>
                                    <td>{{ $value->neo_var_no }}</td>
                                    <td>{{ $value->variation_description_location }}</td>
                                    <td>{{ $value->claim_period }}</td>
                                    <td>{{ $value->total_variation_claim }}</td>
                                    <td>{{ $value->value_exc_gst }}</td>
                                    <td>{{ $value->gst }}</td>
                                    <td>{{ $statusList[$value->status] }}</td>
                                    <td>{{ $value->invoice_no }}</td>
                                    <td>{{ $value->due_date }}</td>
                                    <td>{{ $value->amount_paid }}</td>
                                </tr>
                            @endforeach
                        @endif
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
