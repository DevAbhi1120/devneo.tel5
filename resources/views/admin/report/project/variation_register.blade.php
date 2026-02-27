@extends('layouts.admin.master.master',['layout'=>'projectReport','type'=>'variationRegister'])
@section('title', 'NEO - Variation Register Report')
@section('content')
<!-- Main content -->
    <div class="content-header view Docket"  style="background: #6c757d !important;">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <h3 class="page-title text-uppercase">Variation Register Report</h3>
            </div>
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
                    <i class="fa fa-arrow-left text-white"></i> Back
                </button>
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
                                        <th>Date Approved</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($allVariations)
                                    @php
                                    $totalSubmittedValue = 0;
                                    $totalApprovedValue = 0;
                                    $statusList = ['1' => 'Pending Approval', '2' => 'Approved', '3' => 'Processed', '4' => 'Paid', '5' => 'Overdue', '6' => 'Part-Paid'];
                                    @endphp
                                    @foreach ($allVariations as $value)
                                    @php
                                        $totalSubmittedValue += $value->total_variation_claim;
                                        $totalApprovedValue += $value->amount_paid;
                                    @endphp
                                    <tr>
                                        <td>{{ $value->neo_var_no }}</td>
                                        <td>{!! $value->variation_description_location !!}</td>
                                        <td>{{ $value->claim_period }}</td>
                                        <td>{{ $value->total_variation_claim }}</td>
                                        <td>{{ isset($statusList[$value->status]) ? $statusList[$value->status] : '' }}</td>
                                        <td>{{ $value->amount_paid }}</td>
                                        <td>{{ isset($value->date_approval) ? date('d-m-Y', strtotime($value->date_approval)) : '';  }}</td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" style="text-align: right;"><strong>Total Value</strong></td>
                                        <td><strong>{{ $totalSubmittedValue }}</strong></td>
                                        <td></td>
                                        <td><strong>{{ $totalApprovedValue }}</strong></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- <div class="row">
                            <div class="form-group d-flex align-items-center justify-content-center">
                                <a class="btn btn-primary" href="{{ route('project.report.dashboard') }}">Back</a>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section> 
        <!-- /.content -->

    <!-- Filter Modal -->
    <div class="modal center-modal fade" id="variation-register-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase">Filter</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="eot_loader" class="filter_loader"></div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" name="code" id="code" class="form-control" placeholder="VARIATION NO." />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" name="description" id="description" class="form-control" placeholder="DESCRIPTION" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex">
                    <button type="button" class="btn btn-primary" id="filter-variation-register">Filter</button>
                    <button type="button" class="btn btn-danger clear-variation-filter">Clear Filter</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
  @endsection

  @section('flash')
    @include('admin.flash_message.message')
  @endsection
