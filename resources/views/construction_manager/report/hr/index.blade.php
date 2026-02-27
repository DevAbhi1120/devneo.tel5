@extends('layouts.construction_manager.master.master',['layout'=>'HrReport','type'=>'dashboard'])

@section('title', 'NEO Dashboard')

@section('content')

<section class="content">

  <div class="row">

    <div class="col-xl-12 col-12">

        <div class="box bg-primary-light mb-4">
            <div class="box-body d-flex px-0">
              <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-1.svg') }})">
                <div class="row">
                  <div class="col-12 col-xl-7">
                    @auth()
                        <h2>Hr Report</strong></h2>
                    @endauth
                  </div>
                  <div class="col-12 col-xl-5">
                  </div>
                </div>
              </div>
            </div>
          </div>

      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-flex px-0">
              <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.employee.register') }}">
                  <i class="fa fa-users mb-1"></i> <p>Employee Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.office.assets') }}">
                  <i class="fa fa-plus mb-1"></i> <p>Office Asset Assignment Register</p>
                </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.timesheet.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Timesheet Register</p>
                  </a>
              </div>
              <!-- <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.leave.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Leave Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.office.assets') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Training Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success dash-card" href="{{ route('construction.manager.hr.report.document.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Document & Form Register</p>
                  </a>
              </div> -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

@endsection
