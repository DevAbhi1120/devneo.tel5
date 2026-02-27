@extends('layouts.hr.master.master',['layout'=>'report','type'=>'dashboard'])

@section('title', 'NEO Dashboard')

@section('content')

<section class="content">

  <div class="row">

    <div class="col-xl-12 col-12">

      <div class="box bg-primary-light d-none">

        <div class="box-body d-flex px-0">

          <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-1.svg') }})">

            <div class="row">

              <div class="col-12 col-xl-7">



                <h2>Welcome back, <strong></strong> {{ Auth::user()->name }}</h2>



                {{-- <p class="text-dark my-10 fs-16">

                  Your students complated <strong class="text-warning">80%</strong> of the tasks.

                </p>

                <p class="text-dark my-10 fs-16">

                  Progress is <strong class="text-warning">very good!</strong>

                </p>--}}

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
                <a class="btn btn-app btn-success" href="{{ route('hr.report.employee.register') }}">
                  <i class="fa fa-users mb-1"></i> <p>Manage Employee Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success" href="{{ route('hr.report.office.assets') }}">
                  <i class="fa fa-plus mb-1"></i> <p>Manage Office Asset Assignment Register</p>
                </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success" href="{{ route('hr.report.timesheet.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Manage Timesheet Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success" href="{{ route('hr.report.leave.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Manage Leave Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success" href="{{ route('hr.office.asset.register.list') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Manage Training Register</p>
                  </a>
              </div>
              <div class="col-lg-2">
                <a class="btn btn-app btn-success" href="{{ route('hr.report.document.register') }}">
                  <i class="fa fa-file-text mb-1"></i> <p>Manage Document & Form Register</p>
                  </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

@endsection
