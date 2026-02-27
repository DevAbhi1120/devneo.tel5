@extends('layouts.hr.master.master',['layout'=>'report','type'=>'leave'])
@section('title', 'NEO Dashboard')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Leave Register Report</h3>
      </div>
      <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"><i class="fa fa-backward"></i> Back </button>
      </div>
    </div>
</div>
<section class="content leave">
    <div class="row">
        <div class="col-xl-12 col-12">
            <div class="row align-items-start">
                <div class="col-12">
                    <div class="box">
                        <div class="box-body d-block px-0">
                            <table class="table table-responsive table-striped table-bordered" id="leave_list_table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Leave Type</th>
                                        <th>Employee</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                      $status=['0'=>'Pending','1'=>'Approve','2'=>'Reject','3'=>'Save Draft	'];
                                    @endphp
                                    @foreach($leaveRecords as $record)
                                        <tr>
                                            <td>{{ ($record->leave_type == 1) ? 'Annual Leave' : 'Sick Leave' }}</td>
                                            <td>{{ $record->user->name }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->leave_date))  }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->leave_return_date)) }}</td>
                                            <td>{{ $record->assignedTo->name }}</td>
                                            <td>{{ $status[$record->status] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                             </table>
                        </div>
                        <div class="col-6">
                            <h1>Leave Registers</h1>
                            <canvas id="leaveChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
<script>
    var leaveData = {!! json_encode($chartData) !!};
</script>
@endsection


