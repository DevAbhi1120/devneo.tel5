@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'dashboard'])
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
                    <h2>Project Report</strong></h2>
                @endauth
              </div>
              <div class="col-12 col-xl-5">


              </div>
            </div>
          </div>
        </div>
      </div>

    <div class="row text-center">
        <div class="col-12">
            <div class="box">
                <div class="box-body d-flex px-0">
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.claim.register.report') }}">
                            <i class="fa-solid fa-file-invoice-dollar mb-1"></i>
                            <p>CLAIMS PAYMENT REGISTER</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.invoice.summary.report') }}">
                            <i class="fa-solid fa-file-invoice mb-1"></i>
                            <p>INVOICES SUMMARY</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.variation.register.report') }}">
                            <i class="fa-solid fa-layer-group mb-1"></i>
                             <p>VARIATION REGISTER</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.eot.register.report') }}">
                            <i class="fa-solid fa-clock mb-1"></i> <p>EOT REGISTER </p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.plant.register.report') }}">
                            <i class="fa-solid fa-sitemap mb-1"></i>
                            <p>PLANT REGISTER </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row text-center">
        <div class="col-12">
            <div class="box">
                <div class="box-body d-flex px-0">
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.labour.register.report') }}">
                            <i class="fa-solid fa-people-carry-box mb-1"></i>
                            <p>LABOUR REGISTER</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.field.doc.register.report') }}">
                            <i class="fa fa-users-gear mb-1"></i> <p>FIELD DOC REGISTER	</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.claim.progress.schedule.report',[1]) }}">
                            <i class="fa-solid fa-users mb-1"></i> <p>CLAIMS PROGRESS SCHEDULE</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.job.cost.control.report',[1]) }}">
                            <i class="fa-solid fa-network-wired mb-1"></i> <p>JOB COST CONTROL</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.forecasting.report') }}">
                            <i class="fa-solid fa-clock mb-1"></i> <p>PROJECT FORECASTING </p>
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
