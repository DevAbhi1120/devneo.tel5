@extends('layouts.admin.master.master',['layout'=>'HrReport','type'=>'timesheet'])
@section('title', 'NEO Dashboard')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Timesheet Register Report</h3>
      </div>
      <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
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
                            <table class="table table-responsive table-striped table-bordered" id="timesheet_list_table">
                                <thead class="table-light">
                                 <tr>
                                   <th>EMPLOYEE</th>
                                   {{-- <th>ASSIGNED TO</th> --}}
                                   <th>DATE</th>
                                   {{-- <th>PROJECT</th> --}}
                                   <th>TRAVEL ALLOWANCE</th>
                                   <th>STATUS</th>
                                 </tr>
                                </thead>
                                <tbody>
                                    @if($allTimesheets)
                                        @php
                                            $status=['0'=>'To Be Approved','1'=>'Approved','2'=>'Rejected'];
                                        @endphp
                                        @foreach ($allTimesheets as $timesheet)
                                        <tr>
                                            <td>{{ isset($timesheet->user) && $timesheet->user ? $timesheet->user->name : '' }}</td>
                                            {{-- <td>{{ $timesheet->user->name }}</td> --}}
                                            <td>{{ $timesheet->timesheet_date }}</td>
                                            <td>{{ $timesheet->travel_allowance ? 'Yes' : 'No'}}</td>
                                            <td>{{ $status[$timesheet->status] }}</td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <h1>Hourly Work Report</h1>
                    <canvas id="hourlyWorkChart" width="800" height="400"></canvas>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
    var ChartLabel={!! json_encode($chartLabels) !!};
    var ChartData={!! json_encode($chartData) !!};
</script>
@endsection
