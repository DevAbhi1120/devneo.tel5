@extends('layouts.project_manager.master.master',['layout'=>'projectReport','type'=>'claim_register'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->

<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Claim Payment Register Report</h3>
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
                                <select name="eot_sort" id="eot_sort" class="form-select">
                                    <option value="">SORT</option>
                                    <option value="id_asc">ETO NO. ASC</option>
                                    <option value="id_desc">ETO NO. DESC</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                        <div class="form-group">
                            <select name="invoice_status" id="claim_status" class="form-select">
                                <option value="">STATUS</option>
                                <option value="Pending Approval">PENDING APPROVAL</option>
                                <option value="Approved">APPROVED</option>
                                <option value="Processed">PROCESSED</option>
                                <option value="Paid">PAID</option>
                                <option value="Overdue">OVERDUE</option>
                                <option value="Part-Paid">PART-PAID</option>
                            </select>
                        </div>
                    </div>

                  <div class="col-lg-4">
                      <div class="add-eot-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_claim_payment_summary_report_button"><i class="fa-solid fa-download"></i> Download Progress Schedule</button>
                          </div>
                      </div>
                  </div>
               </div>
              <div class="row">
                  <table class="table" id="report_claim_payment_summary">
                      <thead>
                          <tr>
                              <th>Date</th>
                              <th>Claim No.</th>
                              <th>Claim Period</th>
                              <th>Value Inc Gst</th>
                              <th>Value Exc Gst</th>
                              <th>Gst</th>
                              <th>Status</th>
                              <th>Invoice No</th>
                              <th>Due Date</th>
                              <th>Amount Paid</th>
                          </tr>
                      </thead>
                      <tbody>
                        @if($claim_summaries)
                            @foreach ($claim_summaries as  $value)
                                @php
                                    $statusList=['1'=>'Pending Approval','2'=>'Approved','3'=>'Processed','4'=>'Paid','5'=>'Overdue','6'=>'Part-Paid']
                                @endphp
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($value->claim_date)->format('d-m-Y') }}</td>
                                    <td>{{ $value->claim_number }}</td>
                                    <td>{{ $value->claim_period }}</td>
                                    <td>{{ $value->value_inc_gst }}</td>
                                    <td>{{ $value->value_exc_gst }}</td>
                                    <td>{{ $value->gst }}</td>
                                    <td>{{ $statusList[$value->status] ?? '' }}</td>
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
                  <a class="btn btn-primary" href="{{ route('project.manager.project.report.dashboard') }}">Back</a>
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
<!-- /.content -->
@endsection

@section('flash')
  @include('project_manager.flash_message.message')
@endsection
