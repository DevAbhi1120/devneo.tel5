@extends('layouts.hr.master.master',['layout'=>'report','type'=>'employee'])
@section('title', 'NEO Dashboard')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Employee Register Report</h3>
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
                            <table class="table table-responsive table-striped table-bordered" id="employee_list_table">
                                <thead class="table-light">
                                 <tr>
                                   <th>FIRST NAME</th>
                                   <th>LAST NAME</th>
                                   <th>STATUS</th>
                                   <th>POSITION/TITLE</th>
                                   <th>START DATE</th>
                                   <th>EMPLOYEE TYPE</th>
                                   <th>SALERY/HRLY RATE</th>
                                   <th>PAYMENT FREQUENCY</th>
                                   <th>TIMESHEETS REQUIRED</th>
                                   <th>OFFICE/FIELD</th>
                                   <th>REGION</th>
                                   <th>PROJECTS</th>
                                   <th>TERMINATION DATE</th>
                                 </tr>
                                </thead>
                                <tbody>
                                    @if($employees)
                                        @foreach ($employees as $key => $user)
                                            <tr>
                                                <td>{{ $user->first_name }}</td>
                                                <td>{{ $user->last_name }}</td>
                                                <td>{{ $user->last_name }}</td>
                                                <td> {{ $user->roles->pluck('name')[0] ?? '' }}</td>
                                                <td>{{ date('d-m-Y', strtotime($user->start_date)) }}</td>
                                                <td>
                                                    {{ isset($user->contract) && isset($user->contract->employmentTypes) && isset($user->contract->employmentTypes->name) ? $user->contract->employmentTypes->name : '' }}
                                                </td>
                                                <td>{{ $user->contract->salary_rate ?? '' }}</td>
                                                <td>{{ $user->contract->payment_made ?? '' }}</td>
                                                <td>
                                                    {{ isset($user->contract) && isset($user->contract->timesheet) && $user->contract->timesheet == '1' ? 'Yes' : 'No' }}
                                                </td>                                                
                                                <td>
                                                    {{ isset($user->contract) && $user->contract->staff == '1' ? 'Office Staff' : 'Field Staff' }}
                                                </td>                                                
                                                <td></td>
                                                <td>{{ $user->project_names }}</td>
                                                <td>{{ date('d-m-Y', strtotime($user->termination_date)) ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                             </table>
                        </div>
                    </div>
                </div>

                <!-- Display average employment periods chart based on start and termination dates -->
                <div class="col-5">
                    <h1>Average Employee Employment Periods</h1>
                    <canvas id="employmentPeriodChart" width="400" height="200"></canvas>
                </div>

                <div class="col-7">
                    <h1>Recent Salary/Pay Rate Increases</h1>
                    <canvas id="salaryIncreaseChart" width="400" height="200"></canvas>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
    var chartData={{ $averageEmploymentPeriod }};
    var saleryLabel={!! json_encode($employees->pluck('name')) !!};
    var saleryData={!! json_encode($employees->pluck('contract.salary_rate')) !!};
</script>
@endsection
