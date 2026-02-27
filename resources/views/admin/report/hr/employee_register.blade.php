@extends('layouts.admin.master.master',['layout'=>'HrReport','type'=>'employee'])
@section('title', 'NEO Dashboard')
@section('content')
<style>
    .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #999 #eee;
    }
    .table-responsive::-webkit-scrollbar {
        width: 8px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background-color: #999;
        border-radius: 4px;
    }
    .table-responsive::-webkit-scrollbar-track {
        background: #eee;
    }
</style>
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title text-uppercase">Employee Register Report</h3>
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
                            <div id="top-scroll" style="overflow-x: auto; overflow-y: hidden; height: 20px;">
                                <div style="width: 2000px;"></div> 
                            </div>
                            <div id="bottom-scroll" class="table-responsive" >
                                <table class="table table-striped table-bordered" id="employee_list_table" style="min-width: 2000px;">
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
                                            @foreach ($employees as $user)
                                                <tr>
                                                    <td>{{ $user->first_name }}</td>
                                                    <td>{{ $user->last_name }}</td>
                                                    <td>{{ $user->last_name }}</td>
                                                    <td>{{ $user->roles->pluck('name')[0] ?? '' }}</td>
                                                    <td>{{ $user->start_date }}</td>
                                                    <td>{{ $user->contract->employmentTypes->name ?? '' }}</td>
                                                    <td>{{ $user->contract->salary_rate ?? '' }}</td>
                                                    <td>{{ $user->contract->payment_made ?? '' }}</td>
                                                    <td>{{ ($user->contract && $user->contract->timesheet == '1') ? 'Yes' : 'No' }}</td>
                                                    <td>{{ ($user->contract && $user->contract->staff == '1') ? 'Office Staff' : 'Field Staff' }}</td>
                                                    <td></td>
                                                    <td>{{ $user->project_names }}</td>
                                                    <td>{{ $user->termination_date ?? '' }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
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

    const topScroll = document.getElementById('top-scroll');
    const bottomScroll = document.getElementById('bottom-scroll');

    topScroll.addEventListener('scroll', () => {
        bottomScroll.scrollLeft = topScroll.scrollLeft;
    });

    bottomScroll.addEventListener('scroll', () => {
        topScroll.scrollLeft = bottomScroll.scrollLeft;
    });
</script>
@endsection
